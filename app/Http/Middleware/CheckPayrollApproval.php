<?php

namespace App\Http\Middleware;

use App\Models\Employee;
use App\Services\ApprovalLockService;
use App\Services\OperationalMonthLockService;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckPayrollApproval
{
    private const APPROVED_MESSAGE = 'لا يمكن التعديل لأن شهر هذا المشروع معتمد ومقفل.';
    private const OPERATIONAL_MESSAGE = 'هذا الشهر مقفل للتعديل على هذا المشروع.';

    private array $skipRouteNames = [
        'payroll.approval.store',
        'payroll.approval.reverse',
        'payroll.batch-approval.store',
        'payroll.batch-approval.print',
        'approved.payroll.process',
        'external-payroll.mark-as-paid',
        'external-payroll.refund',
        'payroll.employees.batch',
        'exchange-rates.check-duplicate',
        'payroll.process-selected-projects',
        'payroll.clear-cache',
        'report.project_costs',
        'month-locks.store',
        'month-locks.destroy',
        'portal-salary-release.store',
        'portal-salary-release.refresh',
        'portal-salary-release.destroy',
        'portal-employee-requests.decide',
        'login',
        'logout',
        'impersonation.start',
        'impersonation.stop',
        'password.update',
        'password.store',
        'password.email',
        'password.confirm',
    ];

    public function handle(Request $request, Closure $next, $projectParam = 'project_id')
    {
        if (!in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            return $next($request);
        }

        $routeName = optional($request->route())->getName();
        if ($this->shouldSkip($request, $routeName)) {
            return $next($request);
        }

        $targets = $this->resolveLockTargets($request, $projectParam);
        if (empty($targets)) {
            return $next($request);
        }

        $approvalLock = app(ApprovalLockService::class);
        foreach ($targets as $target) {
            if ($approvalLock->isLocked($target['project_id'], $target['date'])) {
                return $this->deny($request, self::APPROVED_MESSAGE, 'approved');
            }
        }

        $actionDate = $this->resolveActionDate($request);
        $employeeIds = array_values(array_unique(array_merge(
            $this->collectEmployeeIds($request),
            $this->employeeIdsFromRoute($request)
        )));
        if ($actionDate && $employeeIds !== []) {
            foreach ($employeeIds as $employeeId) {
                if ($approvalLock->isEmployeeLocked($employeeId, $actionDate)) {
                    return $this->deny($request, 'لا يمكن تنفيذ الحركة لأن مرتب هذا الموظف معتمد في هذا الشهر.', 'approved');
                }
            }
        }

        $user = Auth::user();
        if ($user && $user->can('تعديل الشهور المقفلة')) {
            return $next($request);
        }

        $operationalLock = app(OperationalMonthLockService::class);
        foreach ($targets as $target) {
            if ($operationalLock->isLocked($target['project_id'], $target['date'])) {
                return $this->deny($request, self::OPERATIONAL_MESSAGE, 'operational');
            }
        }

        return $next($request);
    }

    private function shouldSkip(Request $request, $routeName): bool
    {
        if ($routeName && in_array($routeName, $this->skipRouteNames, true)) {
            return true;
        }

        if ($routeName && str_starts_with((string) $routeName, 'month-locks.')) {
            return true;
        }

        $path = trim($request->path(), '/');
        $isMemoWrite = (bool) preg_match('#(^|/)memos(/store)?$#', $path)
            || (bool) preg_match('#(^|/)memos/#', $path);
        $isMemoExecute = (bool) preg_match('#(^|/)memos/.+/(un)?execute$#', $path)
            || in_array($routeName, ['memos.execute', 'memos.unexecute'], true);

        // إنشاء المذكرة مستند إداري. اعتماد شهر سابق/جزئي لا يمنع الحفظ.
        if ($isMemoWrite && ! $isMemoExecute) {
            return true;
        }

        if ($request->routeIs('memos.*')
            && ! $request->routeIs('memos.execute', 'memos.unexecute')) {
            return true;
        }

        if ($routeName && str_starts_with((string) $routeName, 'memos.')
            && ! in_array($routeName, ['memos.execute', 'memos.unexecute'], true)) {
            return true;
        }

        // تسجيل واعتماد الإضافي اليومي لا يمس الراتب. التطبيق الفعلي يبقى تحت القفل.
        if (str_starts_with((string) $routeName, 'daily-overtime.')
            && $routeName !== 'daily-overtime.apply-month') {
            return true;
        }

        return false;
    }

    private function deny(Request $request, string $message, string $lockType)
    {
        if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
            return response()->json([
                'success' => false,
                'locked' => true,
                'approved' => $lockType === 'approved',
                'lock_type' => $lockType,
                'error' => $message,
                'message' => $message,
            ], 403);
        }

        return redirect()->back()
            ->with('error', '⚠️ ' . $message)
            ->with('approved', $lockType === 'approved');
    }

    private function resolveLockTargets(Request $request, string $projectParam): array
    {
        $date = $this->firstFilled($request, [
            'month',
            'payroll_month',
            'deferred_month',
            'date',
            'applied_date',
            'change_date',
            'start_date',
            'action_date',
            'attendance_date',
            'attendanceDate',
        ]);

        $projectId = $request->input($projectParam)
            ?? $request->route($projectParam)
            ?? $request->input('project_id')
            ?? $request->route('project_id')
            ?? $request->input('projectSelect')
            ?? $request->input('project');

        if (is_object($projectId) && isset($projectId->id)) {
            $projectId = $projectId->id;
        }

        $employeeIds = $this->collectEmployeeIds($request);

        if ($projectId && $date && $this->isUsableDate($date)) {
            return [['project_id' => (int) $projectId, 'date' => $date]];
        }

        if (!empty($employeeIds) && $date && $this->isUsableDate($date)) {
            return Employee::whereIn('id', $employeeIds)
                ->whereNotNull('project_id')
                ->get(['id', 'project_id'])
                ->map(fn ($employee) => [
                    'project_id' => (int) $employee->project_id,
                    'date' => $date,
                ])
                ->unique(fn ($row) => $row['project_id'] . '|' . $row['date'])
                ->values()
                ->all();
        }

        return $this->resolveFromRouteModels($request);
    }

    private function collectEmployeeIds(Request $request): array
    {
        $ids = [];

        foreach (['employee_id', 'employee'] as $key) {
            $value = $request->input($key) ?? $request->route($key);
            if (is_object($value) && isset($value->id)) {
                $ids[] = (int) $value->id;
            } elseif (is_numeric($value)) {
                $ids[] = (int) $value;
            }
        }

        $bulk = $request->input('employee_ids', []);
        if (is_array($bulk)) {
            foreach ($bulk as $id) {
                if (is_numeric($id)) {
                    $ids[] = (int) $id;
                }
            }
        }

        $nested = $request->input('employees_data', []);
        if (is_array($nested)) {
            foreach ($nested as $row) {
                if (is_array($row) && isset($row['id']) && is_numeric($row['id'])) {
                    $ids[] = (int) $row['id'];
                }
            }
        }

        $attendanceId = $request->input('attendance_id');
        if (is_numeric($attendanceId)) {
            $fromRecord = \App\Models\Attendance::where('id', $attendanceId)->value('employee_id');
            if ($fromRecord) {
                $ids[] = (int) $fromRecord;
            }
        }

        return array_values(array_unique(array_filter($ids)));
    }

    private function resolveFromRouteModels(Request $request): array
    {
        $route = $request->route();
        if (!$route) {
            return [];
        }

        $targets = [];

        foreach ($route->parameters() as $parameter) {
            if (!is_object($parameter)) {
                continue;
            }

            $projectId = $parameter->project_id
                ?? optional($parameter->employee)->project_id
                ?? null;

            $date = $parameter->date
                ?? $parameter->applied_date
                ?? $parameter->change_date
                ?? $parameter->start_date
                ?? $parameter->month
                ?? $parameter->payroll_month
                ?? null;

            if (!$projectId && isset($parameter->employee_id)) {
                $projectId = Employee::where('id', $parameter->employee_id)->value('project_id');
            }

            if ($projectId && $date && $this->isUsableDate($date)) {
                $targets[] = [
                    'project_id' => (int) $projectId,
                    'date' => $date,
                ];
            }

            if (isset($parameter->requestable) && is_object($parameter->requestable)) {
                $related = $parameter->requestable;
                $relatedProject = optional($related->employee)->project_id;
                $relatedDate = $related->applied_date ?? $related->date ?? null;
                if ($relatedProject && $relatedDate && $this->isUsableDate($relatedDate)) {
                    $targets[] = [
                        'project_id' => (int) $relatedProject,
                        'date' => $relatedDate,
                    ];
                }
            }
        }

        return $targets;
    }

    private function resolveActionDate(Request $request)
    {
        $date = $this->firstFilled($request, [
            'month',
            'payroll_month',
            'deferred_month',
            'date',
            'applied_date',
            'change_date',
            'start_date',
            'action_date',
            'attendance_date',
            'attendanceDate',
        ]);
        if ($date) {
            return $date;
        }

        $route = $request->route();
        if (!$route) {
            return null;
        }

        foreach ($route->parameters() as $parameter) {
            if (!is_object($parameter)) {
                continue;
            }
            foreach (['date', 'applied_date', 'change_date', 'start_date', 'month', 'payroll_month'] as $key) {
                if (!empty($parameter->{$key}) && $this->isUsableDate($parameter->{$key})) {
                    return $parameter->{$key};
                }
            }
        }

        return null;
    }

    private function employeeIdsFromRoute(Request $request): array
    {
        $route = $request->route();
        if (!$route) {
            return [];
        }

        $ids = [];
        foreach ($route->parameters() as $parameter) {
            if ($parameter instanceof Employee) {
                $ids[] = (int) $parameter->id;
                continue;
            }
            if (is_object($parameter) && isset($parameter->employee_id) && is_numeric($parameter->employee_id)) {
                $ids[] = (int) $parameter->employee_id;
            }
        }

        return $ids;
    }

    private function firstFilled(Request $request, array $keys)
    {
        foreach ($keys as $key) {
            $value = $request->input($key) ?? $request->route($key);
            if (!empty($value) && !is_array($value) && $this->isUsableDate($value)) {
                return $value;
            }
        }

        return null;
    }

    private function isUsableDate($value): bool
    {
        if (!is_string($value) && !is_numeric($value) && !($value instanceof \DateTimeInterface)) {
            return false;
        }

        $raw = is_object($value) ? $value->format('Y-m-d') : trim((string) $value);
        if ($raw === '' || in_array(strtolower($raw), ['all', 'none', 'null'], true)) {
            return false;
        }

        try {
            $year = (int) Carbon::parse($raw)->year;
            return $year >= 2020 && $year <= 2100;
        } catch (\Exception $e) {
            return false;
        }
    }
}
