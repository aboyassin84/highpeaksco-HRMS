<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\EmployeeBonus;
use App\Models\EmployeeHistory;
use App\Models\EmployeePenalty;
use App\Models\Holiday;
use App\Models\LeaveRequest;
use App\Models\Project;
use App\Support\HrmsPermission;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class EmployeeCommitmentController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        HrmsPermission::ensureActionPermissions();
        HrmsPermission::grantCatalogToAdmins();
        \Illuminate\Support\Facades\Gate::define('تقرير التزام الموظف', function ($authUser) {
            return $authUser->hasPermission('تقرير التزام الموظف') || $authUser->role === 'admin';
        });
        abort_unless($user && ($user->can('تقرير التزام الموظف') || $user->role === 'admin'), 403);

        $projectIds = $user->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();
        $projects = Project::whereIn('id', $projectIds ?: [0])->orderBy('name')->get(['id', 'name']);

        $projectId = (int) $request->query('project_id', 0);
        if ($projectId && !in_array($projectId, $projectIds, true)) {
            $projectId = 0;
        }

        $employeeId = (int) $request->query('employee_id', 0);
        $from = $this->parseDate($request->query('from')) ?: now()->startOfMonth()->toDateString();
        $to = $this->parseDate($request->query('to')) ?: now()->toDateString();
        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        $projectEmployees = collect();
        if ($projectId) {
            $projectEmployees = Employee::where('project_id', $projectId)
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'job_number']);
        }

        $report = null;
        if ($employeeId) {
            $employee = Employee::with(['project', 'department', 'shift', 'documents', 'createdBy', 'updatedBy'])
                ->where('is_active', true)
                ->find($employeeId);
            if ($employee && in_array((int) $employee->project_id, $projectIds, true)) {
                if (!$projectId) {
                    $projectId = (int) $employee->project_id;
                    $projectEmployees = Employee::where('project_id', $projectId)
                        ->where('is_active', true)
                        ->orderBy('name')
                        ->get(['id', 'name', 'job_number']);
                }
                $report = $this->buildReport($employee, $from, $to, $user);
            }
        }

        return view('employees.commitment-report', compact(
            'projects',
            'projectId',
            'projectEmployees',
            'employeeId',
            'from',
            'to',
            'report'
        ));
    }

    public function employees(Request $request)
    {
        $user = Auth::user();
        abort_unless($user && ($user->can('تقرير التزام الموظف') || $user->role === 'admin'), 403);

        $projectIds = $user->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();
        $projectId = (int) $request->query('project_id', 0);
        abort_unless($projectId && in_array($projectId, $projectIds, true), 403);

        $rows = Employee::where('project_id', $projectId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'job_number']);

        return response()->json(
            $rows->map(fn ($row) => [
                'id' => $row->id,
                'name' => $row->name,
                'job_number' => (string) ($row->job_number ?: $row->id),
                'text' => $row->name.' — '.($row->job_number ?: $row->id),
            ])->values()
        );
    }

    private function parseDate($value): ?string
    {
        if (!$value) {
            return null;
        }
        try {
            return Carbon::parse($value)->toDateString();
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function buildReport(Employee $employee, string $from, string $to, $user): array
    {
        $fromDate = Carbon::parse($from)->startOfDay();
        $toDate = Carbon::parse($to)->startOfDay();
        $days = (int) $fromDate->diffInDays($toDate) + 1;

        $attendances = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$from, $to])
            ->orderBy('date')
            ->get();

        $statusCounts = [
            'present' => 0,
            'late' => 0,
            'early_leave' => 0,
            'absent' => 0,
            'leave' => 0,
            'sick_leave' => 0,
            'unpaid_leave' => 0,
            'on_mission' => 0,
        ];
        foreach ($attendances as $row) {
            $key = $row->status ?: 'absent';
            if (!array_key_exists($key, $statusCounts)) {
                $statusCounts[$key] = 0;
            }
            $statusCounts[$key]++;
        }

        $lateMinutes = (int) $attendances->sum('late_minutes');
        $overtimeMinutes = (int) $attendances->sum('overtime_minutes');
        $noFingerprint = $attendances->filter(function ($att) {
            return in_array($att->status, ['present', 'late', 'early_leave'], true)
                && (empty($att->check_in) || empty($att->check_out));
        })->count();

        $workDays = $statusCounts['present'] + $statusCounts['late'] + $statusCounts['early_leave'];
        $expected = $workDays + $statusCounts['absent'];
        $attendancePct = $expected > 0 ? round(($workDays / $expected) * 100, 1) : null;
        $score = $attendancePct;
        if ($score !== null) {
            $score = max(0, min(100, round(
                $score - ($statusCounts['late'] * 1.2) - ($statusCounts['early_leave'] * 0.8) - ($noFingerprint * 0.4),
                1
            )));
        }
        $commitmentPct = $score;
        $scoreExplain = $this->scoreExplain($attendancePct, $statusCounts, $noFingerprint);

        $grade = $this->grade($score, $statusCounts['absent']);

        $leaves = LeaveRequest::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->where(function ($q) use ($from, $to) {
                $q->whereBetween('start_date', [$from, $to])
                    ->orWhereBetween('end_date', [$from, $to])
                    ->orWhere(function ($inner) use ($from, $to) {
                        $inner->where('start_date', '<=', $from)->where('end_date', '>=', $to);
                    });
            })
            ->orderByDesc('start_date')
            ->get();

        $leaveDaysInRange = 0;
        foreach ($leaves as $leave) {
            $start = Carbon::parse($leave->start_date)->max($fromDate);
            $end = Carbon::parse($leave->end_date)->min($toDate);
            if ($end->gte($start)) {
                $leaveDaysInRange += (int) $start->startOfDay()->diffInDays($end->startOfDay()) + 1;
            }
        }

        $holidays = Holiday::whereBetween('date', [$from, $to])->orderBy('date')->get();

        $isAdmin = $user->role === 'admin';
        $canShowHidden = $isAdmin || $user->can('show_hidden_salary');
        $hideSalary = $employee->hide_salary == 1 && !$canShowHidden;
        $canSeeSalary = ($isAdmin || $user->can('عرض المرتبات')) && !$hideSalary;

        $salaryChanges = collect();
        if (Schema::hasTable('employee_histories')) {
            $salaryChanges = EmployeeHistory::with('changer')
                ->where('employee_id', $employee->id)
                ->where('change_type', 'salary_change')
                ->orderByDesc('change_date')
                ->orderByDesc('id')
                ->get();
        }

        $penalties = collect();
        $bonuses = collect();
        if (Schema::hasTable('employee_penalties') && Schema::hasColumn('employee_penalties', 'applied_date')) {
            $penalties = EmployeePenalty::with('penalty')
                ->where('employee_id', $employee->id)
                ->whereBetween('applied_date', [$from, $to])
                ->orderByDesc('applied_date')
                ->get();
        }
        if (Schema::hasTable('employee_bonuses') && Schema::hasColumn('employee_bonuses', 'applied_date')) {
            $bonuses = EmployeeBonus::where('employee_id', $employee->id)
                ->whereBetween('applied_date', [$from, $to])
                ->orderByDesc('applied_date')
                ->get();
        }

        $gaps = $this->missingProfile($employee);

        $hireDate = $employee->hire_date ? Carbon::parse($employee->hire_date) : null;
        $serviceText = '—';
        if ($hireDate) {
            $end = !$employee->is_active && $employee->work_end_date
                ? Carbon::parse($employee->work_end_date)
                : now();
            $diff = $hireDate->diff($end);
            $parts = [];
            if ($diff->y) $parts[] = $diff->y.' سنة';
            if ($diff->m) $parts[] = $diff->m.' شهر';
            if (!$parts) $parts[] = 'أقل من شهر';
            $serviceText = implode(' و ', $parts);
        }

        $censusIssue = $employee->census_card_issue_date ? Carbon::parse($employee->census_card_issue_date) : null;
        $censusExpiry = $censusIssue ? $censusIssue->copy()->addYear() : null;
        $contractEnd = $employee->has_contract && $employee->contract_end_date
            ? Carbon::parse($employee->contract_end_date)
            : null;

        $alerts = [];
        if ($statusCounts['absent'] >= 3) {
            $alerts[] = ['type' => 'bad', 'icon' => 'fa-user-slash', 'text' => 'غياب مرتفع · '.$statusCounts['absent'].' يوم'];
        }
        if ($statusCounts['late'] >= 5) {
            $alerts[] = ['type' => 'warn', 'icon' => 'fa-clock', 'text' => 'تأخير متكرر · '.$statusCounts['late'].' يوم'];
        }
        if ($noFingerprint >= 3) {
            $alerts[] = ['type' => 'info', 'icon' => 'fa-fingerprint', 'text' => 'بصمة ناقصة · '.$noFingerprint.' أيام'];
        }
        if ($contractEnd && $contractEnd->lte(now()->addDays(30))) {
            $alerts[] = ['type' => $contractEnd->isPast() ? 'bad' : 'warn', 'icon' => 'fa-file-signature', 'text' => $contractEnd->isPast()
                ? 'عقد منتهٍ · '.$contractEnd->format('d/m/Y')
                : 'عقد ينتهي خلال '.(int) $contractEnd->diffInDays(now()).' يوم'];
        }
        if ($censusExpiry && !$censusExpiry->isFuture()) {
            $alerts[] = ['type' => 'bad', 'icon' => 'fa-id-card', 'text' => 'بطاقة الحصر منتهية'];
        } elseif ($censusExpiry && $censusExpiry->diffInDays(now()) <= 60) {
            $alerts[] = ['type' => 'warn', 'icon' => 'fa-id-card', 'text' => 'بطاقة الحصر تنتهي قريباً'];
        }
        if ($gaps['total'] > 0) {
            $alerts[] = ['type' => 'file', 'icon' => 'fa-folder-open', 'text' => 'نواقص الملف · '.$gaps['total'].' بند'];
        }
        if (!$employee->is_active) {
            $alerts[] = ['type' => 'muted', 'icon' => 'fa-user-minus', 'text' => 'منتهي الخدمة'];
        }

        $photo = $employee->photo
            ? asset('public/storage/'.ltrim($employee->photo, '/'))
            : null;

        $statusLabels = [
            'present' => 'حضور',
            'late' => 'تأخير',
            'early_leave' => 'انصراف مبكر',
            'absent' => 'غياب',
            'leave' => 'إجازة بمرتب',
            'sick_leave' => 'إجازة مرضية',
            'unpaid_leave' => 'إجازة بدون مرتب',
            'on_mission' => 'مهمة',
        ];

        $breakdown = [];
        $maxStatus = max(1, max($statusCounts) ?: 1);
        foreach ($statusCounts as $key => $count) {
            $breakdown[] = [
                'key' => $key,
                'label' => $statusLabels[$key] ?? $key,
                'count' => $count,
                'pct' => round(($count / max(1, $attendances->count())) * 100, 1),
                'bar' => round(($count / $maxStatus) * 100),
            ];
        }

        $period = CarbonPeriod::create($from, $to);
        $recordedDates = $attendances->pluck('date')->map(fn ($d) => Carbon::parse($d)->toDateString())->flip();
        $unrecorded = 0;
        foreach ($period as $day) {
            if (in_array((int) $day->dayOfWeek, [5, 6], true)) {
                continue;
            }
            if (!$recordedDates->has($day->toDateString())) {
                $unrecorded++;
            }
        }

        return [
            'employee' => $employee,
            'photo' => $photo,
            'from' => $fromDate,
            'to' => $toDate,
            'days' => $days,
            'attendances' => $attendances,
            'statusCounts' => $statusCounts,
            'breakdown' => $breakdown,
            'workDays' => $workDays,
            'expected' => $expected,
            'attendancePct' => $attendancePct,
            'commitmentPct' => $commitmentPct,
            'score' => $score,
            'scoreExplain' => $scoreExplain,
            'grade' => $grade,
            'lateMinutes' => $lateMinutes,
            'overtimeMinutes' => $overtimeMinutes,
            'noFingerprint' => $noFingerprint,
            'unrecorded' => $unrecorded,
            'leaves' => $leaves,
            'leaveDaysInRange' => $leaveDaysInRange,
            'holidays' => $holidays,
            'canSeeSalary' => $canSeeSalary,
            'hideSalary' => $hideSalary,
            'salaryChanges' => $salaryChanges,
            'penalties' => $penalties,
            'bonuses' => $bonuses,
            'penaltyGroups' => $this->summarizeMoneyRows($penalties, 'penalty'),
            'bonusGroups' => $this->summarizeMoneyRows($bonuses, 'bonus'),
            'penaltyTotal' => (float) $penalties->sum('amount'),
            'bonusTotal' => (float) $bonuses->sum('amount'),
            'gaps' => $gaps,
            'alerts' => $alerts,
            'serviceText' => $serviceText,
            'hireDate' => $hireDate,
            'censusExpiry' => $censusExpiry,
            'contractEnd' => $contractEnd,
            'lastAttendance' => $attendances->last(),
        ];
    }

    public function print(Request $request)
    {
        $user = Auth::user();
        \Illuminate\Support\Facades\Gate::define('تقرير التزام الموظف', function ($authUser) {
            return $authUser->hasPermission('تقرير التزام الموظف') || $authUser->role === 'admin';
        });
        abort_unless($user && ($user->can('تقرير التزام الموظف') || $user->role === 'admin'), 403);

        $projectIds = $user->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();
        $employeeId = (int) $request->query('employee_id', 0);
        $from = $this->parseDate($request->query('from')) ?: now()->startOfMonth()->toDateString();
        $to = $this->parseDate($request->query('to')) ?: now()->toDateString();
        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        $employee = Employee::with(['project', 'department', 'shift', 'documents', 'createdBy', 'updatedBy'])
            ->where('is_active', true)
            ->find($employeeId);
        abort_unless($employee && in_array((int) $employee->project_id, $projectIds, true), 404);

        $report = $this->buildReport($employee, $from, $to, $user);

        return view('employees.commitment-print', compact('report', 'from', 'to'));
    }

    private function scoreExplain(?float $attendancePct, array $statusCounts, int $noFingerprint): string
    {
        if ($attendancePct === null) {
            return 'لم يُسجل حضور كافٍ في الفترة';
        }
        $parts = [];
        $absent = (int) ($statusCounts['absent'] ?? 0);
        if ($absent === 0) {
            $parts[] = 'الحضور مكتمل بدون غياب';
        } else {
            $parts[] = 'نسبة الحضور '.$attendancePct.'٪ مع '.$absent.' يوم غياب';
        }
        if (($statusCounts['late'] ?? 0) > 0) {
            $parts[] = $statusCounts['late'].' يوم تأخير';
        }
        if (($statusCounts['early_leave'] ?? 0) > 0) {
            $parts[] = $statusCounts['early_leave'].' انصراف مبكر';
        }
        if ($noFingerprint > 0) {
            $parts[] = $noFingerprint.' أيام بصمة ناقصة';
        }
        return implode('، ', $parts);
    }

    private function grade(?float $score, int $absent): array
    {
        if ($score === null) {
            return ['key' => 'muted', 'label' => 'لا توجد بيانات كافية', 'hint' => 'لم يُسجل حضور كافٍ في الفترة'];
        }
        if ($score >= 95 && $absent === 0) {
            return ['key' => 'excellent', 'label' => 'ملتزم جداً', 'hint' => 'أداء حضور ممتاز خلال الفترة'];
        }
        if ($score >= 85) {
            return ['key' => 'good', 'label' => 'ملتزم', 'hint' => 'مستوى التزام جيد'];
        }
        if ($score >= 70) {
            return ['key' => 'mid', 'label' => 'متوسط', 'hint' => 'يحتاج متابعة بسيطة'];
        }
        return ['key' => 'weak', 'label' => 'ضعيف', 'hint' => 'يحتاج متابعة إدارية'];
    }

    private function summarizeMoneyRows($rows, string $kind): array
    {
        $groups = [];
        foreach ($rows as $item) {
            $meta = $this->classifyMoneyRow($item, $kind);
            $key = $meta['key'];
            if (!isset($groups[$key])) {
                $groups[$key] = [
                    'key' => $key,
                    'label' => $meta['label'],
                    'kind' => $kind,
                    'unit' => $meta['unit'],
                    'qty' => 0.0,
                    'count' => 0,
                    'amount' => 0.0,
                    'from' => null,
                    'to' => null,
                ];
            }
            $groups[$key]['count']++;
            $groups[$key]['qty'] += $meta['qty'];
            $groups[$key]['amount'] += (float) $item->amount;
            $date = $item->applied_date ? Carbon::parse($item->applied_date) : null;
            if ($date) {
                if (!$groups[$key]['from'] || $date->lt($groups[$key]['from'])) {
                    $groups[$key]['from'] = $date;
                }
                if (!$groups[$key]['to'] || $date->gt($groups[$key]['to'])) {
                    $groups[$key]['to'] = $date;
                }
            }
        }

        $list = array_values($groups);
        usort($list, fn ($a, $b) => $b['amount'] <=> $a['amount']);

        return array_map(function ($row) {
            $row['qtyText'] = $this->qtyLabel($row['qty'], $row['unit']);
            return $row;
        }, $list);
    }

    private function classifyMoneyRow($item, string $kind): array
    {
        $notes = trim((string) ($item->notes ?? ''));
        $named = $kind === 'penalty'
            ? trim((string) optional($item->penalty)->name)
            : trim((string) ($item->bonus_type ?? ''));
        $hay = $notes.' '.$named;

        if ($kind === 'penalty') {
            if (mb_stripos($hay, 'غياب') !== false) {
                return ['key' => 'absent', 'label' => 'غياب بخصم', 'qty' => $this->parseQty($notes, 1), 'unit' => 'يوم'];
            }
            if (mb_stripos($hay, 'انصراف مبكر') !== false) {
                return ['key' => 'early', 'label' => 'انصراف مبكر', 'qty' => $this->parseQty($notes, 1), 'unit' => 'ساعة'];
            }
            if (mb_stripos($hay, 'تأخير') !== false) {
                return ['key' => 'late', 'label' => 'تأخيرات تراكمية', 'qty' => $this->parseQty($notes, 1), 'unit' => 'مرة'];
            }
        }

        $label = $named !== '' ? $named : ($notes !== '' ? trim((string) preg_split('/[:：]/u', $notes)[0]) : ($kind === 'bonus' ? 'مكافأة' : 'جزاء آخر'));
        $unit = $kind === 'bonus' ? 'مكافأة' : 'قيد';

        return [
            'key' => $kind.'-'.md5(mb_strtolower($label)),
            'label' => $label,
            'qty' => $this->parseQty($notes, 1),
            'unit' => $unit,
        ];
    }

    private function qtyLabel(float $qty, string $unit): string
    {
        $isWhole = abs($qty - round($qty)) < 0.05;
        $n = $isWhole ? (int) round($qty) : $qty;
        $text = $isWhole ? (string) $n : rtrim(rtrim(number_format($qty, 2, '.', ''), '0'), '.');
        $plural = [
            'يوم' => 'أيام',
            'ساعة' => 'ساعات',
            'مرة' => 'مرات',
            'قيد' => 'قيود',
            'مكافأة' => 'مكافآت',
        ];
        $word = ($n == 1) ? $unit : ($plural[$unit] ?? $unit);
        return $text.' '.$word;
    }

    private function parseQty(string $notes, float $default = 1): float
    {
        if (preg_match('/(\d+(?:\.\d+)?)/u', $notes, $m)) {
            return (float) $m[1];
        }
        return $default;
    }

    private function missingProfile(Employee $employee): array
    {
        $missingFields = [];
        if (empty($employee->phone)) $missingFields[] = 'رقم الهاتف';
        if (empty($employee->certificate)) $missingFields[] = 'الشهادة العلمية';
        if (empty($employee->id_number)) $missingFields[] = 'الرقم الوطني / جواز السفر';
        if (empty($employee->address)) $missingFields[] = 'العنوان';
        if (empty($employee->birth_date)) $missingFields[] = 'تاريخ الميلاد';
        if (empty($employee->nationality)) $missingFields[] = 'الجنسية';

        $requiredDocuments = ['C.V', 'جواز سفر', 'شهادة تخرج', 'بطاقة حصر', 'عقد عمل'];
        $isLibyan = in_array($employee->nationality, ['ليبيا', 'ليبي', 'Libya'], true);
        if ($isLibyan) {
            $requiredDocuments = array_values(array_diff($requiredDocuments, ['بطاقة حصر']));
        }
        $existing = $employee->documents->pluck('type')->filter()->all();
        if (in_array('بطاقة شخصية', $existing, true) || in_array('جواز سفر', $existing, true)) {
            $requiredDocuments = array_values(array_diff($requiredDocuments, ['جواز سفر', 'بطاقة شخصية']));
        }
        $missingDocuments = array_values(array_diff($requiredDocuments, $existing));

        return [
            'fields' => $missingFields,
            'documents' => $missingDocuments,
            'existing' => $existing,
            'total' => count($missingFields) + count($missingDocuments),
        ];
    }
}
