<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\PayrollEmployeeSnapshot;
use App\Models\PortalPayrollPreview;
use App\Services\PortalEmployeePayload;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PortalEmployeeApiController extends Controller
{
    public function searchEmployees(Request $request): JsonResponse
    {
        $q = $this->normalizeSearch((string) $request->query('q', ''));
        if ($q === '' || (mb_strlen($q) < 2 && ! ctype_digit($q))) {
            return response()->json(['success' => true, 'data' => []]);
        }

        $employees = Employee::query()
            ->select([
                'id', 'name', 'job_number', 'job_title', 'is_active',
                'project_id', 'department_id', 'photo',
            ])
            ->with(['project:id,name', 'department:id,name'])
            ->where(function ($query) use ($q) {
                if ($this->isJobNumberQuery($q)) {
                    $digits = $this->jobNumberDigits($q);
                    $query->whereRaw(
                        "TRIM(LEADING '0' FROM REPLACE(REPLACE(UPPER(TRIM(IFNULL(job_number,''))), 'EMP-', ''), 'EMP', '')) = ?",
                        [$digits]
                    )->orWhereRaw('TRIM(job_number) = ?', [$q])
                     ->orWhereRaw('TRIM(job_number) = ?', ['EMP-'.$digits]);
                } else {
                    $query->where('name', 'like', '%'.$q.'%');
                }
            })
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->limit(25)
            ->get()
            ->map(fn (Employee $employee) => $this->ecsEmployeePayload($employee))
            ->values();

        return response()->json(['success' => true, 'data' => $employees]);
    }

    public function projects(): JsonResponse
    {
        $projects = \App\Models\Project::query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn ($project) => [
                'id' => (int) $project->id,
                'name' => (string) $project->name,
            ])
            ->values();

        return response()->json(['success' => true, 'data' => $projects]);
    }

    public function employee(int $employeeId): JsonResponse
    {
        $data = Cache::remember('portal:employee:'.$employeeId, 120, function () use ($employeeId) {
            $employee = Employee::query()
                ->select([
                    'id', 'name', 'job_number', 'job_title', 'is_active',
                    'project_id', 'department_id', 'photo', 'base_salary', 'currency', 'hire_date',
                ])
                ->with(['project:id,name', 'department:id,name'])
                ->find($employeeId);

            return $employee ? PortalEmployeePayload::employee($employee) : null;
        });

        if (! $data) {
            Cache::forget('portal:employee:'.$employeeId);

            return response()->json([
                'success' => false,
                'error' => 'الموظف غير موجود',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function payrollMonths(int $employeeId): JsonResponse
    {
        if (! Employee::query()->where('id', $employeeId)->exists()) {
            return response()->json([
                'success' => false,
                'error' => 'الموظف غير موجود',
            ], 404);
        }

        $since = now()->subMonths(4)->startOfMonth()->toDateString();
        $months = [];

        $approved = PayrollEmployeeSnapshot::query()
            ->select(['payroll_employee_snapshots.month'])
            ->join('payroll_approvals', 'payroll_approvals.id', '=', 'payroll_employee_snapshots.payroll_approval_id')
            ->where('payroll_employee_snapshots.employee_id', $employeeId)
            ->where('payroll_employee_snapshots.month', '>=', $since)
            ->where('payroll_approvals.status', 'approved')
            ->where(function ($query) {
                $query->where('payroll_employee_snapshots.excluded_from_payroll', false)
                    ->orWhereNull('payroll_employee_snapshots.excluded_from_payroll');
            })
            ->distinct()
            ->orderByDesc('payroll_employee_snapshots.month')
            ->pluck('month');

        foreach ($approved as $month) {
            $key = Carbon::parse($month)->format('Y-m');
            $months[$key] = [
                'month' => Carbon::parse($month)->startOfMonth()->toDateString(),
                'type' => 'approved',
            ];
        }

        $previews = PortalPayrollPreview::query()
            ->select(['portal_payroll_previews.month'])
            ->join('portal_salary_release', 'portal_salary_release.id', '=', 'portal_payroll_previews.portal_salary_release_id')
            ->where('portal_payroll_previews.employee_id', $employeeId)
            ->where('portal_payroll_previews.month', '>=', $since)
            ->where('portal_salary_release.is_visible', 1)
            ->distinct()
            ->pluck('month');

        foreach ($previews as $month) {
            $key = Carbon::parse($month)->format('Y-m');
            if (! isset($months[$key])) {
                $months[$key] = [
                    'month' => Carbon::parse($month)->startOfMonth()->toDateString(),
                    'type' => 'preview',
                ];
            }
        }

        $monthList = array_values($months);
        usort($monthList, function (array $left, array $right) {
            return strcmp($right['month'], $left['month']);
        });

        return response()->json([
            'success' => true,
            'data' => $monthList,
        ]);
    }

    public function payroll(Request $request, int $employeeId): JsonResponse
    {
        $month = (string) $request->query('month', '');
        if (! preg_match('/^\d{4}-\d{2}(-\d{2})?$/', $month)) {
            return response()->json([
                'success' => false,
                'error' => 'يجب تحديد الشهر بصيغة Y-m',
            ], 422);
        }

        if (! Employee::query()->where('id', $employeeId)->exists()) {
            return response()->json([
                'success' => false,
                'error' => 'الموظف غير موجود',
            ], 404);
        }

        $monthDate = Carbon::parse($month)->startOfMonth()->toDateString();

        $snapshot = PayrollEmployeeSnapshot::query()
            ->select('payroll_employee_snapshots.*')
            ->join('payroll_approvals', 'payroll_approvals.id', '=', 'payroll_employee_snapshots.payroll_approval_id')
            ->where('payroll_employee_snapshots.employee_id', $employeeId)
            ->whereDate('payroll_employee_snapshots.month', $monthDate)
            ->where('payroll_approvals.status', 'approved')
            ->where(function ($query) {
                $query->where('payroll_employee_snapshots.excluded_from_payroll', false)
                    ->orWhereNull('payroll_employee_snapshots.excluded_from_payroll');
            })
            ->orderByDesc('payroll_employee_snapshots.id')
            ->first();

        if ($snapshot) {
            $approval = $snapshot->approval()->first();

            return response()->json([
                'success' => true,
                'is_approved' => true,
                'data' => PortalEmployeePayload::fromSnapshot($snapshot, $approval),
            ]);
        }

        $preview = PortalPayrollPreview::query()
            ->select('portal_payroll_previews.*', 'portal_salary_release.generated_at')
            ->join('portal_salary_release', 'portal_salary_release.id', '=', 'portal_payroll_previews.portal_salary_release_id')
            ->where('portal_payroll_previews.employee_id', $employeeId)
            ->whereDate('portal_payroll_previews.month', $monthDate)
            ->where('portal_salary_release.is_visible', 1)
            ->orderByDesc('portal_payroll_previews.id')
            ->first();

        if ($preview) {
            return response()->json([
                'success' => true,
                'is_approved' => false,
                'data' => PortalEmployeePayload::fromPreview($preview),
            ]);
        }

        return response()->json([
            'success' => false,
            'error' => 'لا توجد بيانات راتب ظاهرة لهذا الشهر',
        ], 404);
    }

    public function ecsEmployee(int $employeeId): JsonResponse
    {
        $employee = Employee::query()
            ->select([
                'id', 'name', 'job_number', 'job_title', 'is_active',
                'project_id', 'department_id', 'photo',
            ])
            ->with(['project:id,name', 'department:id,name'])
            ->find($employeeId);

        if (! $employee) {
            return response()->json([
                'success' => false,
                'error' => 'الموظف غير موجود',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $this->ecsEmployeePayload($employee),
        ]);
    }

    public function ecsPhoto(int $employeeId)
    {
        $employee = Employee::query()->find($employeeId);
        $path = $this->resolvePhotoPath($employee?->photo);
        if (! $path) {
            abort(404);
        }

        return response()->file($path);
    }

    private function normalizeSearch(string $q): string
    {
        $q = trim($q);
        $arabic = ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩'];
        $western = ['0','1','2','3','4','5','6','7','8','9'];

        return str_replace($arabic, $western, $q);
    }

    private function isJobNumberQuery(string $q): bool
    {
        return (bool) preg_match('/^(EMP-?)?\d+$/i', $q);
    }

    private function jobNumberDigits(string $q): string
    {
        $digits = preg_replace('/\D+/', '', $q) ?? '';
        $digits = ltrim($digits, '0');

        return $digits === '' ? '0' : $digits;
    }

    private function resolvePhotoPath(?string $photo): ?string
    {
        if (! $photo) {
            return null;
        }

        $photo = ltrim(str_replace('\\', '/', $photo), '/');
        $photo = preg_replace('#^public/storage/#', '', $photo) ?? $photo;
        $photo = preg_replace('#^storage/#', '', $photo) ?? $photo;
        $basename = basename($photo);
        $filename = pathinfo($basename, PATHINFO_FILENAME);
        $extension = pathinfo($basename, PATHINFO_EXTENSION);

        $candidates = array_filter([
            storage_path('app/public/'.$photo),
            public_path('storage/'.$photo),
            public_path('public/storage/'.$photo),
            public_path($photo),
            $extension ? storage_path('app/public/thumbnails/'.$filename.'_48x48.'.$extension) : null,
            $extension ? public_path('storage/thumbnails/'.$filename.'_48x48.'.$extension) : null,
            storage_path('app/public/photos/'.$basename),
            public_path('storage/photos/'.$basename),
        ]);

        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    private function ecsEmployeePayload(Employee $employee): array
    {
        $photoToken = (string) env('EMPLOYEE_PHOTO_TOKEN', '');
        $photoUrl = null;
        if ($employee->photo && $photoToken !== '') {
            $photoUrl = url('/external/employee-photo/'.$employee->id.'/'.$photoToken);
        }

        return [
            'id' => (int) $employee->id,
            'name' => (string) $employee->name,
            'job_number' => $employee->job_number,
            'job_title' => $employee->job_title,
            'is_active' => (bool) $employee->is_active,
            'project_id' => $employee->project_id ? (int) $employee->project_id : null,
            'project_name' => $employee->project->name ?? null,
            'department_name' => $employee->department->name ?? null,
            'photo' => $employee->photo,
            'has_photo' => (bool) $this->resolvePhotoPath($employee->photo),
            'photo_url' => $photoUrl,
        ];
    }
}
