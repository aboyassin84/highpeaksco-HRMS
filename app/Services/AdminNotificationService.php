<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\EmployeeTraining;
use App\Models\LeavePass;
use App\Models\LeaveRequest;
use App\Models\PayrollApproval;
use App\Models\PortalEmployeeRequest;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class AdminNotificationService
{
    public function build(array $projectIds, bool $includePortal = false): array
    {
        $projectIds = array_values(array_filter(array_map('intval', $projectIds)));
        if ($projectIds === []) {
            return [
                'groups' => collect(),
                'activeLeaves' => collect(),
                'total' => 0,
                'urgent' => 0,
            ];
        }

        $leave = $this->leaveEnding($projectIds);
        $upcomingAnnual = $this->upcomingAnnualLeaves($projectIds);
        $unpaid = $this->unpaidLeaves($projectIds);
        $contracts = $this->contracts($projectIds);
        $census = $this->censusCards($projectIds);
        $missing = $this->missingFiles($projectIds);
        $training = $this->trainings($projectIds);
        $overduePasses = $this->overdueLeavePasses($projectIds);
        $absences = $this->repeatedAbsences($projectIds);
        $activeLeaves = $this->activeLeaves($projectIds);

        $groups = collect([
            $this->group('census', 'بطاقات الحصر', 'إصدار + سنة واحدة', 'fa-id-card', 'gold', route('census-cards.report'), $census),
            $this->group('contracts', 'العقود', 'منتهية أو خلال 30 يوماً', 'fa-file-signature', 'amber', route('contracts.manage'), $contracts),
            $this->group('missing', 'نواقص الملفات', 'بيانات أو مستندات ناقصة · بدون القوة التشغيلية و العمالة', 'fa-folder-open', 'rose', route('employees.missing-data-report'), $missing['items'], $missing['total']),
            $this->group('training', 'تحت التدريب', 'انتهاء فترة التجربة', 'fa-user-graduate', 'teal', route('monthly.recruitment'), $training),
            $this->group('leave_passes', 'أذون الانصراف', 'تجاوزت ولم تُقفل', 'fa-hourglass-end', 'red', route('leave_passes.report_page'), $overduePasses),
            $this->group('absences', 'غياب متكرر', '3 أيام فأكثر هذا الشهر بدون إذن', 'fa-user-xmark', 'slate', route('attendances.index'), $absences),
            $this->group('annual_leave', 'عودة قريبة من إجازة', 'متبقي 15 يوماً أو أقل على العودة', 'fa-umbrella-beach', 'blue', route('notifications.active-leaves'), $leave),
            $this->group('upcoming_annual', 'إجازة سنوية قادمة', 'تبدأ خلال 60 يوماً', 'fa-calendar-check', 'cyan', route('annual_leave.index'), $upcomingAnnual),
            $this->group('unpaid', 'إجازة بدون مرتب', 'موظفون بالدولار', 'fa-dollar-sign', 'violet', route('attendances.index'), $unpaid),
        ]);

        if ($includePortal) {
            $groups->splice(4, 0, [
                $this->group('portal_requests', 'طلبات البوابة', 'معلّقة أكثر من يومين', 'fa-inbox', 'indigo', route('portal-employee-requests.index'), $this->pendingPortalRequests($projectIds)),
            ]);
            $groups->splice(6, 0, [
                $this->group('payroll', 'مرتبات معتمدة', 'بعد الاعتماد للبوابة', 'fa-sack-dollar', 'green', route('portal-salary-release.index'), $this->approvedPayroll($projectIds)),
            ]);
        }

        $groups = $groups->filter(fn ($group) => $group['count'] > 0 || $group['key'] === 'upcoming_annual')->values();

        $total = $groups->sum('count');
        $urgent = $groups->sum(fn ($group) => collect($group['items'])->where('severity', 'danger')->count());

        return [
            'groups' => $groups,
            'activeLeaves' => $activeLeaves,
            'total' => $total,
            'urgent' => $urgent,
        ];
    }

    private function group(string $key, string $title, string $hint, string $icon, string $tone, string $url, Collection $items, ?int $total = null): array
    {
        $sample = $items->count();
        $count = $total ?? $sample;
        if ($count > $sample && $sample > 0) {
            $hint .= ' · يظهر '.$sample.' كعينة من '.$count;
        }

        return [
            'key' => $key,
            'title' => $title,
            'hint' => $hint,
            'icon' => $icon,
            'tone' => $tone,
            'url' => $url,
            'items' => $items->values(),
            'count' => $count,
            'sample' => $sample,
        ];
    }

    private function item(array $data): array
    {
        return array_merge([
            'name' => '',
            'project' => '',
            'meta' => '',
            'detail' => '',
            'badge' => '',
            'severity' => 'info',
            'url' => null,
        ], $data);
    }

    private function employeeUrl(?int $id): ?string
    {
        if (!$id) {
            return null;
        }

        return route('employees.edit', $id);
    }

    private function leaveEnding(array $projectIds): Collection
    {
        $today = Carbon::today();
        $items = collect();
        $leaves = LeaveRequest::with(['employee:id,name,job_number,project_id,department_id', 'employee.project:id,name'])
            ->whereIn('type', ['annual', 'unpaid'])
            ->where('status', 'approved')
            ->where('end_date', '>=', $today)
            ->whereHas('employee', fn ($q) => $q->whereIn('project_id', $projectIds)->where('is_active', true))
            ->get();

        foreach ($leaves as $leave) {
            $span = Carbon::parse($leave->start_date)->diffInDays(Carbon::parse($leave->end_date), true) + 1;
            if ($leave->type === 'unpaid' && $span <= 10) {
                continue;
            }
            $days = $today->diffInDays(Carbon::parse($leave->end_date), true);
            $severity = null;
            $label = null;
            if ($days <= 1) {
                $severity = 'danger';
                $label = $days === 0 ? 'اليوم' : 'غداً';
            } elseif ($days <= 5) {
                $severity = 'danger';
                $label = $days.' أيام';
            } elseif ($days <= 15) {
                $severity = 'warning';
                $label = $days.' يوماً';
            }
            if (!$severity || !$leave->employee) {
                continue;
            }
            $items->push($this->item([
                'name' => $leave->employee->name,
                'project' => $leave->employee->project->name ?? '',
                'meta' => $leave->type === 'unpaid' ? 'أجازة بدون مرتب' : '',
                'detail' => 'العودة '.Carbon::parse($leave->end_date)->format('Y-m-d'),
                'badge' => $label,
                'severity' => $severity,
                'url' => $this->employeeUrl($leave->employee->id),
            ]));
        }

        return $items;
    }

    private function upcomingAnnualLeaves(array $projectIds): Collection
    {
        $today = Carbon::today();
        $until = $today->copy()->addDays(60);

        $leaves = LeaveRequest::with(['employee:id,name,project_id', 'employee.project:id,name'])
            ->where('type', 'annual')
            ->where('status', 'approved')
            ->whereDate('start_date', '>=', $today)
            ->whereDate('start_date', '<=', $until)
            ->whereHas('employee', fn ($q) => $q->whereIn('project_id', $projectIds)->where('is_active', true))
            ->orderBy('start_date')
            ->get()
            ->unique('employee_id');

        return $leaves->map(function ($leave) use ($today) {
            if (!$leave->employee) {
                return null;
            }
            $start = Carbon::parse($leave->start_date);
            $end = Carbon::parse($leave->end_date);
            $days = $today->diffInDays($start, true);
            return $this->item([
                'name' => $leave->employee->name,
                'project' => $leave->employee->project->name ?? '',
                'detail' => $start->format('Y-m-d').' ← '.$end->format('Y-m-d'),
                'badge' => $days === 0 ? 'اليوم' : 'بعد '.$days.' يوم',
                'severity' => $days <= 14 ? 'danger' : ($days <= 30 ? 'warning' : 'info'),
                'url' => $this->employeeUrl($leave->employee->id),
            ]);
        })->filter()->values();
    }

    private function unpaidLeaves(array $projectIds): Collection
    {
        $today = Carbon::today();
        $records = Attendance::with(['employee:id,name,project_id,currency,is_active', 'employee.project:id,name'])
            ->where('status', 'unpaid_leave')
            ->where('date', '>=', $today->copy()->subDays(90))
            ->whereHas('employee', fn ($q) => $q->whereIn('project_id', $projectIds)->where('is_active', true)->where('currency', 'USD'))
            ->orderBy('employee_id')
            ->orderBy('date')
            ->get();

        $items = collect();
        foreach ($records->groupBy('employee_id') as $rows) {
            $employee = $rows->first()->employee;
            if (!$employee) {
                continue;
            }
            $periodStart = null;
            $periodEnd = null;
            foreach ($rows->sortBy('date') as $row) {
                $date = Carbon::parse($row->date);
                if ($periodEnd && $date->equalTo($periodEnd->copy()->addDay())) {
                    $periodEnd = $date;
                    continue;
                }
                $this->pushUnpaidPeriod($items, $employee, $periodStart, $periodEnd, $today);
                $periodStart = $date;
                $periodEnd = $date;
            }
            $this->pushUnpaidPeriod($items, $employee, $periodStart, $periodEnd, $today);
        }

        return $items;
    }

    private function pushUnpaidPeriod(Collection $items, $employee, $start, $end, Carbon $today): void
    {
        if (!$start || !$end || $start->gt($today) || $end->lt($today)) {
            return;
        }
        $remain = $today->diffInDays($end, true);
        $items->push($this->item([
            'name' => $employee->name,
            'project' => $employee->project->name ?? '',
            'meta' => 'USD',
            'detail' => $start->format('Y-m-d').' ← '.$end->format('Y-m-d'),
            'badge' => $remain.' يوم',
            'severity' => $remain <= 5 ? 'danger' : 'info',
            'url' => $this->employeeUrl($employee->id),
        ]));
    }

    private function contracts(array $projectIds): Collection
    {
        if (!Schema::hasColumn('employees', 'contract_end_date')) {
            return collect();
        }

        $today = Carbon::today();
        $employees = Employee::with(['project:id,name'])
            ->whereIn('project_id', $projectIds)
            ->where('is_active', true)
            ->when(Schema::hasColumn('employees', 'has_contract'), fn ($q) => $q->where('has_contract', true))
            ->whereNotNull('contract_end_date')
            ->whereDate('contract_end_date', '<=', $today->copy()->addDays(30))
            ->orderBy('contract_end_date')
            ->get(['id', 'name', 'project_id', 'contract_end_date']);

        return $employees->map(function ($employee) use ($today) {
            $end = Carbon::parse($employee->contract_end_date);
            $expired = $end->lt($today);
            $days = $expired ? $today->diffInDays($end, true) : $today->diffInDays($end, true);
            return $this->item([
                'name' => $employee->name,
                'project' => $employee->project->name ?? '',
                'detail' => ($expired ? 'انتهى ' : 'ينتهي ').$end->format('Y-m-d'),
                'badge' => $expired ? 'منتهٍ منذ '.$days.' يوم' : $days.' يوماً',
                'severity' => $expired || $days <= 7 ? 'danger' : 'warning',
                'url' => $this->employeeUrl($employee->id),
            ]);
        });
    }

    private function censusCards(array $projectIds): Collection
    {
        $today = Carbon::today();
        $employees = Employee::with(['project:id,name'])
            ->whereIn('project_id', $projectIds)
            ->where('is_active', true)
            ->whereNotNull('census_card_issue_date')
            ->where('census_card_issue_date', '!=', '')
            ->get(['id', 'name', 'project_id', 'census_card_issue_date']);

        return $employees->map(function ($employee) use ($today) {
            $issue = Carbon::make($employee->census_card_issue_date);
            if (!$issue) {
                return null;
            }
            $expiry = $issue->copy()->addYear();
            $expired = $expiry->lte($today);
            $days = $expired ? $today->diffInDays($expiry, true) : $today->diffInDays($expiry, true);
            if (!$expired && $days > 30) {
                return null;
            }
            return $this->item([
                'name' => $employee->name,
                'project' => $employee->project->name ?? '',
                'detail' => 'تنتهي '.$expiry->format('Y-m-d'),
                'badge' => $expired ? 'منتهية '.$days.' يوم' : $days.' يوماً',
                'severity' => $expired || $days <= 15 ? 'danger' : 'warning',
                'url' => route('census-cards.report'),
            ]);
        })->filter()->sortBy(fn ($row) => $row['severity'] === 'danger' ? 0 : 1)->values();
    }

    private function missingFiles(array $projectIds): array
    {
        $with = ['project:id,name'];
        if (Schema::hasTable('employee_documents')) {
            $with[] = 'documents:id,employee_id,type';
        }

        $employees = Employee::query()
            ->whereIn('project_id', $projectIds)
            ->where('is_active', true)
            ->whereDoesntHave('department', fn ($q) => $q->where('name', 'القوة التشغيلية و العمالة'))
            ->with($with)
            ->orderBy('name')
            ->get(['id', 'name', 'project_id', 'phone', 'certificate', 'id_number', 'address', 'birth_date', 'nationality']);

        $items = $employees->map(function ($employee) {
            $missing = $this->missingProfileItems($employee);
            if ($missing === []) {
                return null;
            }
            $count = count($missing);
            return $this->item([
                'name' => $employee->name,
                'project' => $employee->project->name ?? '',
                'detail' => implode(' · ', $missing),
                'badge' => $count.' نواقص',
                'severity' => $count >= 4 ? 'danger' : 'warning',
                'url' => $this->employeeUrl($employee->id),
            ]);
        })->filter()->values();

        return [
            'items' => $items->take(40)->values(),
            'total' => $items->count(),
        ];
    }

    private function missingProfileItems(Employee $employee): array
    {
        $missing = [];
        if (empty($employee->phone)) $missing[] = 'هاتف';
        if (empty($employee->certificate)) $missing[] = 'شهادة';
        if (empty($employee->id_number)) $missing[] = 'رقم وطني';
        if (empty($employee->address)) $missing[] = 'عنوان';
        if (empty($employee->birth_date)) $missing[] = 'ميلاد';
        if (empty($employee->nationality)) $missing[] = 'جنسية';

        if (!$employee->relationLoaded('documents')) {
            return $missing;
        }

        $required = ['C.V', 'جواز سفر', 'شهادة تخرج', 'بطاقة حصر', 'عقد عمل'];
        if (in_array($employee->nationality, ['ليبيا', 'ليبي', 'Libya'], true)) {
            $required = array_values(array_diff($required, ['بطاقة حصر']));
        }

        $existing = $employee->documents->pluck('type')->filter()->all();

        if (in_array('بطاقة شخصية', $existing, true) || in_array('جواز سفر', $existing, true)) {
            $required = array_values(array_diff($required, ['جواز سفر', 'بطاقة شخصية']));
        }

        foreach (array_diff($required, $existing) as $document) {
            $missing[] = $document;
        }

        return $missing;
    }

    private function trainings(array $projectIds): Collection
    {
        if (!Schema::hasTable('employee_trainings')) {
            return collect();
        }

        $rows = EmployeeTraining::with(['employee:id,name,project_id,is_active', 'employee.project:id,name'])
            ->where('employment_type', 'training')
            ->whereNotNull('training_end_date')
            ->whereDate('training_end_date', '<=', now()->addDays(30))
            ->whereHas('employee', fn ($q) => $q->whereIn('project_id', $projectIds)->where('is_active', true))
            ->orderBy('training_end_date')
            ->get()
            ->unique('employee_id');

        $today = Carbon::today();
        return $rows->map(function ($row) use ($today) {
            $employee = $row->employee;
            if (!$employee) {
                return null;
            }
            $end = Carbon::parse($row->training_end_date);
            $expired = $end->lt($today);
            $days = $today->diffInDays($end, true);
            return $this->item([
                'name' => $employee->name,
                'project' => $employee->project->name ?? '',
                'detail' => 'نهاية التدريب '.$end->format('Y-m-d'),
                'badge' => $expired ? 'انتهى' : $days.' يوماً',
                'severity' => $expired || $days <= 15 ? 'danger' : 'warning',
                'url' => route('monthly.recruitment'),
            ]);
        })->filter()->values();
    }

    private function pendingPortalRequests(array $projectIds): Collection
    {
        if (!Schema::hasTable('portal_employee_requests')) {
            return collect();
        }

        $cutoff = now()->subDays(2);
        $rows = PortalEmployeeRequest::with(['employee:id,name,project_id', 'employee.project:id,name', 'project:id,name'])
            ->where('status', 'pending')
            ->where('created_at', '<=', $cutoff)
            ->where(function ($q) use ($projectIds) {
                $q->whereIn('project_id', $projectIds)
                    ->orWhereHas('employee', fn ($e) => $e->whereIn('project_id', $projectIds));
            })
            ->orderBy('created_at')
            ->limit(40)
            ->get();

        return $rows->map(function ($row) {
            $days = $row->created_at ? $row->created_at->diffInDays(now(), true) : 0;
            return $this->item([
                'name' => $row->employee->name ?? 'موظف',
                'project' => $row->project->name ?? $row->employee->project->name ?? '',
                'meta' => $row->categoryLabel(),
                'detail' => 'منذ '.$row->created_at?->format('Y-m-d'),
                'badge' => $days.' يوم',
                'severity' => $days >= 5 ? 'danger' : 'warning',
                'url' => route('portal-employee-requests.index'),
            ]);
        });
    }

    private function overdueLeavePasses(array $projectIds): Collection
    {
        $now = Carbon::now();
        $rows = LeavePass::with(['employee:id,name,project_id', 'employee.project:id,name', 'project:id,name'])
            ->whereNull('actual_return_time')
            ->whereNull('is_committed')
            ->where(function ($query) use ($projectIds) {
                $query->whereIn('project_id', $projectIds)
                    ->orWhereHas('employee', fn ($e) => $e->whereIn('project_id', $projectIds));
            })
            ->where(function ($query) use ($now) {
                $query->whereDate('created_at', '<', $now->toDateString())
                    ->orWhere(function ($q) use ($now) {
                        $q->whereDate('created_at', $now->toDateString())
                            ->whereTime('end_time', '<', $now->format('H:i:s'));
                    });
            })
            ->orderByDesc('created_at')
            ->limit(40)
            ->get();

        return $rows->map(function ($row) {
            return $this->item([
                'name' => $row->employee->name ?? 'موظف',
                'project' => $row->project->name ?? $row->employee->project->name ?? '',
                'detail' => ($row->leave_type ?: 'إذن').' · متوقع '.$row->end_time,
                'badge' => 'متجاوز',
                'severity' => 'danger',
                'url' => route('leave_passes.report_page'),
            ]);
        });
    }

    private function approvedPayroll(array $projectIds): Collection
    {
        $rows = PayrollApproval::with('project:id,name')
            ->whereIn('project_id', $projectIds)
            ->where('status', 'approved')
            ->whereDate('month', '>=', now()->subMonths(2)->startOfMonth())
            ->orderByDesc('approved_at')
            ->limit(20)
            ->get();

        return $rows->map(function ($row) {
            $month = Carbon::parse($row->month)->translatedFormat('F Y');
            $approvedAt = $row->approved_at ? Carbon::parse($row->approved_at) : null;
            $fresh = $approvedAt && $approvedAt->gte(now()->subDays(14));
            return $this->item([
                'name' => $row->project->name ?? 'مشروع',
                'project' => $row->project->name ?? '',
                'meta' => $month,
                'detail' => $approvedAt ? 'اعتمد '.$approvedAt->format('Y-m-d') : 'معتمد',
                'badge' => $fresh ? 'جديد' : 'معتمد',
                'severity' => $fresh ? 'warning' : 'info',
                'url' => route('approved.payroll.select'),
            ]);
        });
    }

    private function repeatedAbsences(array $projectIds): Collection
    {
        $from = now()->startOfMonth()->toDateString();
        $to = now()->toDateString();
        $rows = Attendance::query()
            ->select('employee_id', \DB::raw('COUNT(*) as absent_days'))
            ->where('status', 'absent')
            ->whereBetween('date', [$from, $to])
            ->whereHas('employee', fn ($q) => $q->whereIn('project_id', $projectIds)->where('is_active', true))
            ->groupBy('employee_id')
            ->havingRaw('COUNT(*) >= 3')
            ->orderByDesc('absent_days')
            ->limit(40)
            ->get();

        $employees = Employee::with(['project:id,name', 'department:id,name'])
            ->whereIn('id', $rows->pluck('employee_id'))
            ->get(['id', 'name', 'project_id', 'department_id'])
            ->keyBy('id');

        return $rows->map(function ($row) use ($employees) {
            $employee = $employees->get($row->employee_id);
            if (!$employee) {
                return null;
            }
            $days = (int) $row->absent_days;
            return $this->item([
                'name' => $employee->name,
                'project' => $employee->project->name ?? '',
                'meta' => $employee->department->name ?? '',
                'detail' => 'غياب هذا الشهر بدون إجازة مسجّلة',
                'badge' => $days.' أيام',
                'severity' => $days >= 5 ? 'danger' : 'warning',
                'url' => $this->employeeUrl($employee->id),
            ]);
        })->filter()->values();
    }

    private function activeLeaves(array $projectIds): Collection
    {
        $today = Carbon::today();
        return LeaveRequest::with(['employee:id,name,department_id,project_id', 'employee.department:id,name', 'employee.project:id,name'])
            ->whereIn('type', ['annual', 'unpaid'])
            ->where('status', 'approved')
            ->where('start_date', '<=', $today)
            ->where('end_date', '>=', $today)
            ->whereHas('employee', fn ($q) => $q->whereIn('project_id', $projectIds)->where('is_active', true))
            ->orderBy('end_date')
            ->get()
            ->map(function ($leave) use ($today) {
                $end = Carbon::parse($leave->end_date);
                $start = Carbon::parse($leave->start_date);
                $leave->days_remaining = $today->diffInDays($end, true);
                $leave->total_days = $start->diffInDays($end, true) + 1;
                $leave->elapsed_days = max(0, $leave->total_days - $leave->days_remaining);
                $leave->start_date_formatted = $start->format('d/m/Y');
                $leave->end_date_formatted = $end->format('d/m/Y');
                $leave->progress_percentage = $leave->total_days > 0
                    ? round(($leave->elapsed_days / $leave->total_days) * 100)
                    : 0;
                return $leave;
            });
    }
}
