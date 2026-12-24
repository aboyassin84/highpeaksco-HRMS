<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\PayrollApproval;
use App\Models\PayrollEmployeeSnapshot;
use App\Models\MonthlyPayrollExclusion;
use App\Models\ProjectExchangeRate;
use App\Models\Employee;
use App\Models\User;
use App\Models\PayrollPayment;
use App\Models\ExternalPayrollLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use App\Support\MealAllowanceAmounts;

class PayrollApprovalController extends Controller
{
    protected $payrollService;

    public function __construct(\App\Services\PayrollCalculationService $payrollService)
    {
        $this->payrollService = $payrollService;
    }

    /**
     * دالة جلب سعر الصرف - متطابقة مع PayrollController
     */
    private function getExchangeRate($projectId, $month)
    {
        if (!$projectId || $projectId === 'all' || $projectId === 'none') {
            return null;
        }

        $rate = ProjectExchangeRate::where('project_id', $projectId)
            ->where('month', $month)
            ->first();

        return $rate ? $rate->exchange_rate : null;
    }

    /**
     * معاينة الاعتماد
     */
    public function preview(Request $request, $projectId, $month)
    {
        Log::info('👁️ معاينة الاعتماد:', [
            'project_id' => $projectId,
            'month' => $month
        ]);

        $monthDate = Carbon::parse($month)->firstOfMonth()->format('Y-m-d');
        $existingApprovals = PayrollApproval::where('month', $monthDate)
            ->where('project_id', $projectId)
            ->where('status', 'approved')
            ->get();
        $existingApproval = $existingApprovals->first(function ($approval) {
            return ($approval->scope ?? 'full') !== 'partial';
        });

        if ($existingApproval) {
            return redirect()->route('payroll.approval.show', $existingApproval)
                ->with('info', 'تم اعتماد هذا المشروع بالفعل');
        }

        if ($existingApprovals->isNotEmpty()) {
            return back()->withErrors('يوجد اعتماد جزئي لهذا المشروع في هذا الشهر، ولا يمكن اعتماد المشروع بالكامل.');
        }

        $project = Project::findOrFail($projectId);
        $payrollData = $this->getPayrollDataForProject($projectId, $month);

        if (empty($payrollData)) {
            return back()->withErrors('لا توجد بيانات مرتبات لهذا المشروع في الشهر المحدد');
        }

        $exchangeRate = $this->getExchangeRate($projectId, $month);
        $hasExchangeRate = !is_null($exchangeRate) && $exchangeRate > 0;

        $exchangeRateInfo = $this->analyzeExchangeRate($projectId, $month, $exchangeRate);
        $totals = $this->calculateTotals($payrollData, $exchangeRate);
        $warnings = $this->checkDataWarnings($payrollData);
        $currencyDetails = $this->getCurrencyDetails($payrollData, $exchangeRate);

        return view('payroll-print.payroll-approval.approval-preview', compact(
            'project',
            'month',
            'monthDate',
            'payrollData',
            'totals',
            'warnings',
            'exchangeRate',
            'hasExchangeRate',
            'exchangeRateInfo',
            'currencyDetails'
        ));
    }

    /**
     * تحليل معلومات سعر الصرف
     */
    private function analyzeExchangeRate($projectId, $month, $exchangeRate)
    {
        $info = [
            'rate' => $exchangeRate,
            'has_rate' => !is_null($exchangeRate),
            'source' => null,
            'note' => null
        ];

        if (!is_null($exchangeRate)) {
            $monthDate = Carbon::parse($month)->firstOfMonth()->format('Y-m-d');
            $projectRate = ProjectExchangeRate::where('project_id', $projectId)
                ->where('month', $monthDate)
                ->first();

            if ($projectRate) {
                $info['source'] = 'جدول أسعار صرف المشاريع';
                $info['note'] = $projectRate->notes ?? null;
            }
        } else {
            $info['source'] = 'لا يوجد سعر صرف محدد';
            $info['note'] = 'سيتم حفظ الدولار الأمريكي كما هو بدون تحويل';
        }

        return $info;
    }

    /**
     * حساب تفاصيل العملات
     */
    private function getCurrencyDetails($payrollData, $exchangeRate)
    {
        $details = [
            'LYD' => [
                'count' => 0,
                'base_salary' => 0,
                'net_salary' => 0,
                'meal_allowance' => 0,
                'net_salary_lyd' => 0,
            ],
            'USD' => [
                'count' => 0,
                'base_salary' => 0,
                'net_salary' => 0,
                'meal_allowance' => 0,
                'net_salary_lyd' => 0,
            ],
            'exchange_rate_used' => $exchangeRate,
            'has_exchange_rate' => !is_null($exchangeRate)
        ];

        foreach ($payrollData as $data) {
            if ($data['excluded_from_payroll'] ?? false) continue;

            $currency = $data['currency'] ?? 'LYD';

            $meal = MealAllowanceAmounts::fromRow($data);

            $details[$currency]['count']++;
            $details[$currency]['base_salary'] += $data['base_salary'];
            $details[$currency]['net_salary'] += $data['net_salary'];
            if ($meal['separate']) {
                $details['LYD']['meal_allowance'] += $meal['lyd'];
            } else {
                $details[$currency]['meal_allowance'] += $currency === 'USD' ? $meal['usd'] : $meal['lyd'];
            }

            if ($currency === 'USD' && !is_null($exchangeRate)) {
                $details[$currency]['net_salary_lyd'] += $data['net_salary'] * $exchangeRate;
                if ($meal['separate']) {
                    $details['LYD']['net_salary_lyd'] += $meal['lyd'];
                }
            } elseif ($currency === 'LYD') {
                $details[$currency]['net_salary_lyd'] += $data['net_salary'];
            }
        }

        return $details;
    }

    /**
     * جلب بيانات المشروع
     */
    private function getPayrollDataForProject($projectId, $month)
    {
        $user = Auth::user();

        $userProjectIds = $user->projects()->pluck('project_id')->toArray();
        if (!in_array($projectId, $userProjectIds)) {
            return [];
        }

        $allPayrollData = $this->payrollService->calculatePayroll(
            $month,
            null,
            null,
            null,
            $userProjectIds
        );

        $project = Project::find($projectId);
        if (!$project) {
            return [];
        }

        $filteredData = array_filter($allPayrollData, function ($data) use ($project) {
            return ($data['project_name'] ?? '') === $project->name;
        });

        $payrollData = array_values($filteredData);

        $excludedEmployeeIds = MonthlyPayrollExclusion::where('payroll_month', $month)
            ->pluck('employee_id')
            ->toArray();

        foreach ($payrollData as &$data) {
            $data['excluded_from_payroll'] = in_array($data['employee_id'], $excludedEmployeeIds);
        }

        return $payrollData;
    }

    /**
     * حساب الإجماليات
     */
    private function calculateTotals($payrollData, $exchangeRate = null)
    {
        $eligibleData = array_filter($payrollData, function ($data) {
            return !($data['excluded_from_payroll'] ?? false);
        });

        $baseSalary = 0;
        $totalAllowances = 0;
        $totalPenalties = 0;
        $totalAdvances = 0;
        $totalBonuses = 0;
        $totalMealAllowance = 0;
        $netSalary = 0;

        foreach ($eligibleData as $data) {
            $currency = $data['currency'] ?? 'LYD';

            $meal = MealAllowanceAmounts::fromRow($data);
            $hasRate = $currency === 'USD' && !is_null($exchangeRate) && $exchangeRate > 0;

            if ($currency === 'USD' && !$hasRate) {
                $totalMealAllowance += $meal['separate'] ? $meal['lyd'] : 0;
                $netSalary += $meal['separate'] ? $meal['lyd'] : 0;
                continue;
            }

            $rate = $hasRate ? $exchangeRate : 1;

            $baseSalary += $data['base_salary'] * $rate;
            $totalAllowances += $data['total_allowances'] * $rate;
            $totalPenalties += $data['total_penalties'] * $rate;
            $totalAdvances += $data['total_advances'] * $rate;
            $totalBonuses += $data['total_bonuses'] * $rate;
            $totalMealAllowance += $meal['separate'] ? $meal['lyd'] : (($meal['usd'] > 0 ? $meal['usd'] : $meal['lyd']) * ($currency === 'USD' ? $rate : 1));
            $netSalary += ($data['net_salary'] * $rate) + ($meal['separate'] ? $meal['lyd'] : 0);
        }

        return [
            'base_salary' => $baseSalary,
            'total_allowances' => $totalAllowances,
            'total_penalties' => $totalPenalties,
            'total_advances' => $totalAdvances,
            'total_bonuses' => $totalBonuses,
            'total_meal_allowance' => $totalMealAllowance,
            'net_salary' => $netSalary,
        ];
    }

    /**
     * التحقق من البيانات الناقصة
     */
    private function checkDataWarnings($payrollData)
    {
        $warnings = [];

        $noAttendance = collect($payrollData)->filter(function ($emp) {
            return ($emp['actual_working_days'] ?? 0) == 0 && $emp['is_active'];
        })->count();

        if ($noAttendance > 0) {
            $warnings[] = "يوجد {$noAttendance} موظف نشط بدون أيام حضور";
        }

        $zeroSalary = collect($payrollData)->filter(function ($emp) {
            return ($emp['net_salary'] ?? 0) == 0 && !($emp['excluded_from_payroll'] ?? false);
        })->count();

        if ($zeroSalary > 0) {
            $warnings[] = "يوجد {$zeroSalary} موظف براتب صافي صفر";
        }

        $excludedCount = collect($payrollData)->filter(function ($emp) {
            return $emp['excluded_from_payroll'] ?? false;
        })->count();

        if ($excludedCount > 0) {
            $warnings[] = "⚠️ يوجد {$excludedCount} موظف ممنوع من صرف الراتب";
        }

        return $warnings;
    }

    /**
     * حفظ الاعتماد
     */
    public function store(Request $request)
    {
        Log::info('🚀 بدء عملية حفظ الاعتماد');

        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'month' => 'required|date_format:Y-m',
            'notes' => 'nullable|string|max:1000',
        ]);

        $user = Auth::user();
        $projectId = $request->project_id;
        $month = $request->month;

        $exchangeRate = $this->getExchangeRate($projectId, $month);
        $hasExchangeRate = !is_null($exchangeRate) && $exchangeRate > 0;

        $userProjectIds = $user->projects()->pluck('project_id')->toArray();
        if (!in_array($projectId, $userProjectIds)) {
            Log::error('🚫 المستخدم غير مصرح له');
            return back()->withErrors('ليس لديك صلاحية على هذا المشروع');
        }

        $monthDate = Carbon::parse($month)->firstOfMonth()->format('Y-m-d');
        $existingApprovals = PayrollApproval::where('month', $monthDate)
            ->where('project_id', $projectId)
            ->where('status', 'approved')
            ->get();
        if ($existingApprovals->isNotEmpty()) {
            Log::error('🚫 تم الاعتماد مسبقاً');
            $hasPartial = $existingApprovals->contains(fn ($approval) => $approval->scope === 'partial');
            return back()->withErrors($hasPartial
                ? 'يوجد اعتماد جزئي لهذا المشروع في هذا الشهر، ولا يمكن اعتماد المشروع بالكامل.'
                : 'تم اعتماد هذا المشروع بالفعل لهذا الشهر!');
        }

        $payrollData = $this->getPayrollDataForProject($projectId, $month);

        if (empty($payrollData)) {
            Log::error('🚫 لا توجد بيانات مرتبات');
            return back()->withErrors('لا توجد بيانات مرتبات لهذا المشروع في الشهر المحدد');
        }

        return $this->commitApproval(
            $user,
            (int) $projectId,
            $monthDate,
            $payrollData,
            $request->notes,
            'full',
            1,
            $exchangeRate,
            $hasExchangeRate
        );
    }

    private function commitApproval($user, int $projectId, string $monthDate, array $payrollData, $notes, string $scope, int $batchNo, $exchangeRate, bool $hasExchangeRate)
    {
        DB::beginTransaction();

        try {
            $currencyBreakdown = [
                'LYD' => 0,
                'USD' => 0,
                'LYD_count' => 0,
                'USD_count' => 0
            ];

            $currencyBreakdownLYD = [
                'LYD' => 0,
                'USD' => 0
            ];

            $totals = [
                'base_salary' => 0,
                'total_allowances' => 0,
                'total_penalties' => 0,
                'total_advances' => 0,
                'total_bonuses' => 0,
                'total_meal_allowance' => 0,
                'net_salary' => 0
            ];

            $activeCount = 0;
            $inactiveCount = 0;
            $excludedCount = 0;
            $separateMealLyd = 0;

            foreach ($payrollData as $data) {
                $isExcluded = $data['excluded_from_payroll'] ?? false;
                $currency = $data['currency'] ?? 'LYD';

                if ($isExcluded) {
                    $excludedCount++;
                    continue;
                }

                if ($data['is_active']) {
                    $activeCount++;
                } else {
                    $inactiveCount++;
                }

                $meal = MealAllowanceAmounts::fromRow($data);
                $currencyBreakdown[$currency . '_count']++;
                $currencyBreakdown[$currency] += $data['net_salary'] ?? 0;

                if ($currency === 'USD' && $hasExchangeRate && $exchangeRate > 0) {
                    $netInLYD = ($data['net_salary'] ?? 0) * $exchangeRate;
                    $baseInLYD = ($data['base_salary'] ?? 0) * $exchangeRate;
                    $allowancesInLYD = ($data['total_allowances'] ?? 0) * $exchangeRate;
                    $penaltiesInLYD = ($data['total_penalties'] ?? 0) * $exchangeRate;
                    $advancesInLYD = ($data['total_advances'] ?? 0) * $exchangeRate;
                    $bonusesInLYD = ($data['total_bonuses'] ?? 0) * $exchangeRate;
                    $mealInLyd = $meal['separate'] ? $meal['lyd'] : ($meal['usd'] * $exchangeRate);
                    if ($meal['separate']) {
                        $separateMealLyd += $meal['lyd'];
                    }

                    $currencyBreakdownLYD['USD'] += $netInLYD;

                    $totals['base_salary'] += $baseInLYD;
                    $totals['total_allowances'] += $allowancesInLYD;
                    $totals['total_penalties'] += $penaltiesInLYD;
                    $totals['total_advances'] += $advancesInLYD;
                    $totals['total_bonuses'] += $bonusesInLYD;
                    $totals['total_meal_allowance'] += $mealInLyd;
                    $totals['net_salary'] += $netInLYD + ($meal['separate'] ? $meal['lyd'] : 0);
                } elseif ($currency === 'LYD') {
                    $currencyBreakdownLYD['LYD'] += $data['net_salary'] ?? 0;

                    $totals['base_salary'] += $data['base_salary'] ?? 0;
                    $totals['total_allowances'] += $data['total_allowances'] ?? 0;
                    $totals['total_penalties'] += $data['total_penalties'] ?? 0;
                    $totals['total_advances'] += $data['total_advances'] ?? 0;
                    $totals['total_bonuses'] += $data['total_bonuses'] ?? 0;
                    $totals['total_meal_allowance'] += $data['meal_allowance'] ?? 0;
                    $totals['net_salary'] += $data['net_salary'] ?? 0;
                } elseif ($currency === 'USD' && $meal['separate']) {
                    $separateMealLyd += $meal['lyd'];
                    $totals['total_meal_allowance'] += $meal['lyd'];
                    $totals['net_salary'] += $meal['lyd'];
                }
            }

            $totalNetInLyd = $currencyBreakdownLYD['LYD'] + $currencyBreakdownLYD['USD'] + $separateMealLyd;

            $approval = PayrollApproval::create([
                'month' => $monthDate,
                'project_id' => $projectId,
                'total_base_salary' => $totals['base_salary'],
                'total_allowances' => $totals['total_allowances'],
                'total_penalties' => $totals['total_penalties'],
                'total_advances' => $totals['total_advances'],
                'total_bonuses' => $totals['total_bonuses'],
                'total_meal_allowance' => $totals['total_meal_allowance'],
                'net_salary' => $totalNetInLyd,
                'currency_breakdown' => json_encode($currencyBreakdown, JSON_NUMERIC_CHECK),
                'currency_breakdown_lyd' => json_encode($currencyBreakdownLYD, JSON_NUMERIC_CHECK),
                'exchange_rate' => $exchangeRate,
                'has_exchange_rate' => $hasExchangeRate,
                'employee_count' => count($payrollData),
                'active_employee_count' => $activeCount,
                'inactive_employee_count' => $inactiveCount,
                'excluded_count' => $excludedCount,
                'approved_by' => $user->id,
                'approved_at' => now(),
                'status' => 'approved',
                'scope' => $scope,
                'batch_no' => $batchNo,
                'notes' => $notes,
            ]);

            foreach ($payrollData as $employeeData) {
                $currency = $employeeData['currency'] ?? 'LYD';
                $isExcluded = $employeeData['excluded_from_payroll'] ?? false;

                $netSalaryInLyd = 0;
                $baseSalaryInLyd = 0;
                $allowancesInLyd = 0;
                $penaltiesInLyd = 0;
                $advancesInLyd = 0;
                $bonusesInLyd = 0;

                if (!$isExcluded) {
                    if ($currency === 'USD' && $hasExchangeRate && $exchangeRate > 0) {
                        $netSalaryInLyd = ($employeeData['net_salary'] ?? 0) * $exchangeRate;
                        $baseSalaryInLyd = ($employeeData['base_salary'] ?? 0) * $exchangeRate;
                        $allowancesInLyd = ($employeeData['total_allowances'] ?? 0) * $exchangeRate;
                        $penaltiesInLyd = ($employeeData['total_penalties'] ?? 0) * $exchangeRate;
                        $advancesInLyd = ($employeeData['total_advances'] ?? 0) * $exchangeRate;
                        $bonusesInLyd = ($employeeData['total_bonuses'] ?? 0) * $exchangeRate;
                    } elseif ($currency === 'LYD') {
                        $netSalaryInLyd = $employeeData['net_salary'] ?? 0;
                        $baseSalaryInLyd = $employeeData['base_salary'] ?? 0;
                        $allowancesInLyd = $employeeData['total_allowances'] ?? 0;
                        $penaltiesInLyd = $employeeData['total_penalties'] ?? 0;
                        $advancesInLyd = $employeeData['total_advances'] ?? 0;
                        $bonusesInLyd = $employeeData['total_bonuses'] ?? 0;
                    }
                }

                PayrollEmployeeSnapshot::create([
                    'payroll_approval_id' => $approval->id,
                    'employee_id' => $employeeData['employee_id'],
                    'month' => $monthDate,
                    'employee_name' => $employeeData['employee_name'],
                    'department_name' => $employeeData['department_name'] ?? null,
                    'project_name' => $employeeData['project_name'] ?? null,
                    'is_active' => $employeeData['is_active'],
                    'currency' => $currency,
                    'excluded_from_payroll' => $isExcluded,
                    'attendance_days' => $employeeData['actual_working_days'] ?? 0,
                    'absence_days' => $employeeData['absence_days'] ?? 0,
                    'last_attendance_date' => $employeeData['last_attendance_date'] ?? null,
                    'hire_date' => $employeeData['hire_date'] ?? null,
                    'base_salary' => $employeeData['base_salary'] ?? 0,
                    'original_base_salary' => $employeeData['original_base_salary'] ?? 0,
                    'total_allowances' => $employeeData['total_allowances'] ?? 0,
                    'total_penalties' => $employeeData['total_penalties'] ?? 0,
                    'total_advances' => $employeeData['total_advances'] ?? 0,
                    'total_bonuses' => $employeeData['total_bonuses'] ?? 0,
                    'meal_allowance' => $employeeData['meal_allowance'] ?? 0,
                    'meal_allowance_in_lyd' => $employeeData['meal_allowance_in_lyd'] ?? ($employeeData['meal_allowance'] ?? 0),
                    'meal_amount_per_day' => $employeeData['meal_amount_per_day'] ?? null,
                    'actual_attendance_days_for_meal' => $employeeData['actual_attendance_days_for_meal'] ?? null,
                    'net_salary' => $employeeData['net_salary'] ?? 0,
                    'net_salary_in_lyd' => $netSalaryInLyd,
                    'base_salary_in_lyd' => $baseSalaryInLyd,
                    'total_allowances_in_lyd' => $allowancesInLyd,
                    'total_penalties_in_lyd' => $penaltiesInLyd,
                    'total_advances_in_lyd' => $advancesInLyd,
                    'total_bonuses_in_lyd' => $bonusesInLyd,
                    'leave_details' => json_encode($employeeData['leave_details'] ?? [], JSON_UNESCAPED_UNICODE),
                    'penalties_details' => json_encode($employeeData['penalties_details'] ?? [], JSON_UNESCAPED_UNICODE),
                    'bonuses_details' => json_encode($employeeData['bonuses_details'] ?? [], JSON_UNESCAPED_UNICODE),
                    'allowances_details' => json_encode($employeeData['allowances_details'] ?? [], JSON_UNESCAPED_UNICODE),
                    'advances_details' => json_encode($employeeData['advances_details'] ?? [], JSON_UNESCAPED_UNICODE),
                    'snapshot_data' => json_encode($employeeData, JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK),
                    'notes' => null,
                ]);
            }

            DB::commit();

            $message = $scope === 'partial'
                ? 'تم اعتماد الدفعة رقم ' . $batchNo . ' لعدد ' . count($payrollData) . ' موظف.'
                : 'تم اعتماد مرتبات المشروع بنجاح!';

            return redirect()->route('payroll.approval.show', $approval)
                ->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('💥 فشل الاعتماد:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->withErrors('حدث خطأ أثناء الاعتماد: ' . $e->getMessage());
        }
    }

    /**
     * تحويل بيانات JSON إلى مصفوفات
     */
    private function parseApprovalData($approval)
    {
        if (is_string($approval->currency_breakdown)) {
            $approval->currency_breakdown = json_decode($approval->currency_breakdown, true) ?? [
                'LYD' => 0,
                'USD' => 0,
                'LYD_count' => 0,
                'USD_count' => 0
            ];
        }

        if (is_string($approval->currency_breakdown_lyd) && $approval->currency_breakdown_lyd !== 'null') {
            $approval->currency_breakdown_lyd = json_decode($approval->currency_breakdown_lyd, true) ?? [
                'LYD' => 0,
                'USD' => 0
            ];
        } elseif (is_null($approval->currency_breakdown_lyd)) {
            $approval->currency_breakdown_lyd = [
                'LYD' => 0,
                'USD' => 0
            ];
        } elseif (!is_array($approval->currency_breakdown_lyd)) {
            $approval->currency_breakdown_lyd = [
                'LYD' => 0,
                'USD' => 0
            ];
        }

        return $approval;
    }

    // ================================================================
    // ⭐⭐⭐ الدوال الجديدة للفلترة والطباعة ⭐⭐⭐
    // ================================================================

    /**
     * خيارات فلتر الأقسام (نسخ من PayrollController)
     */
    private function getDepartmentFilterOptions()
    {
        return [
            'all' => 'كل الأقسام',
            'operational_only' => 'القوة التشغيلية و العمالة فقط',
            'except_operational' => 'كل الأقسام ما عدا التشغيلية'
        ];
    }

    /**
     * توحيد فلتر الأقسام إلى مصفوفة أسماء.
     */
    private function normalizeDepartmentFilter($departmentFilter): array
    {
        if (is_string($departmentFilter) && $departmentFilter !== '') {
            $decoded = json_decode($departmentFilter, true);
            $departmentFilter = is_array($decoded) ? $decoded : [$departmentFilter];
        }

        if (!is_array($departmentFilter)) {
            return [];
        }

        return array_values(array_filter($departmentFilter, function ($value) {
            return $value !== '' && $value !== null && $value !== 'all';
        }));
    }

    /**
     * أقسام موجودة داخل اعتماد محدد.
     */
    private function getAvailableDepartmentsFromSnapshots($snapshots)
    {
        return $snapshots->pluck('department_name')
            ->map(fn ($name) => trim((string) $name))
            ->filter(fn ($name) => $name !== '')
            ->unique()
            ->sort()
            ->values();
    }

    /**
     * خيارات فلتر الجنسيات (نسخ من PayrollController)
     */
    private function getNationalityFilterOptions()
    {
        try {
            $nationalities = Employee::select('nationality')
                ->whereNotNull('nationality')
                ->where('nationality', '!=', '')
                ->groupBy('nationality')
                ->orderByRaw('CASE WHEN nationality = "ليبيا" THEN 0 ELSE 1 END')
                ->orderBy('nationality', 'asc')
                ->pluck('nationality')
                ->toArray();

            $options = [];
            foreach ($nationalities as $nationality) {
                if (!empty($nationality)) {
                    $options[$nationality] = $nationality;
                }
            }

            if (empty($options)) {
                $options = [
                    'ليبيا' => 'ليبيا',
                    'مصر' => 'مصر',
                    'تونس' => 'تونس',
                    'سوريا' => 'سوريا',
                    'السودان' => 'السودان',
                ];
            }

            return $options;
        } catch (\Exception $e) {
            return [
                'ليبيا' => 'ليبيا',
                'مصر' => 'مصر',
                'تونس' => 'تونس',
            ];
        }
    }

    /**
     * خيارات فلتر العملات
     */
    private function getCurrencyFilterOptions()
    {
        return [
            'all' => 'كل العملات',
            'LYD' => 'الدينار الليبي فقط',
            'USD' => 'الدولار الأمريكي فقط'
        ];
    }

    /**
     * تطبيق الفلاتر على مجموعة الـ snapshots
     */
    private function applyFiltersToSnapshots($snapshots, $currencyFilter, $departmentFilter, $nationalityFilter)
    {
        // فلتر العملات
        if ($currencyFilter !== 'all') {
            $snapshots = $snapshots->filter(function ($snapshot) use ($currencyFilter) {
                return $snapshot->currency === $currencyFilter;
            });
        }

        // فلتر الأقسام (اختيار متعدد)
        $departmentFilters = $this->normalizeDepartmentFilter($departmentFilter);
        if (!empty($departmentFilters)) {
            $snapshots = $snapshots->filter(function ($snapshot) use ($departmentFilters) {
                $departmentName = trim((string) ($snapshot->department_name ?? ''));

                if (count($departmentFilters) === 1 && $departmentFilters[0] === 'operational_only') {
                    return str_contains($departmentName, 'القوة التشغيلية و العمالة');
                }
                if (count($departmentFilters) === 1 && $departmentFilters[0] === 'except_operational') {
                    return !str_contains($departmentName, 'القوة التشغيلية و العمالة');
                }

                return in_array($departmentName, $departmentFilters, true);
            });
        }

        // فلتر الجنسية
        if (!empty($nationalityFilter) && is_array($nationalityFilter)) {
            $employeeIds = $snapshots->pluck('employee_id')->toArray();
            $nationalities = Employee::whereIn('id', $employeeIds)
                ->pluck('nationality', 'id')
                ->toArray();

            $snapshots = $snapshots->filter(function ($snapshot) use ($nationalityFilter, $nationalities) {
                $empNationality = $nationalities[$snapshot->employee_id] ?? null;
                return in_array($empNationality, $nationalityFilter);
            });
        }

        return $snapshots->values();
    }

    /**
     * ⭐⭐⭐ عرض الاعتماد مع الفلاتر ⭐⭐⭐
     */
    public function showWithFilters(Request $request, $approvalId)
    {
        $approval = PayrollApproval::with('project')->findOrFail($approvalId);

        // التحقق من الصلاحية
        $user = Auth::user();
        $userProjectIds = $user->projects()->pluck('project_id')->toArray();
        if (!in_array($approval->project_id, $userProjectIds)) {
            return redirect()->route('payroll.approvals.index')
                ->with('error', 'غير مصرح لك بالوصول إلى هذا الاعتماد');
        }

        // جلب الفلاتر من الطلب
        $currencyFilter = $request->query('currency_filter', 'all');
        $departmentFilter = $this->normalizeDepartmentFilter($request->query('department_filter', []));
        $nationalityFilter = $request->query('nationality_filter', []);

        // تحويل nationality_filter إلى مصفوفة
        if (is_string($nationalityFilter) && !empty($nationalityFilter)) {
            $nationalityFilter = json_decode($nationalityFilter, true) ?? [$nationalityFilter];
        }
        if (!is_array($nationalityFilter)) {
            $nationalityFilter = [];
        }

        // جلب الـ snapshots وتطبيق الفلاتر
        $snapshots = $approval->snapshots()->with('employee')->get();
        $availableDepartments = $this->getAvailableDepartmentsFromSnapshots($snapshots);
        $snapshots = $this->applyFiltersToSnapshots($snapshots, $currencyFilter, $departmentFilter, $nationalityFilter);

        // تحويل بيانات JSON
        $approval = $this->parseApprovalData($approval);
        $project = $approval->project;
        $approvedBy = User::find($approval->approved_by);

        // خيارات الفلاتر
        $currencyFilterOptions = $this->getCurrencyFilterOptions();
        $departmentFilterOptions = $this->getDepartmentFilterOptions();
        $nationalityFilterOptions = $this->getNationalityFilterOptions();

        // ⭐⭐⭐ حفظ الفلاتر في الجلسة للطباعة ⭐⭐⭐
        $reversal = $this->reversalState($approval);
        $exchangeRate = $approval->exchange_rate ?? null;
        $hasExchangeRate = !is_null($exchangeRate) && (float) $exchangeRate > 0;

        $request->session()->put('approval_filters', [
            'currency_filter' => $currencyFilter,
            'department_filter' => $departmentFilter,
            'nationality_filter' => $nationalityFilter,
        ]);

        return view('payroll-print.payroll-approval.approval-show', compact(
            'approval',
            'snapshots',
            'project',
            'approvedBy',
            'currencyFilter',
            'departmentFilter',
            'nationalityFilter',
            'currencyFilterOptions',
            'departmentFilterOptions',
            'nationalityFilterOptions',
            'availableDepartments',
            'reversal',
            'exchangeRate',
            'hasExchangeRate'
        ));
    }

    /**
     * ⭐⭐⭐ عرض الاعتماد الأساسي (بدون فلاتر) ⭐⭐⭐
     */
    public function show(PayrollApproval $approval)
    {
        $user = Auth::user();
        $userProjectIds = $user->projects()->pluck('project_id')->toArray();

        if (!in_array($approval->project_id, $userProjectIds)) {
            return redirect()->route('payroll.approvals.index')
                ->with('error', 'غير مصرح لك بالوصول إلى هذا الاعتماد');
        }

        $approval = $this->parseApprovalData($approval);
        $snapshots = $approval->snapshots()->with('employee')->get();
        $availableDepartments = $this->getAvailableDepartmentsFromSnapshots($snapshots);
        $project = $approval->project;
        $approvedBy = User::find($approval->approved_by);

        // خيارات الفلاتر للعرض
        $currencyFilterOptions = $this->getCurrencyFilterOptions();
        $departmentFilterOptions = $this->getDepartmentFilterOptions();
        $nationalityFilterOptions = $this->getNationalityFilterOptions();

        // قيم افتراضية للفلاتر (الكل)
        $currencyFilter = 'all';
        $departmentFilter = [];
        $nationalityFilter = [];
        session()->forget('approval_filters');
        $reversal = $this->reversalState($approval);
        $exchangeRate = $approval->exchange_rate ?? null;
        $hasExchangeRate = !is_null($exchangeRate) && (float) $exchangeRate > 0;

        return view('payroll-print.payroll-approval.approval-show', compact(
            'approval',
            'snapshots',
            'project',
            'approvedBy',
            'currencyFilter',
            'departmentFilter',
            'nationalityFilter',
            'currencyFilterOptions',
            'departmentFilterOptions',
            'nationalityFilterOptions',
            'availableDepartments',
            'reversal',
            'exchangeRate',
            'hasExchangeRate'
        ));
    }

    public function reverse(Request $request, PayrollApproval $approval)
    {
        $user = Auth::user();
        $userProjectIds = $user->projects()->pluck('project_id')->all();
        if (!in_array($approval->project_id, $userProjectIds)) {
            return back()->withErrors('ليس لديك صلاحية على هذا المشروع');
        }

        $state = $this->reversalState($approval);
        if (!$state['allowed']) {
            return back()->withErrors($state['reason']);
        }

        $approvalId = (int) $approval->id;
        DB::transaction(function () use ($approval) {
            $approval->snapshots()->delete();
            $approval->delete();
        });

        if ((string) $request->input('return') === 'batch-review') {
            $remainingIds = array_values(array_diff($this->selectedApprovalIds($request), [$approvalId]));
            $target = $remainingIds === []
                ? route('payroll.batch-approvals.batches', [
                    'month' => $request->input('month'),
                    'project_ids' => $this->selectedProjectIds($request),
                ])
                : route('payroll.batch-approvals.review', [
                    'month' => $request->input('month'),
                    'project_ids' => $this->selectedProjectIds($request),
                    'approval_ids' => $remainingIds,
                ]);

            return redirect($target)
                ->with('success', 'تم التراجع عن الاعتماد. الموظفون لم يعودوا مقفلين في هذا الشهر.');
        }

        return redirect()->route('payroll.approvals.index')
            ->with('success', 'تم التراجع عن الاعتماد. الموظفون لم يعودوا مقفلين في هذا الشهر.');
    }

    private function reversalState(PayrollApproval $approval): array
    {
        $approvedAt = Carbon::parse($approval->approved_at ?? $approval->created_at);
        $deadline = $approvedAt->copy()->addHours(48);
        if (now()->greaterThan($deadline)) {
            return ['allowed' => false, 'reason' => 'انتهت مهلة التراجع. التراجع متاح خلال 48 ساعة من الاعتماد فقط.'];
        }

        $employeeIds = $approval->snapshots()->pluck('employee_id');
        $month = Carbon::parse($approval->month)->startOfMonth();
        $paid = PayrollPayment::whereIn('employee_id', $employeeIds)
            ->whereDate('month', $month->toDateString())
            ->exists();
        $externalPaid = ExternalPayrollLog::whereIn('employee_id', $employeeIds)
            ->where(function ($query) use ($month) {
                $query->where('month', $month->format('Y-m'))
                    ->orWhere('month', $month->toDateString());
            })
            ->whereNull('refunded_at')
            ->exists();
        if ($paid || $externalPaid) {
            return ['allowed' => false, 'reason' => 'لا يمكن التراجع لأن مرتباً صُرف لموظف من هذا الاعتماد.'];
        }

        $hoursLeft = (int) now()->diffInHours($deadline, true);

        return [
            'allowed' => true,
            'reason' => 'التراجع متاح لمدة ' . max($hoursLeft, 1) . ' ساعة، ما لم يُصرف مرتب لأي موظف في هذا الاعتماد.',
        ];
    }

    /**
     * ⭐⭐⭐ طباعة الاعتماد مع تطبيق الفلاتر المحفوظة في الجلسة ⭐⭐⭐
     */
    public function print(PayrollApproval $approval)
    {
        $user = Auth::user();
        $userProjectIds = $user->projects()->pluck('project_id')->toArray();

        if (!in_array($approval->project_id, $userProjectIds)) {
            return redirect()->route('payroll.approvals.index')
                ->with('error', 'غير مصرح لك بالوصول إلى هذا الاعتماد');
        }

        // ⭐⭐⭐ جلب الفلاتر من الجلسة ⭐⭐⭐
        $filters = session('approval_filters', [
            'currency_filter' => 'all',
            'department_filter' => [],
            'nationality_filter' => [],
        ]);

        $currencyFilter = $filters['currency_filter'] ?? 'all';
        $departmentFilter = $this->normalizeDepartmentFilter($filters['department_filter'] ?? []);
        $nationalityFilter = $filters['nationality_filter'] ?? [];

        // ⭐⭐⭐ تطبيق الفلاتر على الـ snapshots ⭐⭐⭐
        $snapshots = $approval->snapshots()->with('employee')->get();
        $snapshots = $this->applyFiltersToSnapshots($snapshots, $currencyFilter, $departmentFilter, $nationalityFilter);

        // تحويل بيانات JSON
        $approval = $this->parseApprovalData($approval);
        $project = $approval->project;
        $approvedBy = User::find($approval->approved_by);

        return view('payroll-print.payroll-approval.approval-print', compact(
            'approval',
            'snapshots',
            'project',
            'approvedBy',
            'currencyFilter',
            'departmentFilter',
            'nationalityFilter'
        ));
    }

    /**
     * قائمة الاعتمادات
     */
    public function index()
    {
        $user = Auth::user();
        $userProjectIds = $user->projects()->pluck('project_id')->toArray();

        $approvals = PayrollApproval::with(['project', 'approvedBy'])
            ->whereIn('project_id', $userProjectIds)
            ->orderBy('month', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        foreach ($approvals as $approval) {
            $approval = $this->parseApprovalData($approval);
        }

        return view('payroll-print.payroll-approval.approvals-index', compact('approvals'));
    }

    /**
     * عرض تفاصيل لقطة موظف
     */
    public function showSnapshotDetails(PayrollEmployeeSnapshot $snapshot)
    {
        $user = Auth::user();
        $approval = $snapshot->approval;

        if (!$user->projects->contains($approval->project_id)) {
            return response('<div class="alert alert-danger">غير مصرح</div>');
        }

        $data = $snapshot->snapshot_data ?? [];
        if (!is_array($data)) {
            $data = [];
        }

        $exchangeRate = $approval->exchange_rate ?? 0;

        return view('payroll-print.payroll-approval.snapshot-details', compact('snapshot', 'data', 'exchangeRate'));
    }

    /**
     * تقرير مقارنة بين شهرين
     */
    public function compareMonths(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $userProjectIds = $user->projects()->pluck('project_id')->toArray();

        $projects = Project::whereIn('id', $userProjectIds)->get();

        $approvedMonths = PayrollApproval::whereIn('project_id', $userProjectIds)
            ->where('status', 'approved')
            ->select('month')
            ->distinct()
            ->orderBy('month', 'desc')
            ->pluck('month');

        $selectedProjectId = $request->get('project_id');
        $selectedMonth1 = $request->get('month1');
        $selectedMonth2 = $request->get('month2');

        $project = null;
        $comparisonData = [];
        $month1Data = null;
        $month2Data = null;
        $comparisonStats = null;
        $availableMonthsForMonth2 = [];
        $month1IsApproved = false;

        if ($selectedMonth1 && $selectedProjectId) {
            $month1IsApproved = PayrollApproval::where('project_id', $selectedProjectId)
                ->where('month', $selectedMonth1)
                ->where('status', 'approved')
                ->exists();

            if ($month1IsApproved) {
                $month1Date = Carbon::parse($selectedMonth1);
                $currentDate = Carbon::now();

                $availableMonthsForMonth2[] = $month1Date->format('Y-m');
                $tempDate = $month1Date->copy()->addMonth();
                while ($tempDate->lte($currentDate)) {
                    $availableMonthsForMonth2[] = $tempDate->format('Y-m');
                    $tempDate->addMonth();
                }

                usort($availableMonthsForMonth2, function ($a, $b) {
                    return strtotime($b) - strtotime($a);
                });

                if ($selectedMonth2 && $selectedMonth1 !== $selectedMonth2) {
                    $project = Project::find($selectedProjectId);

                    if (!$project || !in_array($project->id, $userProjectIds)) {
                        return back()->withErrors('غير مصرح لك بالوصول لهذا المشروع!');
                    }

                    $approval1 = PayrollApproval::where('project_id', $selectedProjectId)
                        ->where('month', $selectedMonth1)
                        ->where('status', 'approved')
                        ->first();

                    if (!$approval1) {
                        return back()->withErrors('لم يتم العثور على بيانات الاعتماد للشهر الأول!');
                    }

                    $snapshots1Collection = $approval1->snapshots()
                        ->where('excluded_from_payroll', false)
                        ->orderBy('employee_name')
                        ->get();

                    $snapshots1 = [];
                    foreach ($snapshots1Collection as $snapshot) {
                        $baseSalaryFromSnapshot = $snapshot->original_base_salary ??
                            ($snapshot->base_salary_in_lyd ?? $snapshot->base_salary);

                        $snapshots1[$snapshot->employee_id] = [
                            'employee_id' => $snapshot->employee_id,
                            'employee_name' => $snapshot->employee_name,
                            'department_name' => $snapshot->department_name,
                            'project_name' => $snapshot->project_name,
                            'project_id' => $project->id,
                            'is_active' => $snapshot->is_active,
                            'currency' => $snapshot->currency,
                            'base_salary' => $baseSalaryFromSnapshot,
                            'original_base_salary' => $snapshot->original_base_salary ?? $baseSalaryFromSnapshot,
                        ];
                    }

                    $employeeIdsFromMonth1 = array_keys($snapshots1);

                    $employeesMonth2FromSame = Employee::with(['department', 'project'])
                        ->whereIn('id', $employeeIdsFromMonth1)
                        ->where('is_active', true)
                        ->get();

                    $employeesMonth2New = Employee::with(['department', 'project'])
                        ->where('project_id', $selectedProjectId)
                        ->where('is_active', true)
                        ->whereNotIn('id', $employeeIdsFromMonth1)
                        ->get();

                    $employeesMonth2 = $employeesMonth2FromSame->merge($employeesMonth2New);

                    $snapshots2 = [];
                    foreach ($employeesMonth2 as $employee) {
                        $snapshots2[$employee->id] = [
                            'employee_id' => $employee->id,
                            'employee_name' => $employee->name,
                            'department_name' => $employee->department->name ?? 'غير محدد',
                            'department_id' => $employee->department_id,
                            'project_name' => $employee->project->name ?? $project->name,
                            'project_id' => $employee->project_id,
                            'is_active' => $employee->is_active,
                            'currency' => $employee->currency,
                            'base_salary' => $employee->base_salary,
                            'hire_date' => $employee->hire_date,
                        ];
                    }

                    $allApprovalsMonth1 = PayrollApproval::with(['project', 'snapshots'])
                        ->where('month', $selectedMonth1)
                        ->where('status', 'approved')
                        ->where('id', '!=', $approval1->id)
                        ->get();

                    $allEmployeeIds = array_unique(
                        array_merge(
                            array_keys($snapshots1),
                            array_keys($snapshots2)
                        )
                    );

                    foreach ($allEmployeeIds as $employeeId) {
                        $snapshot1 = $snapshots1[$employeeId] ?? null;
                        $snapshot2 = $snapshots2[$employeeId] ?? null;

                        $employeeName = $snapshot1 ? $snapshot1['employee_name'] :
                            ($snapshot2 ? $snapshot2['employee_name'] : 'غير معروف');

                        $department1 = $snapshot1 ? $snapshot1['department_name'] : 'غير محدد';
                        $department2 = $snapshot2 ? $snapshot2['department_name'] : 'غير محدد';

                        $baseSalary1 = $snapshot1 ? $snapshot1['base_salary'] : 0;
                        $baseSalary2 = $snapshot2 ? $snapshot2['base_salary'] : 0;
                        $salaryDifference = $baseSalary2 - $baseSalary1;
                        $salaryChangePercentage = $baseSalary1 > 0 ?
                            round(($salaryDifference / $baseSalary1) * 100, 2) :
                            ($baseSalary2 > 0 ? 100 : 0);

                        $currency1 = $snapshot1 ? $snapshot1['currency'] : 'LYD';
                        $currency2 = $snapshot2 ? $snapshot2['currency'] : 'LYD';
                        $currency = $snapshot2 ? $currency2 : $currency1;

                        $hireDate = $snapshot2 ? ($snapshot2['hire_date'] ?? null) : null;

                        $lastAttendanceDate = null;
                        if ($snapshot1 && !$snapshot2) {
                            $lastAttendanceDate = $this->getEmployeeLastAttendance($employeeId);
                        }

                        $isSameProject = true;
                        $project2Id = $snapshot2 ? $snapshot2['project_id'] : null;

                        if ($snapshot2 && isset($project2Id)) {
                            $isSameProject = ($project2Id == $selectedProjectId);
                        }

                        $hasDepartmentChange = false;
                        if ($snapshot1 && $snapshot2) {
                            $departmentId1 = $snapshot1['department_id'] ?? null;
                            $departmentId2 = $snapshot2['department_id'] ?? null;

                            if ($departmentId1 && $departmentId2 && $departmentId1 != $departmentId2) {
                                $hasDepartmentChange = true;
                            } elseif ($department1 != $department2) {
                                $hasDepartmentChange = true;
                            }
                        }

                        $status = '';
                        $statusClass = '';
                        $isDifferent = false;
                        $month1_project = $project->name;
                        $month2_project = $snapshot2 ? $snapshot2['project_name'] : null;

                        if ($snapshot1 && !$snapshot2) {
                            $status = 'غير نشط';
                            $statusClass = 'bg-danger text-white';
                            $isDifferent = true;
                        } elseif (!$snapshot1 && $snapshot2) {
                            $previousProjectName = null;

                            foreach ($allApprovalsMonth1 as $otherApproval) {
                                $foundSnapshot = $otherApproval->snapshots()
                                    ->where('employee_id', $employeeId)
                                    ->first();

                                if ($foundSnapshot) {
                                    $previousProjectName = $otherApproval->project->name;
                                    break;
                                }
                            }

                            if ($previousProjectName) {
                                $status = 'انتقل من ' . $previousProjectName;
                                $statusClass = 'bg-warning text-dark';
                                $month1_project = $previousProjectName;
                            } else {
                                $status = 'جديد';
                                $statusClass = 'bg-success text-white';
                            }
                            $isDifferent = true;
                        } elseif ($snapshot1 && $snapshot2) {
                            $project1 = $snapshot1['project_name'] ?? '';
                            $project2 = $snapshot2['project_name'] ?? '';

                            if ($project1 !== $project2) {
                                $status = 'انتقل إلى ' . $project2;
                                $statusClass = 'bg-warning text-dark';
                                $isDifferent = true;
                            } elseif (!$isSameProject) {
                                $status = 'مشروع مختلف: ' . $project2;
                                $statusClass = 'bg-warning text-dark';
                                $isDifferent = true;
                            } elseif ($hasDepartmentChange) {
                                $status = 'تغيير قسم';
                                $statusClass = 'bg-primary text-white';
                                $isDifferent = true;
                            } else {
                                if (abs($salaryDifference) > 0.01) {
                                    $isDifferent = true;
                                    if ($salaryDifference > 0) {
                                        $status = 'زيادة';
                                        $statusClass = 'bg-info text-white';
                                    } else {
                                        $status = 'نقص';
                                        $statusClass = 'bg-secondary text-white';
                                    }
                                }
                            }
                        }

                        if ($isDifferent) {
                            $comparisonData[] = [
                                'employee_id' => $employeeId,
                                'employee_name' => $employeeName,
                                'status' => $status,
                                'status_class' => $statusClass,
                                'currency' => $currency,
                                'month1_exists' => !is_null($snapshot1),
                                'month1_base_salary' => $baseSalary1,
                                'month1_department' => $department1,
                                'month1_project' => $month1_project,
                                'month2_exists' => !is_null($snapshot2),
                                'month2_base_salary' => $baseSalary2,
                                'month2_department' => $department2,
                                'month2_project' => $month2_project,
                                'month2_project_id' => $project2Id,
                                'salary_difference' => $salaryDifference,
                                'salary_change_percentage' => $salaryChangePercentage,
                                'has_salary_change' => abs($salaryDifference) > 0.01,
                                'has_department_change' => $hasDepartmentChange,
                                'is_different_project' => !$isSameProject,
                                'hire_date' => $hireDate,
                                'last_attendance_date' => $lastAttendanceDate,
                            ];
                        }
                    }

                    usort($comparisonData, function ($a, $b) {
                        $priority = [
                            'تغيير قسم' => 1,
                            'زيادة' => 2,
                            'نقص' => 3,
                            'انتقل' => 4,
                            'مشروع مختلف' => 5,
                            'جديد' => 6,
                            'غير نشط' => 7,
                        ];

                        $priorityA = $priority[$a['status']] ?? 10;
                        $priorityB = $priority[$b['status']] ?? 10;

                        if ($priorityA !== $priorityB) {
                            return $priorityA <=> $priorityB;
                        }

                        return strcmp($a['employee_name'], $b['employee_name']);
                    });

                    $month1Data = [
                        'total_employees' => count($snapshots1),
                        'is_approved' => true,
                    ];

                    $month2IsApproved = PayrollApproval::where('project_id', $selectedProjectId)
                        ->where('month', $selectedMonth2)
                        ->where('status', 'approved')
                        ->exists();

                    $month2Data = [
                        'total_employees' => count($snapshots2),
                        'is_approved' => $month2IsApproved,
                    ];

                    $comparisonStats = [
                        'new_employees' => count(array_filter($comparisonData, function ($emp) {
                            return str_contains($emp['status'], 'جديد') && !str_contains($emp['status'], 'انتقل');
                        })),
                        'inactive_employees' => count(array_filter($comparisonData, function ($emp) {
                            return $emp['status'] === 'غير نشط';
                        })),
                        'transferred_employees' => count(array_filter($comparisonData, function ($emp) {
                            return str_contains($emp['status'], 'انتقل') ||
                                str_contains($emp['status'], 'مشروع مختلف');
                        })),
                        'salary_increased' => count(array_filter($comparisonData, function ($emp) {
                            return $emp['status'] === 'زيادة';
                        })),
                        'salary_decreased' => count(array_filter($comparisonData, function ($emp) {
                            return $emp['status'] === 'نقص';
                        })),
                        'department_changed' => count(array_filter($comparisonData, function ($emp) {
                            return $emp['status'] === 'تغيير قسم' || $emp['has_department_change'];
                        })),
                    ];
                }
            }
        }

        return view('payroll-print.payroll-approval.compare-months', [
            'projects' => $projects,
            'approvedMonths' => $approvedMonths,
            'availableMonthsForMonth2' => $availableMonthsForMonth2,
            'selectedProjectId' => $selectedProjectId,
            'selectedMonth1' => $selectedMonth1,
            'selectedMonth2' => $selectedMonth2,
            'month1IsApproved' => $month1IsApproved,
            'project' => $project,
            'comparisonData' => $comparisonData,
            'month1Data' => $month1Data,
            'month2Data' => $month2Data,
            'comparisonStats' => $comparisonStats,
        ]);
    }

    /**
     * دالة مساعدة لجلب آخر حضور مطلق
     */
    private function getEmployeeLastAttendance($employeeId)
    {
        try {
            return Employee::find($employeeId)
                ?->attendances()
                ->orderBy('date', 'desc')
                ->value('date');
        } catch (\Exception $e) {
            Log::error('Error getting last attendance', [
                'employee_id' => $employeeId,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

/**
 * جلب أسماء و IDs الموظفين من الاعتماد
 */
public function getApprovalEmployees($approvalId)
{
    $approval = PayrollApproval::with('snapshots')->findOrFail($approvalId);
    
    // التحقق من الصلاحية
    $user = Auth::user();
    $userProjectIds = $user->projects()->pluck('project_id')->toArray();
    if (!in_array($approval->project_id, $userProjectIds)) {
        return response()->json(['error' => 'غير مصرح'], 403);
    }
    
    $employees = [];
    foreach ($approval->snapshots as $snapshot) {
        $employees[] = [
            'id' => $snapshot->employee_id,
            'name' => $snapshot->employee_name,
        ];
    }
    
    return response()->json($employees);
}


    /**
     * دالة الطباعة الاحترافية
     */
    public function printComparison(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $selectedProjectId = $request->get('project_id');
        $selectedMonth1 = $request->get('month1');
        $selectedMonth2 = $request->get('month2');

        if (!$selectedProjectId || !$selectedMonth1 || !$selectedMonth2) {
            return back()->withErrors('يرجى اختيار المشروع والشهرين أولاً!');
        }

        return $this->compareMonths($request);
    }

    public function batchApprovals(Request $request)
    {
        $projects = Auth::user()->projects()->orderBy('name')->get();
        $months = $this->partialApprovalMonths($projects->pluck('id')->all());
        $month = (string) $request->query('month', '');
        $projectIds = $this->selectedProjectIds($request);

        return view('payroll-print.payroll-approval.batch-approvals', compact(
            'projects',
            'months',
            'month',
            'projectIds'
        ));
    }

    public function batchApprovalsList(Request $request)
    {
        $projects = Auth::user()->projects()->orderBy('name')->get();
        $allowed = $projects->pluck('id')->map(fn ($id) => (int) $id)->all();
        $month = (string) $request->query('month', '');
        $projectIds = $this->selectedProjectIds($request);

        if (! preg_match('/^\d{4}-\d{2}$/', $month) || $projectIds === []) {
            return redirect()->route('payroll.batch-approvals')
                ->withErrors('اختر الشهر ومشروعاً واحداً على الأقل ثم اضغط عرض الاعتمادات.');
        }

        $approvals = $this->approvalsForMonth($month, $projectIds, $allowed);
        $selectedNames = $projects->whereIn('id', $projectIds)->pluck('name');

        return view('payroll-print.payroll-approval.batch-approvals-list', compact(
            'month',
            'projectIds',
            'approvals',
            'selectedNames'
        ));
    }

    public function batchApprovalsReview(Request $request)
    {
        $month = (string) $request->query('month', '');
        $projectIds = $this->selectedProjectIds($request);
        $approvalIds = $this->selectedApprovalIds($request);
        $allowed = Auth::user()->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();

        if (! preg_match('/^\d{4}-\d{2}$/', $month) || $approvalIds === []) {
            return redirect()->route('payroll.batch-approvals.batches', [
                'month' => $month,
                'project_ids' => $projectIds,
            ])->withErrors('علّم دفعة واحدة على الأقل ثم اضغط عرض.');
        }

        $approvals = $this->approvalsByIds($approvalIds, $allowed);
        if ($approvals->isEmpty()) {
            return redirect()->route('payroll.batch-approvals.batches', [
                'month' => $month,
                'project_ids' => $projectIds,
            ])->withErrors('لا توجد اعتمادات مطابقة لهذا الاختيار.');
        }

        $approvals->each(function ($approval) {
            $approval->reversal = $this->reversalState($approval);
        });

        $projectFilter = (string) $request->query('project', 'all');
        $filterProjects = $approvals->map(fn ($approval) => $approval->project)
            ->filter()
            ->unique('id')
            ->sortBy('name')
            ->values();

        return view('payroll-print.payroll-approval.batch-approvals-review', compact(
            'month',
            'projectIds',
            'approvalIds',
            'approvals',
            'projectFilter',
            'filterProjects'
        ));
    }

    public function batchApprovalsDetails(Request $request)
    {
        $month = (string) $request->query('month', '');
        $projectIds = $this->selectedProjectIds($request);
        $approvalIds = $this->selectedApprovalIds($request);
        $allowed = Auth::user()->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();

        if (! preg_match('/^\d{4}-\d{2}$/', $month) || $approvalIds === []) {
            return redirect()->route('payroll.batch-approvals.review', [
                'month' => $month,
                'project_ids' => $projectIds,
                'approval_ids' => $approvalIds,
            ])->withErrors('اختر الدفعات أولاً ثم افتح تفاصيل كل الاعتمادات.');
        }

        $approvals = $this->approvalsByIds($approvalIds, $allowed);
        if ($approvals->isEmpty()) {
            return redirect()->route('payroll.batch-approvals.review', [
                'month' => $month,
                'project_ids' => $projectIds,
                'approval_ids' => $approvalIds,
            ])->withErrors('لا توجد اعتمادات مطابقة لهذا الاختيار.');
        }

        $blocks = [];
        foreach ($approvals as $approval) {
            $approval = $this->parseApprovalData($approval);
            $snapshots = $approval->snapshots()->with('employee')->get();
            $blocks[] = [
                'approval' => $approval,
                'snapshots' => $snapshots,
                'project' => $approval->project,
                'approvedBy' => User::find($approval->approved_by),
                'availableDepartments' => $this->getAvailableDepartmentsFromSnapshots($snapshots),
                'reversal' => $this->reversalState($approval),
            ];
        }

        $filterProjects = $approvals->map(fn ($approval) => $approval->project)
            ->filter()
            ->unique('id')
            ->sortBy('name')
            ->values();
        $projectFilter = (string) $request->query('project', '');
        $allowedFilterIds = $filterProjects->pluck('id')->map(fn ($id) => (string) $id)->all();
        if (! in_array($projectFilter, $allowedFilterIds, true)) {
            $projectFilter = (string) ($approvals->first()->project_id ?? '');
        }
        $blocks = array_values(array_filter(
            $blocks,
            fn ($block) => (string) $block['approval']->project_id === $projectFilter
        ));
        $showReversal = false;
        $currencyFilter = 'all';
        $departmentFilter = [];
        $nationalityFilter = [];
        $currencyFilterOptions = $this->getCurrencyFilterOptions();
        $departmentFilterOptions = $this->getDepartmentFilterOptions();
        $nationalityFilterOptions = $this->getNationalityFilterOptions();
        $combinedBatchDetails = true;
        $first = $blocks[0] ?? null;
        $approval = $first['approval'] ?? $approvals->first();
        $snapshots = $first['snapshots'] ?? collect();
        $showReversal = $showReversal && $first !== null;
        $exchangeRate = $approval->exchange_rate ?? null;
        $hasExchangeRate = !is_null($exchangeRate) && (float) $exchangeRate > 0;

        return view('payroll-print.payroll-approval.batch-approvals-details', compact(
            'month',
            'projectIds',
            'approvalIds',
            'blocks',
            'filterProjects',
            'projectFilter',
            'currencyFilter',
            'departmentFilter',
            'nationalityFilter',
            'currencyFilterOptions',
            'departmentFilterOptions',
            'nationalityFilterOptions',
            'combinedBatchDetails',
            'approval',
            'snapshots',
            'exchangeRate',
            'hasExchangeRate',
            'showReversal'
        ));
    }

    public function printApprovedBatch(PayrollApproval $approval)
    {
        if (!$this->userOwnsProject((int) $approval->project_id)) {
            return back()->withErrors('ليس لديك صلاحية على هذا المشروع');
        }

        return $this->renderApprovalPrint(collect([$approval->load(['project', 'snapshots'])]));
    }

    public function markFinancialClaim(PayrollApproval $approval)
    {
        if (! $this->userOwnsProject((int) $approval->project_id)) {
            return back()->withErrors('ليس لديك صلاحية على هذا المشروع');
        }

        if ($approval->financial_claim_at) {
            return back()->with('info', 'تم تسجيل مطالبة مالية لهذه الدفعة مسبقاً.');
        }

        $approval->forceFill([
            'financial_claim_at' => now(),
            'financial_claim_by' => Auth::id(),
        ])->save();

        return back()->with('success', 'تم تسجيل المطالبة المالية لهذه الدفعة.');
    }

    public function printApprovedBatches(Request $request)
    {
        $allowed = Auth::user()->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();
        $approvalIds = $this->selectedApprovalIds($request);
        $approvals = $approvalIds !== []
            ? $this->approvalsByIds($approvalIds, $allowed)
            : $this->approvalsForMonth(
                (string) $request->query('month', ''),
                $this->selectedProjectIds($request),
                $allowed
            );
        if ($approvals->isEmpty()) {
            return back()->withErrors('لا توجد اعتمادات للطباعة في هذا الاختيار.');
        }

        return $this->renderApprovalPrint($approvals);
    }

    private function selectedProjectIds(Request $request): array
    {
        $raw = $request->query('project_ids', $request->input('project_ids', []));

        return array_values(array_unique(array_filter(array_map('intval', (array) $raw))));
    }

    private function selectedApprovalIds(Request $request): array
    {
        $raw = $request->query('approval_ids', $request->input('approval_ids', []));

        return array_values(array_unique(array_filter(array_map('intval', (array) $raw))));
    }

    private function approvalsByIds(array $approvalIds, array $allowedProjectIds)
    {
        if ($approvalIds === []) {
            return collect();
        }

        return PayrollApproval::with(['project', 'snapshots'])
            ->whereIn('id', $approvalIds)
            ->whereIn('project_id', array_map('intval', $allowedProjectIds))
            ->where('status', 'approved')
            ->orderBy('project_id')
            ->orderBy('batch_no')
            ->get()
            ->each(function ($approval) {
                $approval->money = $this->approvalMoney($approval);
            });
    }

    private function approvalsForMonth(string $month, array $projectIds, array $allowedProjectIds)
    {
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            return collect();
        }
        $allowed = array_map('intval', $allowedProjectIds);
        $chosen = array_values(array_intersect($projectIds, $allowed));
        $query = PayrollApproval::with(['project', 'snapshots'])
            ->whereIn('project_id', $chosen !== [] ? $chosen : $allowed)
            ->where('status', 'approved')
            ->where('month', Carbon::parse($month)->firstOfMonth()->toDateString())
            ->orderBy('project_id')
            ->orderBy('batch_no');

        return $query->get()->each(function ($approval) {
            $approval->money = $this->approvalMoney($approval);
        });
    }

    private function renderApprovalPrint($approvals)
    {
        $projectTotals = [];
        $month = null;
        foreach ($approvals as $approval) {
            $approval->loadMissing(['project', 'snapshots']);
            $month = Carbon::parse($approval->month)->format('Y-m');
            $rows = $approval->snapshots->map(fn ($snapshot) => [
                'employee_id' => $snapshot->employee_id,
                'employee_name' => $snapshot->employee_name,
                'currency' => $snapshot->currency,
                'excluded_from_payroll' => (bool) $snapshot->excluded_from_payroll,
                'base_salary' => (float) $snapshot->base_salary,
                'total_penalties' => (float) $snapshot->total_penalties,
                'total_bonuses' => (float) $snapshot->total_bonuses,
                'total_allowances' => (float) $snapshot->total_allowances,
                'total_advances' => (float) $snapshot->total_advances,
                'net_salary' => (float) $snapshot->net_salary,
                'meal_allowance' => (float) $snapshot->meal_allowance,
                'meal_allowance_in_lyd' => (float) $snapshot->meal_allowance_in_lyd,
            ])->all();
            $card = $this->projectCard($approval->project, $rows, $month);
            $label = ($approval->scope ?? 'full') === 'partial'
                ? 'دفعة ' . $approval->batch_no
                : 'اعتماد كامل';
            $card['project_name'] = $approval->project->name . ' — ' . $label;
            $projectTotals[$approval->id] = $card;
        }

        return view('payroll-print.payroll-approval.batch-print', [
            'month' => $month,
            'projectTotals' => $projectTotals,
            'pageTitle' => 'إجماليات الدفعات المعتمدة',
            'pageSubtitle' => 'يمكن طباعة الإجمالي مرة أخرى بعد الاعتماد',
            'reportTitle' => 'إجماليات الدفعات المعتمدة',
        ]);
    }

    private function approvalMoney(PayrollApproval $approval): array
    {
        $lyd = 0.0;
        $usd = 0.0;
        foreach ($approval->snapshots as $snapshot) {
            if ($snapshot->excluded_from_payroll) {
                continue;
            }
            if ($snapshot->currency === 'USD') {
                $usd += (float) $snapshot->net_salary;
                $lyd += MealAllowanceAmounts::separateLyd($snapshot);
            } else {
                $lyd += (float) $snapshot->net_salary;
            }
        }

        return ['lyd' => $lyd, 'usd' => $usd];
    }

    private function userOwnsProject(int $projectId): bool
    {
        return Auth::user()->projects()->where('projects.id', $projectId)->exists();
    }

    private function partialApprovalMonths(array $projectIds): array
    {
        $months = [];
        PayrollApproval::whereIn('project_id', $projectIds)
            ->where('status', 'approved')
            ->where('scope', 'partial')
            ->orderByDesc('month')
            ->pluck('month')
            ->each(function ($month) use (&$months) {
                $value = Carbon::parse($month)->format('Y-m');
                $months[$value] = Carbon::parse($value . '-01')->translatedFormat('F Y');
            });

        return $months;
    }

    private function recentMonths(): array
    {
        $months = [];
        $cursor = now()->startOfMonth();
        for ($i = 0; $i < 4; $i++) {
            $key = $cursor->format('Y-m');
            $label = $cursor->copy()->locale('ar')->translatedFormat('F Y');
            $months[$key] = trim((string) $label) !== '' ? $label : $key;
            $cursor->subMonth();
        }

        return $months;
    }

    public function createBatch(Request $request)
    {
        if ($request->filled('month') && $request->filled('project_id')
            && preg_match('/^\d{4}-\d{2}$/', (string) $request->month)) {
            $projectId = (int) $request->project_id;
            if (Auth::user()->projects()->where('project_id', $projectId)->exists()) {
                session([
                    'batch_approval.month' => $request->month,
                    'batch_approval.projects' => [$projectId],
                ]);

                return redirect()->route('payroll.batch-approval.summary');
            }
        }

        $months = $this->recentMonths();
        $default = now()->format('Y-m');
        $selected = session('batch_approval.month', $default);
        if (! isset($months[$selected])) {
            $selected = $default;
        }

        return view('payroll-print.payroll-approval.batch-month', compact('months', 'selected'));
    }

    public function saveBatchMonth(Request $request)
    {
        $request->validate(['month' => 'required|date_format:Y-m']);
        session(['batch_approval.month' => $request->month]);

        return redirect()->route('payroll.batch-approval.projects');
    }

    public function batchProjects()
    {
        $month = session('batch_approval.month');
        if (!$month) {
            return redirect()->route('payroll.batch-approval');
        }
        $projects = Project::whereIn('id', Auth::user()->projects()->pluck('project_id'))->orderBy('name')->get();
        $fullApproved = $this->fullApprovedProjectIds($month);
        $selected = array_values(array_diff(array_map('intval', session('batch_approval.projects', [])), $fullApproved));

        return view('payroll-print.payroll-approval.batch-projects', compact('projects', 'month', 'selected', 'fullApproved'));
    }

    public function saveBatchProjects(Request $request)
    {
        $request->validate([
            'project_ids' => 'required|array|min:1',
            'project_ids.*' => 'integer',
        ]);
        $allowed = Auth::user()->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();
        $ids = array_values(array_diff(
            array_intersect(array_map('intval', $request->project_ids), $allowed),
            $this->fullApprovedProjectIds(session('batch_approval.month'))
        ));
        if ($ids === []) {
            return back()->withErrors('المشاريع المختارة معتمدة بالكامل في هذا الشهر.');
        }
        session(['batch_approval.projects' => $ids]);

        return redirect()->route('payroll.batch-approval.summary');
    }

    public function batchSummary()
    {
        [$month, $bundles] = $this->batchBundles();
        if (!$month) {
            return redirect()->route('payroll.batch-approval');
        }
        $grand = $this->sumBundles($bundles);

        return view('payroll-print.payroll-approval.batch-summary', compact('month', 'bundles', 'grand'));
    }

    public function batchEmployees()
    {
        [$month, $bundles] = $this->batchBundles();
        if (!$month) {
            return redirect()->route('payroll.batch-approval');
        }

        return view('payroll-print.payroll-approval.batch-employees', compact('month', 'bundles'));
    }

    public function printBatchSelection(Request $request)
    {
        $request->validate([
            'month' => 'required|date_format:Y-m',
            'employee_ids' => 'required|array|min:1',
            'employee_ids.*' => 'integer',
        ]);
        $ids = array_map('intval', $request->employee_ids);
        [, $bundles] = $this->batchBundles($request->month);
        $projectTotals = [];
        $groups = [];
        foreach ($bundles as $bundle) {
            $rows = array_values(array_filter(
                $bundle['rows'],
                fn ($row) => in_array((int) $row['employee_id'], $ids, true)
            ));
            if ($rows === []) {
                continue;
            }
            $projectTotals[$bundle['project']->id] = $this->projectCard($bundle['project'], $rows, $request->month);
            $groups[] = ['project' => $bundle['project']->name, 'rows' => $rows];
        }
        $employeeIds = [];
        foreach ($groups as $group) {
            foreach ($group['rows'] as $row) {
                $employeeIds[] = (int) $row['employee_id'];
            }
        }
        $jobNumbers = Employee::whereIn('id', $employeeIds)->pluck('job_number', 'id');
        foreach ($groups as &$group) {
            foreach ($group['rows'] as &$row) {
                $row['job_number'] = $jobNumbers[$row['employee_id']] ?? null;
            }
        }
        unset($group, $row);

        return view($request->boolean('detail')
            ? 'payroll-print.payroll-approval.batch-print-detail'
            : 'payroll-print.payroll-approval.batch-print', [
            'month' => $request->month,
            'projectTotals' => $projectTotals,
            'groups' => $groups,
        ]);
    }

    private function batchBundles(?string $month = null): array
    {
        $month = $month ?: session('batch_approval.month');
        $projectIds = array_map('intval', session('batch_approval.projects', []));
        if (!$month || $projectIds === []) {
            return [null, []];
        }

        $userProjectIds = Auth::user()->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();
        $projectIds = array_values(array_diff(
            array_intersect($projectIds, $userProjectIds),
            $this->fullApprovedProjectIds($month)
        ));
        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
        $all = $this->payrollService->calculatePayroll($month, null, null, null, $projectIds);
        $excluded = MonthlyPayrollExclusion::where('payroll_month', $month)->pluck('employee_id')->all();
        $nameToId = $projects->pluck('id', 'name');
        $rowsByProject = [];
        foreach ($projectIds as $id) {
            $rowsByProject[$id] = [];
        }
        foreach ($all as $row) {
            $projectId = $nameToId[$row['project_name'] ?? ''] ?? null;
            if (!$projectId) {
                continue;
            }
            $row['excluded_from_payroll'] = in_array($row['employee_id'], $excluded);
            $rowsByProject[$projectId][] = $row;
        }

        $monthDate = Carbon::parse($month)->firstOfMonth()->format('Y-m-d');
        $bundles = [];
        foreach ($projects as $project) {
            $approvals = PayrollApproval::where('project_id', $project->id)
                ->where('month', $monthDate)
                ->where('status', 'approved')
                ->get();
            $blocked = $approvals->contains(fn ($approval) => ($approval->scope ?? 'full') !== 'partial');
            $snapshots = PayrollEmployeeSnapshot::with('approval')
                ->whereIn('payroll_approval_id', $approvals->pluck('id'))
                ->get();
            $taken = $snapshots->pluck('employee_id')->map(fn ($id) => (int) $id)->all();
            $rows = $blocked ? [] : array_values(array_filter(
                $rowsByProject[$project->id] ?? [],
                fn ($row) => !in_array((int) $row['employee_id'], $taken, true)
            ));
            $approvedRows = $snapshots->map(function ($snapshot) {
                $approval = $snapshot->approval;
                $label = ($approval->scope ?? 'full') === 'partial'
                    ? 'دفعة ' . ($approval->batch_no ?? '')
                    : 'اعتماد كامل';
                $approvedAt = $approval?->approved_at ?? $approval?->created_at;

                return [
                    'employee_id' => $snapshot->employee_id,
                    'employee_name' => $snapshot->employee_name,
                    'department_name' => $snapshot->department_name,
                    'is_active' => (bool) $snapshot->is_active,
                    'currency' => $snapshot->currency ?: 'LYD',
                    'excluded_from_payroll' => (bool) $snapshot->excluded_from_payroll,
                    'actual_working_days' => $snapshot->attendance_days,
                    'absence_days' => $snapshot->absence_days,
                    'original_base_salary' => $snapshot->original_base_salary,
                    'base_salary' => $snapshot->base_salary,
                    'total_penalties' => $snapshot->total_penalties,
                    'total_advances' => $snapshot->total_advances,
                    'total_bonuses' => $snapshot->total_bonuses,
                    'total_allowances' => $snapshot->total_allowances,
                    'meal_allowance' => $snapshot->meal_allowance,
                    'meal_allowance_in_lyd' => $snapshot->meal_allowance_in_lyd,
                    'net_salary' => $snapshot->net_salary,
                    'batch_label' => $label,
                    'batch_date' => $approvedAt ? Carbon::parse($approvedAt)->format('Y-m-d') : null,
                    'job_number' => $snapshot->job_number ?? null,
                    'already_approved' => true,
                ];
            })->all();
            $jobIds = collect($rows)->pluck('employee_id')
                ->merge(collect($approvedRows)->pluck('employee_id'))
                ->unique()
                ->filter()
                ->all();
            $jobs = $jobIds === []
                ? collect()
                : Employee::whereIn('id', $jobIds)->pluck('job_number', 'id');
            $attachJob = function (array $row) use ($jobs) {
                $row['job_number'] = $jobs[$row['employee_id']] ?? ($row['job_number'] ?? null);

                return $row;
            };
            $rows = array_map($attachJob, $rows);
            $approvedRows = array_map($attachJob, $approvedRows);
            $card = $this->projectCard($project, $rows, $month);
            $bundles[] = [
                'project' => $project,
                'blocked' => $blocked,
                'approved_count' => count($taken),
                'approved_net' => (float) $approvals->sum('net_salary'),
                'rows' => $rows,
                'approved_rows' => $approvedRows,
                'departments' => collect($rows)->pluck('department_name')->filter()->unique()->sort()->values(),
                'lyd' => $card['lyd']['net_salary'],
                'usd' => $card['usd']['net_salary'],
                'meal_lyd' => $card['meal_allowance_usd_in_lyd'],
                'count' => $card['employee_count'],
                'remaining_count' => count($rows),
                'card' => $card,
            ];
        }

        return [$month, $bundles];
    }

    private function fullApprovedProjectIds(string $month): array
    {
        $monthDate = Carbon::parse($month)->firstOfMonth()->format('Y-m-d');

        return PayrollApproval::where('month', $monthDate)
            ->where('status', 'approved')
            ->where(function ($query) {
                $query->where('scope', 'full')->orWhereNull('scope');
            })
            ->pluck('project_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    private function projectCard($project, array $rows, string $month): array
    {
        $exchangeRate = $this->getExchangeRate($project->id, $month);
        $hasExchangeRate = !is_null($exchangeRate) && $exchangeRate > 0;
        $active = array_values(array_filter($rows, fn ($row) => !($row['excluded_from_payroll'] ?? false)));
        $card = [
            'project_name' => $project->name,
            'project_id' => $project->id,
            'exchange_rate' => $exchangeRate,
            'has_exchange_rate' => $hasExchangeRate,
            'lyd' => $this->emptyMoney(),
            'usd' => $this->emptyMoney(),
            'employee_count' => count($active),
            'excluded_count' => count($rows) - count($active),
            'meal_allowance_lyd' => 0,
            'meal_allowance_usd' => 0,
            'meal_allowance_usd_in_lyd' => 0,
            'currency_breakdown' => ['LYD' => 0, 'USD' => 0],
        ];

        foreach ($active as $data) {
            $currency = ($data['currency'] ?? 'LYD') === 'USD' ? 'USD' : 'LYD';
            $target = $currency === 'USD' ? 'usd' : 'lyd';
            $card['currency_breakdown'][$currency]++;
            $meal = MealAllowanceAmounts::fromRow($data);
            if ($meal['separate']) {
                $card['meal_allowance_lyd'] += $meal['lyd'];
                $card['meal_allowance_usd_in_lyd'] += $meal['lyd'];
            } elseif ($currency === 'LYD') {
                $card['meal_allowance_lyd'] += $meal['lyd'];
            } else {
                $card['meal_allowance_usd'] += $meal['usd'];
            }
            foreach (['base_salary', 'total_penalties', 'total_bonuses', 'total_allowances', 'total_advances', 'net_salary'] as $key) {
                $card[$target][$key] += (float) ($data[$key] ?? 0);
            }
        }

        $card['zero_salary'] = $card['employee_count'] > 0
            && $card['lyd']['net_salary'] == 0
            && $card['usd']['net_salary'] == 0
            && $card['meal_allowance_lyd'] == 0;

        return $card;
    }

    private function emptyMoney(): array
    {
        return [
            'base_salary' => 0,
            'total_penalties' => 0,
            'total_bonuses' => 0,
            'total_allowances' => 0,
            'total_advances' => 0,
            'net_salary' => 0,
        ];
    }

    private function moneySplit(array $rows): array
    {
        $split = ['lyd' => 0, 'usd' => 0, 'meal_lyd' => 0, 'count' => 0, 'remaining_count' => count($rows)];
        foreach ($rows as $row) {
            if ($row['excluded_from_payroll'] ?? false) {
                continue;
            }
            $meal = MealAllowanceAmounts::fromRow($row);
            $split['count']++;
            if (($row['currency'] ?? 'LYD') === 'USD') {
                $split['usd'] += (float) ($row['net_salary'] ?? 0);
                if ($meal['separate']) {
                    $split['meal_lyd'] += $meal['lyd'];
                }
            } else {
                $split['lyd'] += (float) ($row['net_salary'] ?? 0);
            }
        }

        return $split;
    }

    private function sumBundles(array $bundles): array
    {
        $grand = ['approved_net' => 0, 'remaining_count' => 0, 'lyd' => 0, 'usd' => 0, 'meal_lyd' => 0];
        foreach ($bundles as $bundle) {
            foreach ($grand as $key => $value) {
                $grand[$key] += $bundle[$key] ?? 0;
            }
        }

        return $grand;
    }

    public function storeBatch(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'month' => 'required|date_format:Y-m',
            'employee_ids' => 'required|array|min:1',
            'employee_ids.*' => 'integer',
            'notes' => 'nullable|string|max:1000',
        ]);

        $user = Auth::user();
        $projectId = (int) $request->project_id;
        $month = $request->month;
        $selectedIds = array_map('intval', $request->employee_ids);

        if (!$user->projects()->where('project_id', $projectId)->exists()) {
            return back()->withErrors('ليس لديك صلاحية على هذا المشروع');
        }

        $monthDate = Carbon::parse($month)->firstOfMonth()->format('Y-m-d');
        $existing = PayrollApproval::where('project_id', $projectId)
            ->where('month', $monthDate)
            ->where('status', 'approved')
            ->get();

        if ($existing->contains(fn ($approval) => ($approval->scope ?? 'full') !== 'partial')) {
            return back()->withErrors('المشروع معتمد بالكامل في هذا الشهر، ولا يمكن إضافة دفعة.');
        }

        $already = PayrollEmployeeSnapshot::where('month', $monthDate)
            ->whereIn('employee_id', $selectedIds)
            ->whereHas('approval', function ($query) use ($projectId) {
                $query->where('project_id', $projectId)->where('status', 'approved');
            })
            ->pluck('employee_name');

        if ($already->isNotEmpty()) {
            return back()->withErrors('هؤلاء الموظفون معتمدون بالفعل: ' . $already->implode('، '));
        }

        $payrollData = array_values(array_filter(
            $this->getPayrollDataForProject($projectId, $month),
            fn ($row) => in_array((int) $row['employee_id'], $selectedIds, true)
        ));

        if (count($payrollData) !== count(array_unique($selectedIds))) {
            return back()->withErrors('بعض الموظفين المختارين غير موجودين في مرتبات هذا المشروع لهذا الشهر.');
        }

        $batchNo = ((int) $existing->max('batch_no')) + 1;
        $exchangeRate = $this->getExchangeRate($projectId, $month);
        $hasExchangeRate = !is_null($exchangeRate) && $exchangeRate > 0;

        return $this->commitApproval(
            $user,
            $projectId,
            $monthDate,
            $payrollData,
            $request->notes,
            'partial',
            $batchNo,
            $exchangeRate,
            $hasExchangeRate
        );
    }
}