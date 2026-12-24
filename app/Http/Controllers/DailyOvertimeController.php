<?php

namespace App\Http\Controllers;

use App\Models\DailyOvertimeAudit;
use App\Models\DailyOvertimeRecord;
use App\Models\Employee;
use App\Models\EmployeeBonus;
use App\Models\Project;
use App\Services\DailyOvertimeCalculator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class DailyOvertimeController extends Controller
{
    public function __construct(private DailyOvertimeCalculator $calculator)
    {
    }

    public function index(Request $request)
    {
        $this->authorizePermission('تسجيل الإضافي اليومي');

        $user = Auth::user();
        $projectIds = $this->allowedProjectIds();
        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();

        $tab = $request->get('tab', 'entry');
        $selectedProjectId = (int) $request->get('project_id');
        if ($selectedProjectId && !in_array($selectedProjectId, $projectIds, true)) {
            abort(403, 'هذا المشروع غير مسموح لك.');
        }

        $workDate = $request->get('work_date', now()->toDateString());
        if ($this->isFutureDate($workDate)) {
            $workDate = now()->toDateString();
        }

        $records = collect();
        $audits = collect();
        $employees = collect();
        if ($selectedProjectId && $workDate) {
            $employees = Employee::with('shift')
                ->where('project_id', $selectedProjectId)
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'job_number', 'shift_id']);
            $records = DailyOvertimeRecord::with(['employee.shift', 'creator', 'updater', 'approver', 'canceller'])
                ->where('project_id', $selectedProjectId)
                ->whereDate('work_date', $workDate)
                ->orderByDesc('id')
                ->get();
            $audits = DailyOvertimeAudit::with('user', 'employee')
                ->where('project_id', $selectedProjectId)
                ->whereDate('work_date', $workDate)
                ->latest()
                ->limit(40)
                ->get();
        }

        $month = $request->get('month', now()->format('Y-m'));
        $totals = [];
        $totalsMeta = null;
        if ($tab === 'totals' && $selectedProjectId && preg_match('/^\d{4}-\d{2}$/', $month)) {
            [$totals, $totalsMeta] = $this->buildMonthTotals($selectedProjectId, $month);
        }

        $employeesJson = $employees->map(function ($employee) {
            return [
                'id' => $employee->id,
                'text' => trim($employee->name . ($employee->job_number ? ' — ' . $employee->job_number : '')),
                'has_shift' => (float) ($employee->shift->hours ?? 0) > 0,
            ];
        })->values();

        return view('daily-overtime.index', [
            'projects' => $projects,
            'selectedProjectId' => $selectedProjectId ?: null,
            'workDate' => $workDate,
            'records' => $records,
            'employees' => $employees,
            'employeesJson' => $employeesJson,
            'audits' => $audits,
            'tab' => $tab,
            'month' => $month,
            'totals' => $totals,
            'totalsMeta' => $totalsMeta,
            'maxDate' => now()->toDateString(),
            'canEditApproved' => $user->can('تعديل اعتماد الإضافي اليومي'),
        ]);
    }

    public function searchEmployees(Request $request)
    {
        $this->authorizePermission('تسجيل الإضافي اليومي');
        $projectIds = $this->allowedProjectIds();
        $projectId = $request->integer('project_id');
        $search = trim((string) $request->get('q', ''));

        if (!$projectId || !in_array($projectId, $projectIds, true)) {
            return response()->json(['results' => []]);
        }

        $query = Employee::query()
            ->with('shift:id,hours')
            ->where('is_active', true)
            ->where('project_id', $projectId);

        if ($search !== '') {
            $query->where(function ($inner) use ($search) {
                $inner->where('name', 'like', '%' . $search . '%')
                    ->orWhere('job_number', 'like', '%' . $search . '%');
            });
        }

        $employees = $query->orderBy('name')->limit(25)->get(['id', 'name', 'job_number', 'shift_id', 'currency']);

        return response()->json([
            'results' => $employees->map(function (Employee $employee) {
                return [
                    'id' => $employee->id,
                    'name' => $employee->name,
                    'job_number' => $employee->job_number,
                    'text' => trim($employee->name . ($employee->job_number ? ' — ' . $employee->job_number : '')),
                    'has_shift' => (float) ($employee->shift->hours ?? 0) > 0,
                    'disabled' => (float) ($employee->shift->hours ?? 0) <= 0,
                    'currency' => $employee->currency ?: 'LYD',
                ];
            })->values(),
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizePermission('تسجيل الإضافي اليومي');
        $data = $this->validateEntry($request, true);
        $this->assertProjectAllowed((int) $data['project_id']);
        $this->assertNotFuture($data['work_date']);

        $employee = $this->employeeInProject((int) $data['employee_id'], (int) $data['project_id']);
        $this->assertCanCalculate($employee);

        $exists = DailyOvertimeRecord::query()
            ->where('employee_id', $employee->id)
            ->where('project_id', $data['project_id'])
            ->whereDate('work_date', $data['work_date'])
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'employee_id' => 'هذا الموظف لديه إضافي مسجّل في نفس اليوم. عدّل السجل من الجدول أسفل الصفحة.',
            ]);
        }

        $path = $request->file('approval_document')->store('daily-overtime', 'public');
        $hours = $this->resolveHours($data);

        $record = DailyOvertimeRecord::create($this->recordHoursPayload($hours, [
            'employee_id' => $employee->id,
            'project_id' => $data['project_id'],
            'work_date' => $data['work_date'],
            'approval_document' => $path,
            'status' => 'pending',
            'notes' => $data['notes'] ?? null,
            'created_by' => Auth::id(),
        ]));

        $this->audit($record, 'created', null, $record->toAuditArray());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'تم حفظ إضافي ' . $employee->name,
                'row' => $this->recordPayload($record->fresh(['employee.shift', 'creator'])),
            ]);
        }

        return redirect()
            ->route('daily-overtime.index', [
                'project_id' => $data['project_id'],
                'work_date' => $data['work_date'],
                'tab' => 'entry',
            ])
            ->with('success', 'تم حفظ إضافي ' . $employee->name);
    }

    public function update(Request $request, DailyOvertimeRecord $dailyOvertime)
    {
        $this->assertProjectAllowed((int) $dailyOvertime->project_id);
        $this->assertCanMutate($dailyOvertime, false);

        $data = $this->validateEntry($request, false, $dailyOvertime);
        if ($dailyOvertime->regularHoursValue() > 0 && (float) ($data['special_hours'] ?? 0) > 0) {
            $data['regular_hours'] = 0;
        }
        $this->assertNotFuture($dailyOvertime->work_date->format('Y-m-d'));

        $before = $dailyOvertime->toAuditArray();
        $hours = $this->resolveHours($data);

        if ($request->hasFile('approval_document')) {
            $path = $request->file('approval_document')->store('daily-overtime', 'public');
            if ($dailyOvertime->approval_document) {
                Storage::disk('public')->delete($dailyOvertime->approval_document);
            }
            $dailyOvertime->approval_document = $path;
        }

        $dailyOvertime->fill($this->recordHoursPayload($hours, [
            'notes' => $data['notes'] ?? $dailyOvertime->notes,
            'updated_by' => Auth::id(),
        ]))->save();

        $this->audit($dailyOvertime, 'updated', $before, $dailyOvertime->fresh()->toAuditArray());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'تم تعديل السجل',
                'row' => $this->recordPayload($dailyOvertime->fresh(['employee.shift', 'creator', 'updater', 'approver'])),
            ]);
        }

        return back()->with('success', 'تم تعديل سجل الإضافي.');
    }

    public function cancel(Request $request, DailyOvertimeRecord $dailyOvertime)
    {
        $this->assertProjectAllowed((int) $dailyOvertime->project_id);
        $this->assertCanMutate($dailyOvertime, true);

        $request->validate(['reason' => 'required|string|max:500']);
        $before = $dailyOvertime->toAuditArray();

        $dailyOvertime->update([
            'status' => 'cancelled',
            'cancelled_by' => Auth::id(),
            'cancelled_at' => now(),
            'cancel_reason' => $request->reason,
            'updated_by' => Auth::id(),
        ]);

        $this->audit($dailyOvertime, 'cancelled', $before, $dailyOvertime->fresh()->toAuditArray(), $request->reason);

        return back()->with('success', 'تم إلغاء سجل الإضافي.');
    }

    public function review(Request $request)
    {
        $this->authorizeAny(['مراجعة الإضافي اليومي', 'اعتماد الإضافي اليومي', 'تعديل اعتماد الإضافي اليومي', 'تطبيق الإضافي اليومي']);

        $projectIds = $this->allowedProjectIds();
        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
        $selectedProjectId = (int) $request->get('project_id');
        if ($selectedProjectId && !in_array($selectedProjectId, $projectIds, true)) {
            abort(403, 'هذا المشروع غير مسموح لك.');
        }

        $workDate = $request->get('work_date', now()->toDateString());
        $month = $request->get('month', Carbon::parse($workDate)->format('Y-m'));

        $records = collect();
        $audits = collect();
        if ($selectedProjectId && $workDate) {
            $records = DailyOvertimeRecord::with(['employee.shift', 'creator', 'approver', 'canceller', 'updater'])
                ->where('project_id', $selectedProjectId)
                ->whereDate('work_date', $workDate)
                ->orderBy('status')
                ->orderBy('employee_id')
                ->get();
            $audits = DailyOvertimeAudit::with('user', 'employee')
                ->where('project_id', $selectedProjectId)
                ->whereDate('work_date', $workDate)
                ->latest()
                ->limit(50)
                ->get();
        }

        $monthTotals = [];
        $monthMeta = null;
        if ($selectedProjectId && preg_match('/^\d{4}-\d{2}$/', $month)) {
            [$monthTotals, $monthMeta] = $this->buildMonthTotals($selectedProjectId, $month);
        }

        return view('daily-overtime.review', [
            'projects' => $projects,
            'selectedProjectId' => $selectedProjectId ?: null,
            'workDate' => $workDate,
            'month' => $month,
            'records' => $records,
            'audits' => $audits,
            'monthTotals' => $monthTotals,
            'monthMeta' => $monthMeta,
            'canApprove' => Auth::user()->can('اعتماد الإضافي اليومي'),
            'canEditApproved' => Auth::user()->can('تعديل اعتماد الإضافي اليومي'),
            'canApply' => Auth::user()->can('تطبيق الإضافي اليومي'),
        ]);
    }

    public function approveDay(Request $request)
    {
        $this->authorizePermission('اعتماد الإضافي اليومي');
        $data = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'work_date' => 'required|date',
        ]);
        $this->assertProjectAllowed((int) $data['project_id']);

        $records = DailyOvertimeRecord::with('employee.shift')
            ->where('project_id', $data['project_id'])
            ->whereDate('work_date', $data['work_date'])
            ->where('status', 'pending')
            ->get();

        if ($records->isEmpty()) {
            return back()->with('warning', 'لا توجد سجلات مسجّلة بانتظار الاعتماد في هذا اليوم.');
        }

        DB::transaction(function () use ($records, $data) {
            foreach ($records as $record) {
                $before = $record->toAuditArray();
                $record->update([
                    'status' => 'approved',
                    'approved_by' => Auth::id(),
                    'approved_at' => now(),
                    'updated_by' => Auth::id(),
                ]);
                $this->audit($record, 'approved', $before, $record->fresh()->toAuditArray());
            }
        });

        return back()->with('success', 'تم اعتماد إضافي اليوم لـ ' . $records->count() . ' سجل. المبلغ يبقى حسب الراتب الحالي حتى التطبيق.');
    }

    public function revertDay(Request $request)
    {
        $this->authorizePermission('تعديل اعتماد الإضافي اليومي');
        $data = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'work_date' => 'required|date',
        ]);
        $this->assertProjectAllowed((int) $data['project_id']);

        $records = DailyOvertimeRecord::query()
            ->where('project_id', $data['project_id'])
            ->whereDate('work_date', $data['work_date'])
            ->where('status', 'approved')
            ->get();

        if ($records->isEmpty()) {
            return back()->with('warning', 'لا توجد سجلات معتمدة يمكن فك اعتمادها.');
        }

        DB::transaction(function () use ($records) {
            foreach ($records as $record) {
                $before = $record->toAuditArray();
                $record->update([
                    'status' => 'pending',
                    'approved_by' => null,
                    'approved_at' => null,
                    'updated_by' => Auth::id(),
                ]);
                $this->audit($record, 'approval_reverted', $before, $record->fresh()->toAuditArray());
            }
        });

        return back()->with('success', 'تم فك اعتماد اليوم. يمكن التعديل ثم الاعتماد من جديد.');
    }

    public function cancelDay(Request $request)
    {
        $data = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'work_date' => 'required|date',
            'reason' => 'required|string|max:500',
        ]);
        $this->assertProjectAllowed((int) $data['project_id']);

        $query = DailyOvertimeRecord::query()
            ->where('project_id', $data['project_id'])
            ->whereDate('work_date', $data['work_date'])
            ->whereIn('status', ['pending', 'approved']);

        if (!Auth::user()->can('تعديل اعتماد الإضافي اليومي')) {
            $this->authorizePermission('اعتماد الإضافي اليومي');
            $query->where('status', 'pending');
        } else {
            $this->authorizeAny(['اعتماد الإضافي اليومي', 'تعديل اعتماد الإضافي اليومي']);
        }

        $records = $query->get();
        if ($records->isEmpty()) {
            return back()->with('warning', 'لا توجد سجلات قابلة للإلغاء في هذا اليوم.');
        }

        DB::transaction(function () use ($records, $data) {
            foreach ($records as $record) {
                $before = $record->toAuditArray();
                $record->update([
                    'status' => 'cancelled',
                    'cancelled_by' => Auth::id(),
                    'cancelled_at' => now(),
                    'cancel_reason' => $data['reason'],
                    'updated_by' => Auth::id(),
                ]);
                $this->audit($record, 'day_cancelled', $before, $record->fresh()->toAuditArray(), $data['reason']);
            }
        });

        return back()->with('success', 'تم إلغاء ' . $records->count() . ' سجل في هذا اليوم.');
    }

    public function applyMonth(Request $request)
    {
        $this->authorizePermission('تطبيق الإضافي اليومي');
        $data = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'month' => 'required|date_format:Y-m',
        ]);
        $this->assertProjectAllowed((int) $data['project_id']);

        $start = Carbon::parse($data['month'] . '-01')->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $records = DailyOvertimeRecord::with('employee.shift')
            ->where('project_id', $data['project_id'])
            ->whereBetween('work_date', [$start->toDateString(), $end->toDateString()])
            ->where('status', 'approved')
            ->get();

        if ($records->isEmpty()) {
            return back()->with('warning', 'لا توجد سجلات معتمدة جاهزة للتطبيق في هذا الشهر.');
        }

        $unready = $records->filter(function (DailyOvertimeRecord $record) {
            return !$this->calculator->snapshot($record->employee)['can_calculate'];
        });
        if ($unready->isNotEmpty()) {
            $names = $unready->map(fn ($r) => $r->employee->name)->unique()->implode('، ');
            return back()->with('error', 'تعذر التطبيق. الموظفون التاليون بلا شيفت/ساعات عمل: ' . $names);
        }

        DB::transaction(function () use ($records, $end) {
            foreach ($records->groupBy('employee_id') as $employeeRecords) {
                /** @var \Illuminate\Support\Collection $employeeRecords */
                $first = $employeeRecords->first();
                $employee = $first->employee;
                $snapshot = $this->calculator->snapshot($employee);
                $total = 0;
                $hoursText = [];

                foreach ($employeeRecords as $record) {
                    $amount = $this->calculator->combinedAmount(
                        $record->regularHoursValue(),
                        $record->specialHoursValue(),
                        (float) $record->rate_multiplier,
                        $snapshot
                    );
                    $total += $amount;
                    $hoursText[] = $record->typeLabel();
                }

                $bonus = EmployeeBonus::create([
                    'employee_id' => $employee->id,
                    'bonus_type' => 'overtime',
                    'attendance_id' => null,
                    'amount' => round($total, 2),
                    'applied_date' => $end->toDateString(),
                    'notes' => 'إضافي يومي مطبّق — ' . implode(' + ', $hoursText)
                        . ' | راتب عند التطبيق: ' . number_format($snapshot['base_salary'], 2) . ' ' . $snapshot['currency']
                        . ' | يوم=' . number_format($snapshot['daily_rate'], 2),
                ]);

                foreach ($employeeRecords as $record) {
                    $before = $record->toAuditArray();
                    $amount = $this->calculator->combinedAmount(
                        $record->regularHoursValue(),
                        $record->specialHoursValue(),
                        (float) $record->rate_multiplier,
                        $snapshot
                    );
                    $record->update([
                        'status' => 'applied',
                        'applied_bonus_id' => $bonus->id,
                        'applied_at' => now(),
                        'applied_by' => Auth::id(),
                        'applied_base_salary' => $snapshot['base_salary'],
                        'applied_daily_rate' => $snapshot['daily_rate'],
                        'applied_hourly_rate' => $snapshot['hourly_rate'],
                        'applied_amount' => $amount,
                        'applied_currency' => $snapshot['currency'],
                        'updated_by' => Auth::id(),
                    ]);
                    $this->audit($record, 'applied', $before, $record->fresh()->toAuditArray(), 'bonus#' . $bonus->id);
                }
            }
        });

        return back()->with('success', 'تم تطبيق الإضافي المعتمد على رواتب الموظفين. لا يمكن التعديل بعد الآن.');
    }

    private function buildMonthTotals(int $projectId, string $month): array
    {
        $start = Carbon::parse($month . '-01')->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $records = DailyOvertimeRecord::with('employee.shift')
            ->where('project_id', $projectId)
            ->whereBetween('work_date', [$start->toDateString(), $end->toDateString()])
            ->where('status', '!=', 'cancelled')
            ->orderBy('employee_id')
            ->get();

        $grouped = [];
        $grand = 0;
        $hours = 0;

        foreach ($records as $record) {
            $calc = $record->liveCalculation();
            $amount = (float) ($calc['amount'] ?? 0);
            $id = $record->employee_id;
            if (!isset($grouped[$id])) {
                $grouped[$id] = [
                    'employee' => $record->employee,
                    'regular_hours' => 0,
                    'special_hours' => 0,
                    'days' => 0,
                    'amount' => 0,
                    'pending' => 0,
                    'approved' => 0,
                    'applied' => 0,
                    'currency' => $calc['currency'] ?? 'LYD',
                    'daily_rate' => $calc['daily_rate'] ?? 0,
                    'base_salary' => $calc['base_salary'] ?? 0,
                    'frozen' => $record->status === 'applied',
                    'details' => [],
                ];
            }
            $grouped[$id]['days']++;
            $grouped[$id]['regular_hours'] += $record->regularHoursValue();
            $grouped[$id]['special_hours'] += $record->specialHoursValue();
            $grouped[$id]['amount'] += $amount;
            $grouped[$id][$record->status] = ($grouped[$id][$record->status] ?? 0) + 1;
            $grouped[$id]['details'][] = [
                'date' => optional($record->work_date)->format('Y-m-d'),
                'hours' => round($record->regularHoursValue() + $record->specialHoursValue(), 2),
                'multiplier' => (float) $record->rate_multiplier,
                'rate_label' => $this->rateLabel((float) $record->rate_multiplier, $record->regularHoursValue(), $record->specialHoursValue()),
                'amount' => $amount,
                'status' => $record->statusLabel(),
                'notes' => $record->notes,
            ];
            $grand += $amount;
            $hours += $record->regularHoursValue() + $record->specialHoursValue();
        }

        $meta = [
            'employees' => count($grouped),
            'hours' => $hours,
            'amount' => $grand,
            'records' => $records->count(),
        ];

        foreach ($grouped as &$row) {
            usort($row['details'], fn ($a, $b) => strcmp($a['date'] ?? '', $b['date'] ?? ''));
        }
        unset($row);

        return [array_values($grouped), $meta];
    }

    private function rateLabel(float $multiplier, float $regularHours, float $specialHours): string
    {
        if ($specialHours <= 0 && $regularHours > 0) {
            return 'ساعة بساعة';
        }

        return match (true) {
            abs($multiplier - 2.0) < 0.01 => 'ساعتين',
            abs($multiplier - 1.5) < 0.01 => 'ساعة ونصف',
            abs($multiplier - 1.25) < 0.01 => 'ساعة وربع',
            abs($multiplier - 1.0) < 0.01 => 'ساعة بساعة',
            default => '×' . rtrim(rtrim(number_format($multiplier, 2), '0'), '.'),
        };
    }

    private function validateEntry(Request $request, bool $requireFile, ?DailyOvertimeRecord $existing = null): array
    {
        $rules = [
            'regular_hours' => 'nullable|numeric|min:0|max:24',
            'special_hours' => 'required|numeric|min:0.25|max:24',
            'rate_multiplier' => 'required|in:1.5,2',
            'notes' => 'nullable|string|max:1000',
            'approval_document' => ($requireFile ? 'required' : 'nullable') . '|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
        ];

        if ($requireFile) {
            $rules['project_id'] = 'required|exists:projects,id';
            $rules['work_date'] = 'required|date';
            $rules['employee_id'] = 'required|exists:employees,id';
        }

        $data = $request->validate($rules);
        $data['regular_hours'] = 0;
        $special = (float) ($data['special_hours'] ?? 0);
        if ($special <= 0) {
            throw ValidationException::withMessages([
                'special_hours' => 'أدخل ساعات الإضافي المميز.',
            ]);
        }
        if ($special > 24) {
            throw ValidationException::withMessages([
                'special_hours' => 'عدد الساعات لا يتجاوز 24 ساعة في اليوم.',
            ]);
        }

        return $data;
    }

    private function resolveHours(array $data): array
    {
        $special = round((float) ($data['special_hours'] ?? 0), 2);

        return [
            'regular_hours' => 0,
            'special_hours' => $special,
            'hours' => $special,
            'overtime_type' => 'special',
            'rate_multiplier' => (float) $data['rate_multiplier'],
        ];
    }

    private function recordHoursPayload(array $hours, array $extra = []): array
    {
        $payload = array_merge($extra, [
            'overtime_type' => $hours['overtime_type'],
            'hours' => $hours['hours'],
            'rate_multiplier' => $hours['rate_multiplier'],
        ]);

        if (\Illuminate\Support\Facades\Schema::hasColumn('daily_overtime_records', 'regular_hours')) {
            $payload['regular_hours'] = $hours['regular_hours'];
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('daily_overtime_records', 'special_hours')) {
            $payload['special_hours'] = $hours['special_hours'];
        }

        return $payload;
    }

    private function allowedProjectIds(): array
    {
        return Auth::user()->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();
    }

    private function assertProjectAllowed(int $projectId): void
    {
        if (!in_array($projectId, $this->allowedProjectIds(), true)) {
            abort(403, 'هذا المشروع غير مسموح لك.');
        }
    }

    private function employeeInProject(int $employeeId, int $projectId): Employee
    {
        $employee = Employee::with('shift')->where('id', $employeeId)->where('project_id', $projectId)->first();
        if (!$employee) {
            throw ValidationException::withMessages(['employee_id' => 'الموظف غير تابع للمشروع المحدد.']);
        }
        if (!$employee->is_active) {
            throw ValidationException::withMessages(['employee_id' => 'الموظف غير نشط.']);
        }

        return $employee;
    }

    private function assertCanCalculate(Employee $employee): void
    {
        if (!$this->calculator->snapshot($employee)['can_calculate']) {
            throw ValidationException::withMessages([
                'employee_id' => 'لا يمكن تسجيل إضافي: الموظف بلا شيفت أو ساعات الشيفت غير محددة.',
            ]);
        }
    }

    private function assertNotFuture(string $date): void
    {
        if ($this->isFutureDate($date)) {
            throw ValidationException::withMessages(['work_date' => 'لا يسمح بتاريخ مستقبلي.']);
        }
    }

    private function isFutureDate(string $date): bool
    {
        return Carbon::parse($date)->startOfDay()->gt(now()->startOfDay());
    }

    private function assertCanMutate(DailyOvertimeRecord $record, bool $isCancel): void
    {
        if ($record->isLocked()) {
            abort(403, 'لا يمكن التعديل بعد تطبيق الإضافي على الراتب.');
        }

        $user = Auth::user();
        if ($record->status === 'approved') {
            if (!$user->can('تعديل اعتماد الإضافي اليومي')) {
                abort(403, 'السجل معتمد. تعديل الاعتماد متاح لمدير الشؤون الإدارية.');
            }
            return;
        }

        if ($record->status === 'cancelled') {
            abort(403, 'السجل ملغى.');
        }

        if ($isCancel) {
            $this->authorizeAny(['تسجيل الإضافي اليومي', 'اعتماد الإضافي اليومي', 'تعديل اعتماد الإضافي اليومي']);
            return;
        }

        $this->authorizeAny(['تسجيل الإضافي اليومي', 'اعتماد الإضافي اليومي', 'تعديل اعتماد الإضافي اليومي']);
    }

    private function authorizePermission(string $name): void
    {
        if (!Auth::user()?->can($name)) {
            abort(403, 'ليست لديك صلاحية هذا الإجراء.');
        }
    }

    private function authorizeAny(array $names): void
    {
        $user = Auth::user();
        foreach ($names as $name) {
            if ($user?->can($name)) {
                return;
            }
        }
        abort(403, 'ليست لديك صلاحية هذا الإجراء.');
    }

    private function audit(DailyOvertimeRecord $record, string $action, ?array $before, ?array $after, ?string $notes = null): void
    {
        DailyOvertimeAudit::create([
            'daily_overtime_record_id' => $record->id,
            'project_id' => $record->project_id,
            'employee_id' => $record->employee_id,
            'work_date' => $record->work_date,
            'action' => $action,
            'user_id' => Auth::id(),
            'before_data' => $before,
            'after_data' => $after,
            'notes' => $notes,
        ]);
    }

    private function recordPayload(DailyOvertimeRecord $record): array
    {
        $calc = $record->liveCalculation();

        return [
            'id' => $record->id,
            'employee_name' => $record->employee->name,
            'job_number' => $record->employee->job_number,
            'hours' => (float) $record->hours,
            'regular_hours' => $record->regularHoursValue(),
            'special_hours' => $record->specialHoursValue(),
            'type_label' => $record->typeLabel(),
            'status' => $record->status,
            'status_label' => $record->statusLabel(),
            'document_url' => asset('storage/' . $record->approval_document),
            'creator' => $record->creator->name ?? '',
            'notes' => $record->notes,
            'overtime_type' => $record->overtime_type,
            'rate_multiplier' => (float) $record->rate_multiplier,
        ];
    }
}
