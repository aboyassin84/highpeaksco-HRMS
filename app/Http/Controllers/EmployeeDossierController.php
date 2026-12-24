<?php

namespace App\Http\Controllers;

use App\Models\Advance;
use App\Models\AnnualLeaveBalance;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\Device;
use App\Models\DeviceAssignment;
use App\Models\Employee;
use App\Models\EmployeeContract;
use App\Models\EmployeeHistory;
use App\Models\EmployeeTraining;
use App\Models\LeaveRequest;
use App\Models\Project;
use App\Models\SimCard;
use App\Models\VehicleAssignment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class EmployeeDossierController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        abort_unless($user->can('الموظفون'), 403);
        $projectIds = $user->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();
        $projects = Project::whereIn('id', $projectIds ?: [0])->orderBy('name')->get(['id', 'name']);

        $projectId = (int) $request->query('project_id', 0);
        if ($projectId && !in_array($projectId, $projectIds, true)) {
            $projectId = 0;
        }

        $q = trim((string) $request->query('q', ''));
        $employees = collect();

        if ($projectId || $q !== '') {
            $query = Employee::with(['project:id,name', 'department:id,name'])
                ->whereIn('project_id', $projectIds ?: [0])
                ->where('is_active', true);

            if ($projectId) {
                $query->where('project_id', $projectId);
            }
            if ($q !== '') {
                $query->where(function ($sub) use ($q) {
                    $sub->where('id', $q)
                        ->orWhere('job_number', 'like', '%'.$q.'%')
                        ->orWhere('name', 'like', '%'.$q.'%')
                        ->orWhere('id_number', 'like', '%'.$q.'%');
                });
            }

            $employees = $query->orderBy('name')->limit(80)->get();

            if ($employees->count() === 1 && $q !== '') {
                return redirect()->route('employee-dossier.show', $employees->first());
            }
        } elseif ($projectId === 0) {
            $employees = collect();
        }

        $projectEmployees = collect();
        if ($projectId) {
            $projectEmployees = Employee::where('project_id', $projectId)
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'job_number']);
        }

        return view('employee-dossier.index', compact(
            'projects',
            'projectId',
            'q',
            'employees',
            'projectEmployees'
        ));
    }

    public function searchEmployees(Request $request)
    {
        $user = Auth::user();
        abort_unless($user->can('الموظفون'), 403);

        $projectIds = $user->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();
        $q = trim((string) $request->query('q', ''));
        $projectId = (int) $request->query('project_id', 0);
        if ($projectId && !in_array($projectId, $projectIds, true)) {
            $projectId = 0;
        }

        $query = Employee::query()
            ->whereIn('project_id', $projectIds ?: [0])
            ->where('is_active', true);

        if ($projectId) {
            $query->where('project_id', $projectId);
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                if (preg_match('/^\d+$/', $q)) {
                    $sub->where('id', $q)
                        ->orWhere('job_number', $q);
                } else {
                    $sub->where('name', 'like', '%'.$q.'%')
                        ->orWhere('job_number', 'like', '%'.$q.'%')
                        ->orWhere('id_number', 'like', '%'.$q.'%');
                }
            });
        }

        $rows = $query->orderBy('name')->limit(40)->get(['id', 'name', 'job_number']);

        return response()->json(
            $rows->map(fn ($row) => [
                'id' => $row->id,
                'name' => $row->name,
                'job_number' => (string) ($row->job_number ?: $row->id),
                'text' => $row->name.' — '.($row->job_number ?: $row->id),
            ])->values()
        );
    }

    public function show(Employee $employee)
    {
        $user = Auth::user();
        abort_unless($user->can('الموظفون'), 403);
        $projectIds = $user->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();
        abort_unless(in_array((int) $employee->project_id, $projectIds, true), 403);

        $employee->load([
            'project:id,name',
            'department:id,name',
            'shift:id,name',
            'documents',
            'currentHousing.room.apartment.housing',
            'contracts',
        ]);

        $hideSalary = $employee->hide_salary == 1 && !$user->can('show_hidden_salary');
        $from = now()->startOfMonth()->toDateString();
        $to = now()->toDateString();

        $attendance = Attendance::query()
            ->selectRaw('status, COUNT(*) as total')
            ->where('employee_id', $employee->id)
            ->whereBetween('date', [$from, $to])
            ->groupBy('status')
            ->pluck('total', 'status');

        $currentLeave = LeaveRequest::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->orderByDesc('end_date')
            ->first();

        $annualLeaves = LeaveRequest::where('employee_id', $employee->id)
            ->where('type', 'annual')
            ->where('status', 'approved')
            ->orderByDesc('start_date')
            ->get();
        $upcomingAnnualLeave = $annualLeaves->first(function ($leave) {
            return Carbon::parse($leave->start_date)->gte(Carbon::today());
        });
        $lastAnnualLeave = $annualLeaves->first(function ($leave) {
            return Carbon::parse($leave->end_date)->lt(Carbon::today());
        });

        $advances = Advance::with('deductions')
            ->where('employee_id', $employee->id)
            ->get()
            ->map(function ($advance) {
                $advance->remaining_now = $advance->remainingAmount();
                return $advance;
            })
            ->filter(fn ($advance) => $advance->remaining_now > 0)
            ->values();

        $training = null;
        if (Schema::hasTable('employee_trainings')) {
            $training = EmployeeTraining::where('employee_id', $employee->id)
                ->where('employment_type', 'training')
                ->orderByDesc('training_end_date')
                ->first();
        }

        $devices = collect();
        if (Schema::hasColumn('devices', 'current_employee_id')) {
            $devices = Device::where('current_employee_id', $employee->id)
                ->where('status', 'assigned')
                ->get(['id', 'name', 'serial_number', 'type']);
        }
        if (class_exists(DeviceAssignment::class) && Schema::hasTable('device_assignments')) {
            $assigned = DeviceAssignment::where('employee_id', $employee->id)
                ->whereNull('return_date')
                ->with('device:id,name,serial_number,type')
                ->get()
                ->pluck('device')
                ->filter();
            $devices = $devices->concat($assigned)->unique('id')->values();
        }

        $vehicles = VehicleAssignment::where('employee_id', $employee->id)
            ->whereNull('return_date')
            ->with('vehicle')
            ->get();

        $sims = collect();
        if (Schema::hasTable('sim_cards')) {
            $sims = SimCard::where('employee_id', $employee->id)
                ->whereNull('return_date')
                ->get();
        }

        $census = null;
        if ($employee->census_card_issue_date) {
            $issue = Carbon::make($employee->census_card_issue_date);
            if ($issue) {
                $expiry = $issue->copy()->addYear();
                $census = [
                    'issue' => $issue->format('Y-m-d'),
                    'expiry' => $expiry->format('Y-m-d'),
                    'expired' => $expiry->lte(Carbon::today()),
                    'days' => Carbon::today()->diffInDays($expiry, false),
                ];
            }
        }

        $requiredDocuments = ['C.V', 'جواز سفر', 'شهادة تخرج', 'بطاقة حصر', 'عقد عمل'];
        $isLibyan = in_array($employee->nationality, ['ليبيا', 'ليبي', 'Libya'], true);
        if ($isLibyan) {
            $requiredDocuments = array_values(array_diff($requiredDocuments, ['بطاقة حصر']));
        }
        $existingDocs = $employee->documents->pluck('type')->filter()->all();
        if (in_array('بطاقة شخصية', $existingDocs, true) || in_array('جواز سفر', $existingDocs, true)) {
            $requiredDocuments = array_values(array_diff($requiredDocuments, ['جواز سفر', 'بطاقة شخصية']));
        }
        $missingDocuments = array_values(array_diff($requiredDocuments, $existingDocs));

        $missingFields = [];
        if (empty($employee->phone)) $missingFields[] = 'رقم الهاتف';
        if (empty($employee->certificate)) $missingFields[] = 'الشهادة العلمية';
        if (empty($employee->id_number)) $missingFields[] = 'الرقم الوطني / جواز السفر';
        if (empty($employee->address)) $missingFields[] = 'العنوان';
        if (empty($employee->birth_date)) $missingFields[] = 'تاريخ الميلاد';
        if (empty($employee->nationality)) $missingFields[] = 'الجنسية';

        $photo = $employee->photo
            ? asset('public/storage/'.ltrim($employee->photo, '/'))
            : asset('img/default-avatar.png');

        $hireDate = $employee->hire_date ? Carbon::parse($employee->hire_date) : null;
        $contractEnd = $employee->contract_end_date ? Carbon::parse($employee->contract_end_date) : null;

        $contracts = $employee->contracts ?? collect();
        $today = Carbon::today();
        $activeContract = $contracts->first(function ($contract) use ($today) {
            $start = Carbon::parse($contract->start_date);
            $end = Carbon::parse($contract->end_date);
            return $start->lte($today) && $end->gte($today);
        }) ?: $contracts->firstWhere('is_active', true);

        if (!$activeContract && $employee->has_contract && ($employee->contract_start_date || $employee->contract_end_date)) {
            $activeContract = (object) [
                'start_date' => $employee->contract_start_date,
                'end_date' => $employee->contract_end_date,
                'reference_number' => null,
                'delivered' => null,
                'is_active' => true,
                'notes' => 'من بيانات الموظف',
            ];
        }

        $annualLeave = $this->annualLeaveSnapshot($employee, $activeContract, $annualLeaves, $upcomingAnnualLeave, $lastAnnualLeave);
        $jobChanges = $this->recentJobChanges($employee, $hideSalary);

        return view('employee-dossier.show', compact(
            'employee',
            'hideSalary',
            'photo',
            'attendance',
            'currentLeave',
            'advances',
            'training',
            'devices',
            'vehicles',
            'sims',
            'census',
            'missingDocuments',
            'missingFields',
            'existingDocs',
            'hireDate',
            'contractEnd',
            'contracts',
            'activeContract',
            'annualLeave',
            'jobChanges'
        ));
    }

    private function annualLeaveSnapshot(Employee $employee, $activeContract, $annualLeaves, $upcomingAnnualLeave, $lastAnnualLeave): array
    {
        $remaining = $this->calculateRemainingAnnualDays($employee);
        $usedDays = $annualLeaves->sum(function ($leave) {
            return $this->countLeaveDays($leave->start_date, $leave->end_date);
        });

        $entitlementDate = null;
        $entitlementLabel = 'لا يوجد عقد لحساب موعد الإجازة';
        if ($activeContract && $activeContract->start_date) {
            $start = Carbon::parse($activeContract->start_date);
            $entitlementDate = $start->copy()->addDays(331);
            if (Carbon::today()->lt($entitlementDate)) {
                $entitlementLabel = 'يستحق الإجازة السنوية الكاملة في '.$entitlementDate->format('Y-m-d').' (بعد '.$entitlementDate->diffInDays(Carbon::today(), true).' يوماً)';
            } else {
                $entitlementLabel = 'استحق الإجازة السنوية الكاملة منذ '.$entitlementDate->format('Y-m-d');
            }
        }

        return [
            'has_contract' => (bool) ($employee->has_contract || $activeContract),
            'remaining' => $remaining,
            'used' => $usedDays,
            'entitlement_date' => $entitlementDate?->format('Y-m-d'),
            'entitlement_label' => $entitlementLabel,
            'upcoming' => $upcomingAnnualLeave,
            'last' => $lastAnnualLeave,
            'current' => $annualLeaves->first(function ($leave) {
                return Carbon::parse($leave->start_date)->lte(Carbon::today())
                    && Carbon::parse($leave->end_date)->gte(Carbon::today());
            }),
        ];
    }

    private function recentJobChanges(Employee $employee, bool $hideSalary)
    {
        if (!Schema::hasTable('employee_histories')) {
            return collect();
        }

        $since = now()->subMonths(4)->startOfDay();
        $labels = EmployeeHistory::changeTypes() + [
            'salary_change_cancelled' => 'إلغاء تغيير الراتب',
            'project_change_cancelled' => 'إلغاء تغيير المشروع',
        ];
        $rows = EmployeeHistory::where('employee_id', $employee->id)
            ->where(function ($q) use ($since) {
                $q->whereDate('change_date', '>=', $since)
                    ->orWhere('created_at', '>=', $since);
            })
            ->orderByDesc('change_date')
            ->orderByDesc('id')
            ->limit(20)
            ->get();

        $lookupIds = $rows->flatMap(fn ($row) => [$row->old_value, $row->new_value])
            ->filter(fn ($value) => is_numeric($value))
            ->map(fn ($value) => (int) $value)
            ->unique()
            ->values();
        $projects = $lookupIds->isEmpty() ? collect() : Project::whereIn('id', $lookupIds)->pluck('name', 'id');
        $departments = $lookupIds->isEmpty() ? collect() : Department::whereIn('id', $lookupIds)->pluck('name', 'id');

        return $rows->map(function ($row) use ($labels, $hideSalary, $projects, $departments) {
            $old = $row->old_value;
            $new = $row->new_value;
            if (in_array($row->change_type, ['project_change', 'department_change'], true)) {
                $map = $row->change_type === 'project_change' ? $projects : $departments;
                $old = $map[$old] ?? $old;
                $new = $map[$new] ?? $new;
            }
            $isSalaryMovement = str_contains((string) $row->change_type, 'salary')
                || in_array($row->field_name, ['base_salary', 'salary'], true);
            if ($hideSalary && $isSalaryMovement) {
                $old = 'مخفي';
                $new = 'مخفي';
            }

            return [
                'date' => optional($row->change_date)->format('Y-m-d') ?: optional($row->created_at)->format('Y-m-d'),
                'type' => $labels[$row->change_type] ?? $row->change_type,
                'from' => $old ?: '—',
                'to' => $new ?: '—',
                'reason' => $row->reason,
            ];
        });
    }

    private function calculateRemainingAnnualDays(Employee $employee): float
    {
        $contracts = EmployeeContract::where('employee_id', $employee->id)
            ->orderBy('start_date')
            ->get();
        $today = Carbon::now();
        $totalEarned = 0;

        if ($contracts->isEmpty()) {
            if (!$employee->has_contract || !$employee->contract_start_date) {
                return (float) ($employee->remaining_leaves ?? 0);
            }
            $start = Carbon::parse($employee->contract_start_date);
            $end = $employee->contract_end_date ? Carbon::parse($employee->contract_end_date) : null;
            $effectiveEnd = $end && $end->isPast() ? $end : $today;
            $totalEarned = $this->earnedAnnualDays($start, $effectiveEnd);
        } else {
            foreach ($contracts as $contract) {
                $start = Carbon::parse($contract->start_date);
                $end = Carbon::parse($contract->end_date);
                $effectiveEnd = $end->isPast() ? $end : $today;
                if ($effectiveEnd->lt($start)) {
                    continue;
                }
                $totalEarned += $this->earnedAnnualDays($start, $effectiveEnd);
            }
        }

        $usedDays = LeaveRequest::where('employee_id', $employee->id)
            ->where('type', 'annual')
            ->where('status', 'approved')
            ->get()
            ->sum(fn ($leave) => $this->countLeaveDays($leave->start_date, $leave->end_date));

        $settled = 0;
        if (Schema::hasTable('annual_leave_balances')) {
            $settled = AnnualLeaveBalance::where('employee_id', $employee->id)
                ->where('is_settled', true)
                ->sum('settled_days');
        }

        return max($totalEarned - $usedDays - $settled, 0);
    }

    private function earnedAnnualDays(Carbon $startDate, Carbon $endDate): float
    {
        $totalDays = $startDate->diffInDays($endDate, true);
        if ($totalDays < 331) {
            return floor($totalDays / 30) * 2.5;
        }
        if ($totalDays < 360) {
            return 30;
        }
        return 30 + (floor(($totalDays - 360) / 30) * 2.5);
    }

    private function countLeaveDays($startDate, $endDate): int
    {
        if (empty($startDate) || empty($endDate)) {
            return 0;
        }
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        if ($start->gt($end)) {
            return 0;
        }
        return $start->diffInDays($end, true) + 1;
    }
}
