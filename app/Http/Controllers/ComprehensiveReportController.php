<?php

namespace App\Http\Controllers;

use App\Models\EmployeePenalty;
use App\Models\EmployeeBonus;
use App\Models\Project;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Str;

class ComprehensiveReportController extends Controller
{
    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $userProjectIds = $user->projects()->pluck('project_id')->toArray();
        $userProjectIds = is_array($userProjectIds) ? $userProjectIds : [];

        $projects = Project::whereIn('id', $userProjectIds)
            ->where('is_active', true)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        // ========== الفلاتر ==========
        $selectedProjectIds = (array) $request->input('project_ids', []);
        if (empty($selectedProjectIds)) {
            $selectedProjectIds = $userProjectIds;
        }
        $selectedProjectIds = array_values(array_intersect($selectedProjectIds, $userProjectIds));

        $selectedDepartmentIds = array_filter((array) $request->input('department_ids', []));
        $selectedEmployeeId = $request->input('employee_id');

        $selectedMonths = array_filter((array) $request->input('months', [Carbon::now()->format('Y-m')]));
        if (empty($selectedMonths)) {
            $selectedMonths = [Carbon::now()->format('Y-m')];
        }
        sort($selectedMonths);

        $reportType    = $request->input('report_type', 'both');
        $reportView    = $request->input('report_view', 'detailed'); // ⭐ جديد: detailed / summary
        $bonusTypeFilter = $request->input('bonus_type_filter', 'all');
        $selectedCurrency = $request->input('currency', 'all');

        // الأقسام
       // بديل لا يحتاج علاقة employees()
$departmentIds = Employee::whereIn('project_id', $selectedProjectIds)
    ->whereNotNull('department_id')
    ->when($selectedCurrency !== 'all', function ($q) use ($selectedCurrency) {
        $q->where('currency', $selectedCurrency);
    })
    ->distinct()
    ->pluck('department_id');

$departments = Department::whereIn('id', $departmentIds)
    ->select('id', 'name')
    ->orderBy('name')
    ->get();

        // الموظفين
        $employees = Employee::whereIn('project_id', $selectedProjectIds)
            ->when(!empty($selectedDepartmentIds), fn($q) => $q->whereIn('department_id', $selectedDepartmentIds))
            ->when($selectedCurrency !== 'all', fn($q) => $q->where('currency', $selectedCurrency))
            ->select('id', 'name', 'job_number', 'department_id', 'currency', 'project_id')
            ->orderBy('name')
            ->get();

        // نطاق التواريخ
        $dateRanges = [];
        $monthsLabels = [];
        foreach ($selectedMonths as $month) {
            if (preg_match('/^\d{4}-\d{2}$/', $month)) {
                $dateRanges[] = [
                    'start' => Carbon::parse($month . '-01')->startOfMonth(),
                    'end'   => Carbon::parse($month . '-01')->endOfMonth(),
                    'month' => $month,
                ];
                $monthsLabels[] = Carbon::parse($month . '-01')->locale('ar')->translatedFormat('F Y');
            }
        }

        $penalties = collect();
        $bonuses = collect();

        if (in_array($reportType, ['both', 'penalties'])) {
            $penalties = $this->fetchPenalties($selectedProjectIds, $selectedDepartmentIds, $selectedEmployeeId, $dateRanges, $selectedCurrency);
        }
        if (in_array($reportType, ['both', 'bonuses'])) {
            $bonuses = $this->fetchBonuses($selectedProjectIds, $selectedDepartmentIds, $selectedEmployeeId, $dateRanges, $selectedCurrency, $bonusTypeFilter);
        }

        $comprehensiveReport = $this->buildComprehensiveReport($penalties, $bonuses, $reportType);
        $statistics = $this->calculateStatistics($penalties, $bonuses, $comprehensiveReport);

        return view('reports.comprehensive_penalties_bonuses', compact(
            'projects', 'departments', 'employees',
            'selectedProjectIds', 'selectedDepartmentIds', 'selectedEmployeeId',
            'selectedMonths', 'monthsLabels',
            'reportType', 'reportView', 'bonusTypeFilter', 'selectedCurrency',
            'comprehensiveReport', 'statistics'
        ));
    }

    private function fetchPenalties($projectIds, $departmentIds, $employeeId, $dateRanges, $currency)
    {
        if (empty($projectIds) || empty($dateRanges)) return collect();

        $query = EmployeePenalty::query()
            ->with(['employee' => fn($q) => $q->select('id', 'name', 'job_number', 'department_id', 'currency', 'project_id')
                ->with(['department:id,name', 'project:id,name']), 'penalty', 'attendance']);

        $query->where(function ($q) use ($dateRanges) {
            foreach ($dateRanges as $range) {
                $q->orWhereBetween('applied_date', [$range['start'], $range['end']]);
            }
        });

        $query->whereHas('employee', function ($q) use ($projectIds, $departmentIds, $employeeId, $currency) {
            $q->whereIn('project_id', $projectIds);
            if (!empty($departmentIds)) $q->whereIn('department_id', $departmentIds);
            if ($employeeId) $q->where('id', $employeeId);
            if ($currency !== 'all') $q->where('currency', $currency);
        });

        return $query->orderBy('applied_date', 'desc')->get();
    }

    private function fetchBonuses($projectIds, $departmentIds, $employeeId, $dateRanges, $currency, $bonusTypeFilter)
    {
        if (empty($projectIds) || empty($dateRanges)) return collect();

        $query = EmployeeBonus::query()
            ->with(['employee' => fn($q) => $q->select('id', 'name', 'job_number', 'department_id', 'currency', 'project_id')
                ->with(['department:id,name', 'project:id,name'])]);

        $query->where(function ($q) use ($dateRanges) {
            foreach ($dateRanges as $range) {
                $q->orWhereBetween('applied_date', [$range['start'], $range['end']]);
            }
        });

        $query->whereHas('employee', function ($q) use ($projectIds, $departmentIds, $employeeId, $currency) {
            $q->whereIn('project_id', $projectIds);
            if (!empty($departmentIds)) $q->whereIn('department_id', $departmentIds);
            if ($employeeId) $q->where('id', $employeeId);
            if ($currency !== 'all') $q->where('currency', $currency);
        });

        // ⭐ فلترة ذكية للساعات الإضافية (بناءً على وجود "ساعة" في notes)
        if ($bonusTypeFilter === 'overtime_only') {
            $query->where(function ($q) {
                $q->where('bonus_type', 'overtime')
                  ->orWhere('notes', 'LIKE', '%ساعة%')
                  ->orWhere('notes', 'LIKE', '%ساعات%');
            });
        } elseif ($bonusTypeFilter === 'no_overtime') {
            $query->where(function ($q) {
                $q->where('bonus_type', '!=', 'overtime')
                  ->where(function ($sub) {
                      $sub->where(function ($s) {
                          $s->where('notes', 'NOT LIKE', '%ساعة%')->orWhereNull('notes');
                      })->where(function ($s) {
                          $s->where('notes', 'NOT LIKE', '%ساعات%')->orWhereNull('notes');
                      });
                  });
            });
        }

        return $query->orderBy('applied_date', 'desc')->get();
    }

    private function isOvertimeBonus($bonus): bool
    {
        if ($bonus->bonus_type === 'overtime') return true;
        return Str::contains($bonus->notes ?? '', ['ساعة', 'ساعات']);
    }

    private function buildComprehensiveReport($penalties, $bonuses, $reportType)
    {
        $report = [];

        foreach ($penalties as $penalty) {
            if (!$penalty->employee) continue;
            $empId = $penalty->employee_id;
            if (!isset($report[$empId])) $report[$empId] = $this->initEmployeeReport($penalty->employee);

            $report[$empId]['penalties']['records'][] = [
                'id' => $penalty->id,
                'date_formatted' => Carbon::parse($penalty->applied_date)->format('Y-m-d'),
                'type' => $this->getPenaltyTypeName($penalty),
                'amount' => (float) $penalty->amount,
                'notes' => $penalty->notes ?? '-',
            ];
            $report[$empId]['penalties']['total'] += (float) $penalty->amount;
            $report[$empId]['penalties']['count']++;
        }

        foreach ($bonuses as $bonus) {
            if (!$bonus->employee) continue;
            $empId = $bonus->employee_id;
            if (!isset($report[$empId])) $report[$empId] = $this->initEmployeeReport($bonus->employee);

            $isOvertime = $this->isOvertimeBonus($bonus);
            $report[$empId]['bonuses']['records'][] = [
                'id' => $bonus->id,
                'date_formatted' => Carbon::parse($bonus->applied_date)->format('Y-m-d'),
                'type' => $this->getBonusTypeName($bonus, $isOvertime),
                'amount' => (float) $bonus->amount,
                'notes' => $bonus->notes ?? '-',
                'is_overtime' => $isOvertime,
            ];
            $report[$empId]['bonuses']['total'] += (float) $bonus->amount;
            $report[$empId]['bonuses']['count']++;

            if ($isOvertime) {
                $report[$empId]['bonuses']['overtime_total'] += (float) $bonus->amount;
                $report[$empId]['bonuses']['overtime_count']++;
            } else {
                $report[$empId]['bonuses']['non_overtime_total'] += (float) $bonus->amount;
                $report[$empId]['bonuses']['non_overtime_count']++;
            }
        }

        foreach ($report as &$data) {
            $data['net'] = $data['penalties']['total'] - $data['bonuses']['total'];
            $data['net_type'] = $data['net'] >= 0 ? 'penalty' : 'bonus';
        }

        uasort($report, fn($a, $b) => strcmp($a['employee']['name'] ?? '', $b['employee']['name'] ?? ''));
        return $report;
    }

    private function initEmployeeReport($employee)
    {
        return [
            'employee' => [
                'id' => $employee->id,
                'name' => $employee->name,
                'job_number' => $employee->job_number,
                'department' => $employee->department->name ?? '-',
                'department_id' => $employee->department_id,
                'project' => $employee->project->name ?? '-',
                'project_id' => $employee->project_id,
                'currency' => $employee->currency ?? 'LYD',
            ],
            'penalties' => ['records' => [], 'total' => 0, 'count' => 0],
            'bonuses' => [
                'records' => [], 'total' => 0, 'count' => 0,
                'overtime_total' => 0, 'overtime_count' => 0,
                'non_overtime_total' => 0, 'non_overtime_count' => 0,
            ],
            'net' => 0, 'net_type' => 'penalty',
        ];
    }

    private function getPenaltyTypeName($penalty)
    {
        if ($penalty->penalty) return $penalty->penalty->name;
        $notes = $penalty->notes ?? '';
        if (Str::contains($notes, 'غياب بخصم')) return 'غياب';
        if (Str::contains($notes, 'انصراف مبكر')) return 'انصراف مبكر';
        if (Str::contains($notes, 'إجازة مرضية')) return 'إجازة مرضية';
        if (Str::contains($notes, 'إجازة بدون مرتب')) return 'إجازة بدون مرتب';
        if (Str::contains($notes, 'تأخير')) return 'تأخير';
        return $notes !== '' ? $notes : 'خصم عام';
    }

    private function getBonusTypeName($bonus, $isOvertime = null)
    {
        if ($isOvertime === null) $isOvertime = $this->isOvertimeBonus($bonus);
        if ($isOvertime) return 'مكافأة ساعات إضافية';
        return match ($bonus->bonus_type) {
            'overtime' => 'عمل إضافي',
            'holiday' => 'عمل في إجازة',
            'manual' => 'مكافأة خاصة',
            default => 'مكافأة عامة',
        };
    }

    private function calculateStatistics($penalties, $bonuses, $comprehensiveReport)
    {
        $stats = [
            'penalties' => ['LYD' => 0, 'USD' => 0, 'count' => $penalties->count(), 'employees_count' => 0],
            'bonuses' => [
                'LYD' => 0, 'USD' => 0, 'count' => $bonuses->count(), 'employees_count' => 0,
                'overtime' => ['LYD' => 0, 'USD' => 0, 'count' => 0],
                'non_overtime' => ['LYD' => 0, 'USD' => 0, 'count' => 0],
            ],
            'net' => ['LYD' => 0, 'USD' => 0],
            'total_employees' => count($comprehensiveReport),
        ];

        $penaltyEmpIds = [];
        $bonusEmpIds = [];

        foreach ($penalties as $p) {
            if (!$p->employee) continue;
            $cur = $p->employee->currency ?? 'LYD';
            $stats['penalties'][$cur] += (float) $p->amount;
            $penaltyEmpIds[$p->employee_id] = true;
        }

        foreach ($bonuses as $b) {
            if (!$b->employee) continue;
            $cur = $b->employee->currency ?? 'LYD';
            $stats['bonuses'][$cur] += (float) $b->amount;
            $bonusEmpIds[$b->employee_id] = true;

            if ($this->isOvertimeBonus($b)) {
                $stats['bonuses']['overtime'][$cur] += (float) $b->amount;
                $stats['bonuses']['overtime']['count']++;
            } else {
                $stats['bonuses']['non_overtime'][$cur] += (float) $b->amount;
                $stats['bonuses']['non_overtime']['count']++;
            }
        }

        $stats['penalties']['employees_count'] = count($penaltyEmpIds);
        $stats['bonuses']['employees_count'] = count($bonusEmpIds);
        $stats['net']['LYD'] = $stats['penalties']['LYD'] - $stats['bonuses']['LYD'];
        $stats['net']['USD'] = $stats['penalties']['USD'] - $stats['bonuses']['USD'];

        return $stats;
    }
    
    /**
 * جلب الأقسام التي بها موظفون (AJAX)
 */
public function getDepartmentsByProjects(Request $request)
{
    $user = Auth::user();
    $userProjectIds = $user->projects()->pluck('project_id')->toArray();
    $userProjectIds = is_array($userProjectIds) ? $userProjectIds : [];

    $projectIds = (array) $request->input('project_ids', []);
    $projectIds = array_values(array_intersect($projectIds, $userProjectIds));
    
    if (empty($projectIds)) {
        return response()->json(['departments' => []]);
    }

    $currency = $request->input('currency', 'all');

    // جلب الأقسام التي بها موظفون فعليون
    $departmentIds = Employee::whereIn('project_id', $projectIds)
        ->whereNotNull('department_id')
        ->when($currency !== 'all', function ($q) use ($currency) {
            $q->where('currency', $currency);
        })
        ->distinct()
        ->pluck('department_id');

    $departments = Department::whereIn('id', $departmentIds)
        ->select('id', 'name')
        ->orderBy('name')
        ->get();

    return response()->json([
        'departments' => $departments->map(function ($d) {
            return ['id' => $d->id, 'name' => $d->name];
        }),
    ]);
}

/**
 * جلب الموظفين حسب الفلاتر (AJAX)
 */
public function getEmployeesByFilters(Request $request)
{
    $user = Auth::user();
    $userProjectIds = $user->projects()->pluck('project_id')->toArray();
    $userProjectIds = is_array($userProjectIds) ? $userProjectIds : [];

    $projectIds = (array) $request->input('project_ids', []);
    $projectIds = array_values(array_intersect($projectIds, $userProjectIds));

    $departmentIds = array_filter((array) $request->input('department_ids', []));
    $currency = $request->input('currency', 'all');

    if (empty($projectIds)) {
        return response()->json(['employees' => []]);
    }

    $employees = Employee::whereIn('project_id', $projectIds)
        ->when(!empty($departmentIds), function ($q) use ($departmentIds) {
            $q->whereIn('department_id', $departmentIds);
        })
        ->when($currency !== 'all', function ($q) use ($currency) {
            $q->where('currency', $currency);
        })
        ->select('id', 'name', 'job_number')
        ->orderBy('name')
        ->get();

    return response()->json([
        'employees' => $employees->map(function ($e) {
            return [
                'id' => $e->id,
                'name' => $e->name,
                'job_number' => $e->job_number ?? 'EMP-' . $e->id,
            ];
        }),
    ]);
}

    // ═══════════════════════════════════════════════════════════════
    // 🆕 تقرير الخصومات (مُجمَّع / تفصيلي) - بنطاق تاريخ
    // ═══════════════════════════════════════════════════════════════

    /**
     * عرض تقرير الخصومات بنطاق تاريخ (from - to)
     * 
     * View Mode:
     * - summary: يعرض مجموع كل نوع لكل موظف (2 غياب، 3 خصم تراكمي، ...)
     * - detailed: يعرض كل سجل خصم منفصل بتاريخه ومبلغه
     */
    public function detailedPenaltiesByRange(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $userProjectIds = $user->projects()->pluck('project_id')->toArray();
        $userProjectIds = is_array($userProjectIds) ? $userProjectIds : [];

        // ========== المشاريع ==========
        $projects = Project::whereIn('id', $userProjectIds)
            ->where('is_active', true)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        // ========== الفلاتر ==========
        $selectedProjectId = $request->input('project_id');
        if (!$selectedProjectId || !in_array($selectedProjectId, $userProjectIds)) {
            $selectedProjectId = $projects->first()->id ?? null;
        }

        $selectedDepartmentId = $request->input('department_id', 'all');
        $selectedEmployeeId = $request->input('employee_id');
        $viewMode = $request->input('view_mode', 'summary'); // summary / detailed
        $selectedCurrency = $request->input('currency', 'all');

        // ========== نطاق التواريخ (افتراضي: بداية الشهر إلى اليوم) ==========
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        if (!$fromDate) {
            $fromDate = Carbon::now()->startOfMonth()->format('Y-m-d');
        }
        if (!$toDate) {
            $toDate = Carbon::now()->format('Y-m-d');
        }

        // التحقق من صحة التواريخ
        try {
            $fromDateObj = Carbon::parse($fromDate)->startOfDay();
            $toDateObj = Carbon::parse($toDate)->endOfDay();
        } catch (\Exception $e) {
            $fromDateObj = Carbon::now()->startOfMonth()->startOfDay();
            $toDateObj = Carbon::now()->endOfDay();
            $fromDate = $fromDateObj->format('Y-m-d');
            $toDate = $toDateObj->format('Y-m-d');
        }

        // إذا كان from > to → تبديل
        if ($fromDateObj->gt($toDateObj)) {
            [$fromDateObj, $toDateObj] = [$toDateObj->copy()->startOfDay(), $fromDateObj->copy()->endOfDay()];
            $fromDate = $fromDateObj->format('Y-m-d');
            $toDate = $toDateObj->format('Y-m-d');
        }

        // ========== الأقسام ==========
        $departmentIds = Employee::where('project_id', $selectedProjectId)
            ->whereNotNull('department_id')
            ->when($selectedCurrency !== 'all', function ($q) use ($selectedCurrency) {
                $q->where('currency', $selectedCurrency);
            })
            ->distinct()
            ->pluck('department_id');

        $departments = Department::whereIn('id', $departmentIds)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        // ========== الموظفون ==========
        $employees = Employee::where('project_id', $selectedProjectId)
            ->when($selectedDepartmentId !== 'all', function ($q) use ($selectedDepartmentId) {
                $q->where('department_id', $selectedDepartmentId);
            })
            ->when($selectedCurrency !== 'all', function ($q) use ($selectedCurrency) {
                $q->where('currency', $selectedCurrency);
            })
            ->select('id', 'name', 'job_number', 'currency', 'department_id')
            ->orderBy('name')
            ->get();

        // ========== جلب الخصومات ==========
        $penalties = collect();
        $reportData = [];
        $statistics = [
            'total_amount' => 0,
            'total_count' => 0,
            'employees_count' => 0,
            'by_currency' => ['LYD' => 0, 'USD' => 0],
            'by_type' => [],
        ];

        if ($selectedProjectId) {
            $penaltiesQuery = EmployeePenalty::query()
                ->with([
                    'employee' => function ($q) {
                        $q->select('id', 'name', 'job_number', 'department_id', 'currency', 'project_id')
                          ->with(['department:id,name']);
                    },
                    'penalty',
                    'attendance',
                ])
                ->whereBetween('applied_date', [$fromDateObj, $toDateObj])
                ->whereHas('employee', function ($q) use ($selectedProjectId, $selectedDepartmentId, $selectedEmployeeId, $selectedCurrency) {
                    $q->where('project_id', $selectedProjectId);
                    if ($selectedDepartmentId !== 'all') {
                        $q->where('department_id', $selectedDepartmentId);
                    }
                    if ($selectedEmployeeId) {
                        $q->where('id', $selectedEmployeeId);
                    }
                    if ($selectedCurrency !== 'all') {
                        $q->where('currency', $selectedCurrency);
                    }
                });

            $penalties = $penaltiesQuery->orderBy('applied_date', 'asc')->get();

            // ========== بناء التقرير ==========
            $reportData = $this->buildPenaltiesReport($penalties, $viewMode);
            $statistics = $this->calculatePenaltiesStats($penalties, $reportData);
        }

        return view('reports.detailed_penalties_by_range', compact(
            'projects',
            'departments',
            'employees',
            'selectedProjectId',
            'selectedDepartmentId',
            'selectedEmployeeId',
            'selectedCurrency',
            'fromDate',
            'toDate',
            'viewMode',
            'reportData',
            'statistics'
        ));
    }

    /**
     * بناء بيانات تقرير الخصومات (مُجمَّع أو تفصيلي)
     */
    private function buildPenaltiesReport($penalties, $viewMode): array
    {
        $report = [];

        foreach ($penalties as $penalty) {
            if (!$penalty->employee) continue;

            $empId = $penalty->employee_id;

            if (!isset($report[$empId])) {
                $report[$empId] = [
                    'employee' => [
                        'id' => $penalty->employee->id,
                        'name' => $penalty->employee->name,
                        'job_number' => $penalty->employee->job_number,
                        'department' => $penalty->employee->department->name ?? '-',
                        'currency' => $penalty->employee->currency ?? 'LYD',
                    ],
                    'types' => [],
                    'records' => [],
                    'total_amount' => 0,
                    'total_count' => 0,
                ];
            }

            $penaltyType = $this->classifyPenaltyType($penalty);
            $amount = (float) $penalty->amount;

            $report[$empId]['total_amount'] += $amount;
            $report[$empId]['total_count']++;

            // ⭐ تجميع حسب النوع
            if (!isset($report[$empId]['types'][$penaltyType['key']])) {
                $report[$empId]['types'][$penaltyType['key']] = [
                    'name' => $penaltyType['name'],
                    'count' => 0,
                    'total' => 0,
                    'icon' => $penaltyType['icon'],
                    'color' => $penaltyType['color'],
                ];
            }
            $report[$empId]['types'][$penaltyType['key']]['count']++;
            $report[$empId]['types'][$penaltyType['key']]['total'] += $amount;

            // ⭐ تفاصيل السجلات
            $report[$empId]['records'][] = [
                'id' => $penalty->id,
                'date' => Carbon::parse($penalty->applied_date)->format('Y-m-d'),
                'date_formatted' => Carbon::parse($penalty->applied_date)->format('d/m/Y'),
                'type' => $penaltyType['name'],
                'type_key' => $penaltyType['key'],
                'type_icon' => $penaltyType['icon'],
                'type_color' => $penaltyType['color'],
                'amount' => $amount,
                'notes' => $penalty->notes ?? '-',
            ];
        }

        // ترتيب الموظفين حسب الاسم
        uasort($report, fn($a, $b) => strcmp($a['employee']['name'], $b['employee']['name']));

        // ترتيب السجلات داخل كل موظف حسب التاريخ
        foreach ($report as &$emp) {
            usort($emp['records'], fn($a, $b) => strcmp($a['date'], $b['date']));
        }
        unset($emp);

        return $report;
    }

    /**
     * تصنيف نوع الخصم
     */
    private function classifyPenaltyType($penalty): array
    {
        $notes = $penalty->notes ?? '';
        $ruleType = $penalty->penalty->rule_type ?? null;
        $penaltyName = $penalty->penalty->name ?? '';

        // 1. غياب
        if (Str::contains($notes, 'غياب بخصم') || Str::contains($penaltyName, 'غياب بخصم')) {
            return ['key' => 'absence', 'name' => 'غياب', 'icon' => 'fa-user-times', 'color' => 'danger'];
        }

        // 2. انصراف مبكر
        if (Str::contains($notes, 'انصراف مبكر')) {
            return ['key' => 'early_leave', 'name' => 'انصراف مبكر', 'icon' => 'fa-running', 'color' => 'warning'];
        }

        // 3. خصم تراكمي
        if ($ruleType === 'cumulative_late' || Str::contains($notes, ['تراكمي', 'تأخيرات تراكمية'])) {
            return ['key' => 'cumulative_late', 'name' => 'خصم تراكمي', 'icon' => 'fa-clock', 'color' => 'orange'];
        }

        // 4. خصم مباشر / تأخير فردي
        if ($ruleType === 'single_late' || Str::contains($notes, 'تأخير')) {
            return ['key' => 'single_late', 'name' => 'خصم مباشر', 'icon' => 'fa-hourglass-half', 'color' => 'primary'];
        }

        // 5. إجازة مرضية
        if (Str::contains($notes, 'مرضية')) {
            return ['key' => 'sick_leave', 'name' => 'إجازة مرضية', 'icon' => 'fa-bed', 'color' => 'info'];
        }

        // 6. إجازة بدون مرتب
        if (Str::contains($notes, 'بدون مرتب')) {
            return ['key' => 'unpaid_leave', 'name' => 'إجازة بدون مرتب', 'icon' => 'fa-money-bill-wave', 'color' => 'secondary'];
        }

        // 7. أخرى
        return ['key' => 'other', 'name' => 'خصم آخر', 'icon' => 'fa-exclamation-triangle', 'color' => 'dark'];
    }

    /**
     * حساب الإحصائيات
     */
    private function calculatePenaltiesStats($penalties, $reportData): array
    {
        $stats = [
            'total_amount' => 0,
            'total_count' => 0,
            'employees_count' => count($reportData),
            'by_currency' => ['LYD' => 0, 'USD' => 0],
            'by_type' => [],
        ];

        foreach ($penalties as $p) {
            if (!$p->employee) continue;
            $currency = $p->employee->currency ?? 'LYD';
            $stats['total_amount'] += (float) $p->amount;
            $stats['total_count']++;
            $stats['by_currency'][$currency] += (float) $p->amount;

            $type = $this->classifyPenaltyType($p);
            if (!isset($stats['by_type'][$type['key']])) {
                $stats['by_type'][$type['key']] = [
                    'name' => $type['name'],
                    'count' => 0,
                    'total' => 0,
                    'icon' => $type['icon'],
                    'color' => $type['color'],
                ];
            }
            $stats['by_type'][$type['key']]['count']++;
            $stats['by_type'][$type['key']]['total'] += (float) $p->amount;
        }

        // ترتيب الأنواع حسب المبلغ
        uasort($stats['by_type'], fn($a, $b) => $b['total'] <=> $a['total']);

        return $stats;
    }
}