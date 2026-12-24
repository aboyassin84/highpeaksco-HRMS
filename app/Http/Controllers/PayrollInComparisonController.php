<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Payroll;
use App\Models\PayrollApproval;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\EmployeePenalty;
use App\Models\EmployeeBonus;
use App\Models\MonthlyPayrollExclusion;
use App\Models\ProjectExchangeRate;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PayrollInComparisonController extends Controller
{
    protected $payrollService;

    public function __construct(\App\Services\PayrollCalculationService $payrollService)
    {
        $this->payrollService = $payrollService;
    }

/**
 * جلب جميع الشهور المتاحة (معتمدة + غير معتمدة)
 */
private function getAllAvailableMonths($projectIds, $currentDate)
{
    if (empty($projectIds)) {
        return [];
    }

    if (!is_array($projectIds)) {
        $projectIds = [$projectIds];
    }

    $allMonths = [];
    
    try {
        $approvedMonths = PayrollApproval::whereIn('project_id', $projectIds)
            ->where('status', 'approved')
            ->where('month', '<=', $currentDate->format('Y-m-d'))
            ->orderBy('month', 'desc')
            ->pluck('month')
            ->map(function ($date) {
                return Carbon::parse($date)->format('Y-m');
            })
            ->toArray();
        
        $payrollMonths = Payroll::whereHas('employee', function ($query) use ($projectIds) {
                $query->whereIn('project_id', $projectIds);
            })
            ->where('status', 'finalized')
            ->where('month', '<=', $currentDate->format('Y-m'))
            ->orderBy('month', 'desc')
            ->distinct()
            ->pluck('month')
            ->toArray();
        
        $attendanceMonths = Attendance::whereHas('employee', function ($query) use ($projectIds) {
                $query->whereIn('project_id', $projectIds);
            })
            ->where('date', '<=', $currentDate->format('Y-m-d'))
            ->orderBy('date', 'desc')
            ->get()
            ->map(function ($attendance) {
                return Carbon::parse($attendance->date)->format('Y-m');
            })
            ->unique()
            ->toArray();
        
    } catch (\Exception $e) {
        return [];
    }
    
    $allMonths = array_unique(array_merge(
        $approvedMonths ?? [],
        $payrollMonths ?? [],
        $attendanceMonths ?? []
    ));
    
    $allMonths = array_filter($allMonths);
    rsort($allMonths);
    
    return $allMonths;
}

/**
 * جلب الشهور المتاحة (آخر 4 شهور)
 */
private function getAvailableMonths($projectIds, $currentMonth, $limit = 4)
{
    if (empty($projectIds)) {
        return [];
    }
    
    if (!is_array($projectIds)) {
        $projectIds = [$projectIds];
    }
    
    try {
        $currentDate = Carbon::parse($currentMonth . '-01');
        $allMonths = $this->getAllAvailableMonths($projectIds, $currentDate);
        $limitedMonths = array_slice($allMonths, 0, $limit);
        
        $result = [];
        foreach ($limitedMonths as $month) {
            try {
                $isApproved = $this->isMonthApproved($projectIds, $month);
                $result[] = [
                    'month' => $month,
                    'type' => $isApproved ? 'approved' : 'unapproved',
                    'label' => Carbon::parse($month)->format('F Y') . ($isApproved ? ' ✅' : ' ⏳')
                ];
            } catch (\Exception $e) {
                continue;
            }
        }
        
        return $result;
        
    } catch (\Exception $e) {
        return [];
    }
}

    /**
     * جلب سعر الصرف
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
     * التحقق من أن الشهر معتمد
     */
    private function isMonthApproved($projectIds, $month)
    {
        if (!is_array($projectIds)) {
            $projectIds = [$projectIds];
        }

        try {
            $existsInApproval = PayrollApproval::whereIn('project_id', $projectIds)
                ->where('month', Carbon::parse($month)->firstOfMonth()->format('Y-m-d'))
                ->where('status', 'approved')
                ->exists();
            
            if ($existsInApproval) {
                return true;
            }
            
            $existsInPayroll = Payroll::where('month', $month)
                ->where('status', 'finalized')
                ->whereHas('employee', function ($query) use ($projectIds) {
                    $query->whereIn('project_id', $projectIds);
                })
                ->exists();
            
            return $existsInPayroll;
            
        } catch (\Exception $e) {
            Log::error('❌ خطأ في isMonthApproved: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * جلب بيانات الشهر (معتمد أو غير معتمد)
     */
    private function getMonthlyComparisonData($projectId, $month)
    {
        Log::info('🔍 بدء getMonthlyComparisonData', [
            'project_id' => $projectId,
            'month' => $month
        ]);

        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = now()->format('Y-m');
        }

        try {
            // التحقق من أن الشهر هو الشهر الحالي
            $currentMonth = now()->format('Y-m');
            $isCurrentMonth = ($month === $currentMonth);
            
            // التحقق من أن الشهر معتمد من جدول الاعتمادات
            $approvedApproval = PayrollApproval::where('project_id', $projectId)
                ->where('month', Carbon::parse($month)->firstOfMonth()->format('Y-m-d'))
                ->where('status', 'approved')
                ->first();

            if ($approvedApproval) {
                Log::info('✅ تم العثور على اعتماد للشهر');
                return $this->getDataFromApproval($approvedApproval);
            }

            // التحقق من أن الشهر معتمد من جدول الرواتب
            $isFinalized = Payroll::where('month', $month)
                ->whereHas('employee', function ($query) use ($projectId) {
                    $query->where('project_id', $projectId);
                })
                ->where('status', 'finalized')
                ->exists();

            if ($isFinalized) {
                Log::info('✅ تم العثور على رواتب معتمدة للشهر');
                return $this->getDataFromPayroll($projectId, $month);
            }

            // إذا كان الشهر الحالي وغير معتمد، استخدم الدالة الخاصة بالشهر الكامل
            if ($isCurrentMonth) {
                Log::info('🔄 الشهر الحالي غير معتمد، جلب بيانات الشهر كاملاً (30 يوم)');
                return $this->getUnfinalizedMonthlyDataFull($projectId, $month);
            }

            // الشهر غير معتمد وليس الشهر الحالي
            Log::info('🔄 الشهر غير معتمد، جلب بيانات عادية');
            return $this->getUnfinalizedMonthlyData($projectId, $month);
            
        } catch (\Exception $e) {
            Log::error('❌ خطأ في getMonthlyComparisonData: ' . $e->getMessage());
            return $this->getEmptyData($projectId, $month);
        }
    }

    /**
     * جلب بيانات الشهر من الاعتماد
     */
    private function getDataFromApproval($approval)
    {
        $snapshots = $approval->snapshots()
            ->where('excluded_from_payroll', false)
            ->get();

        $lydCount = 0;
        $usdCount = 0;
        $lydTotal = 0;
        $usdTotal = 0;
        $totalEmployees = 0;
        $endServiceBonuses = 0;

        foreach ($snapshots as $snapshot) {
            $totalEmployees++;
            
            $currency = $snapshot->currency ?? 'LYD';
            $netSalary = $snapshot->net_salary ?? 0;

            if ($currency === 'USD') {
                $usdCount++;
                $usdTotal += $netSalary;
            } else {
                $lydCount++;
                $lydTotal += $netSalary;
            }

            $bonusDetails = [];
            if (isset($snapshot->bonuses_details)) {
                if (is_string($snapshot->bonuses_details)) {
                    $bonusDetails = json_decode($snapshot->bonuses_details, true);
                    if (!is_array($bonusDetails)) {
                        $bonusDetails = [];
                    }
                } elseif (is_array($snapshot->bonuses_details)) {
                    $bonusDetails = $snapshot->bonuses_details;
                }
            }

            foreach ($bonusDetails as $bonus) {
                if (isset($bonus['type']) && $bonus['type'] === 'end_service') {
                    $endServiceBonuses += $bonus['amount'] ?? 0;
                }
            }
        }

        $endServiceFromTable = EmployeeBonus::whereHas('employee', function ($query) use ($approval) {
                $query->where('project_id', $approval->project_id);
            })
            ->whereYear('applied_date', Carbon::parse($approval->month)->year)
            ->whereMonth('applied_date', Carbon::parse($approval->month)->month)
            ->where('bonus_type', 'end_service')
            ->sum('amount');

        $endServiceBonuses = max($endServiceBonuses, $endServiceFromTable);

        return [
            'is_finalized' => true,
            'month' => Carbon::parse($approval->month)->format('Y-m'),
            'project_id' => $approval->project_id,
            'project_name' => optional($approval->project)->name ?? 'غير محدد',
            'total_employees' => $totalEmployees,
            'lyd_count' => $lydCount,
            'usd_count' => $usdCount,
            'lyd_total' => $lydTotal,
            'usd_total' => $usdTotal,
            'end_service_bonuses' => $endServiceBonuses,
            'total_net' => $lydTotal + $usdTotal,
            'approval_id' => $approval->id,
            'snapshots' => $snapshots,
            'exchange_rate' => $approval->exchange_rate,
            'calculated_for_full_month' => false,
            'total_days' => 0,
        ];
    }

    /**
     * جلب بيانات الشهر من جدول الرواتب (معتمد)
     */
    private function getDataFromPayroll($projectId, $month)
    {
        $payrolls = Payroll::where('month', $month)
            ->whereHas('employee', function ($query) use ($projectId) {
                $query->where('project_id', $projectId);
            })
            ->where('status', 'finalized')
            ->get();

        $lydCount = 0;
        $usdCount = 0;
        $lydTotal = 0;
        $usdTotal = 0;
        $totalEmployees = 0;
        $endServiceBonuses = 0;

        foreach ($payrolls as $payroll) {
            $totalEmployees++;
            
            $currency = $payroll->currency ?? 'LYD';
            $netSalary = $payroll->net_salary ?? 0;

            if ($currency === 'USD') {
                $usdCount++;
                $usdTotal += $netSalary;
            } else {
                $lydCount++;
                $lydTotal += $netSalary;
            }
        }

        return [
            'is_finalized' => true,
            'month' => $month,
            'project_id' => $projectId,
            'project_name' => optional(Project::find($projectId))->name ?? 'غير محدد',
            'total_employees' => $totalEmployees,
            'lyd_count' => $lydCount,
            'usd_count' => $usdCount,
            'lyd_total' => $lydTotal,
            'usd_total' => $usdTotal,
            'end_service_bonuses' => 0,
            'total_net' => $lydTotal + $usdTotal,
            'approval_id' => null,
            'snapshots' => $payrolls,
            'exchange_rate' => $this->getExchangeRate($projectId, $month),
            'calculated_for_full_month' => false,
            'total_days' => 0,
        ];
    }

    /**
     * جلب بيانات الشهر غير المعتمد
     */
    private function getUnfinalizedMonthlyData($projectId, $month)
    {
        Log::info('📊 جلب بيانات شهر غير معتمد:', [
            'project_id' => $projectId,
            'month' => $month
        ]);

        try {
            $payrollData = $this->payrollService->calculatePayroll(
                $month,
                null,
                null,
                null,
                [$projectId]
            );

            if (empty($payrollData)) {
                Log::warning('⚠️ لا توجد بيانات من PayrollCalculationService');
                return $this->getEmptyData($projectId, $month);
            }

            $project = Project::find($projectId);
            $projectName = $project ? $project->name : null;

            $filteredData = array_filter($payrollData, function($data) use ($projectName) {
                $employeeProjectName = $data['project_name'] ?? '';
                return $employeeProjectName === $projectName;
            });

            $lydCount = 0;
            $usdCount = 0;
            $lydTotal = 0;
            $usdTotal = 0;
            $totalEmployees = 0;
            $endServiceBonuses = 0;

            foreach ($filteredData as $data) {
                if (isset($data['excluded_from_payroll']) && $data['excluded_from_payroll'] === true) {
                    continue;
                }

                $attendanceDays = $data['actual_working_days'] ?? 0;
                if ($attendanceDays == 0) {
                    continue;
                }

                $totalEmployees++;
                $currency = $data['currency'] ?? 'LYD';
                $netSalary = $data['net_salary'] ?? 0;

                if ($currency === 'USD') {
                    $usdCount++;
                    $usdTotal += $netSalary;
                } else {
                    $lydCount++;
                    $lydTotal += $netSalary;
                }

                $bonusDetails = $data['bonuses_details'] ?? [];
                foreach ($bonusDetails as $bonus) {
                    if (isset($bonus['type']) && $bonus['type'] === 'end_service') {
                        $endServiceBonuses += $bonus['amount'] ?? 0;
                    }
                }
            }

            return [
                'is_finalized' => false,
                'month' => $month,
                'project_id' => $projectId,
                'project_name' => $projectName ?? 'غير محدد',
                'total_employees' => $totalEmployees,
                'lyd_count' => $lydCount,
                'usd_count' => $usdCount,
                'lyd_total' => $lydTotal,
                'usd_total' => $usdTotal,
                'end_service_bonuses' => $endServiceBonuses,
                'total_net' => $lydTotal + $usdTotal,
                'approval_id' => null,
                'snapshots' => $filteredData,
                'exchange_rate' => $this->getExchangeRate($projectId, $month),
                'calculated_for_full_month' => false,
                'total_days' => 0,
            ];
            
        } catch (\Exception $e) {
            Log::error('❌ خطأ في getUnfinalizedMonthlyData: ' . $e->getMessage());
            return $this->getEmptyData($projectId, $month);
        }
    }

    /**
     * جلب بيانات الشهر غير المعتمد مع حساب الشهر كاملاً (30 يوم)
     */
    private function getUnfinalizedMonthlyDataFull($projectId, $month)
    {
        Log::info('📊 جلب بيانات شهر غير معتمد (كامل):', [
            'project_id' => $projectId,
            'month' => $month
        ]);

        try {
            $payrollData = $this->payrollService->calculatePayroll(
                $month,
                null,
                null,
                null,
                [$projectId]
            );

            if (empty($payrollData)) {
                Log::warning('⚠️ لا توجد بيانات من PayrollCalculationService');
                return $this->getEmptyData($projectId, $month);
            }

            $project = Project::find($projectId);
            $projectName = $project ? $project->name : null;

            $filteredData = array_filter($payrollData, function($data) use ($projectName) {
                $employeeProjectName = $data['project_name'] ?? '';
                return $employeeProjectName === $projectName;
            });

            $lydCount = 0;
            $usdCount = 0;
            $lydTotal = 0;
            $usdTotal = 0;
            $totalEmployees = 0;
            $endServiceBonuses = 0;

            $totalDaysInMonth = 30;

            foreach ($filteredData as $data) {
                if (isset($data['excluded_from_payroll']) && $data['excluded_from_payroll'] === true) {
                    continue;
                }

                $actualDays = $data['actual_working_days'] ?? 0;
                $netSalary = $data['net_salary'] ?? 0;
                
                if ($actualDays > 0 && $netSalary > 0) {
                    $dailySalary = $netSalary / $actualDays;
                    $netSalary = $dailySalary * $totalDaysInMonth;
                    
                    Log::info('💰 تعديل الراتب:', [
                        'actual_days' => $actualDays,
                        'original_net' => $data['net_salary'] ?? 0,
                        'daily_salary' => $dailySalary,
                        'full_month_salary' => $netSalary,
                    ]);
                } else {
                    $netSalary = 0;
                }

                if ($netSalary == 0) {
                    continue;
                }

                $totalEmployees++;
                $currency = $data['currency'] ?? 'LYD';

                if ($currency === 'USD') {
                    $usdCount++;
                    $usdTotal += $netSalary;
                } else {
                    $lydCount++;
                    $lydTotal += $netSalary;
                }

                $bonusDetails = $data['bonuses_details'] ?? [];
                foreach ($bonusDetails as $bonus) {
                    if (isset($bonus['type']) && $bonus['type'] === 'end_service') {
                        $endServiceBonuses += $bonus['amount'] ?? 0;
                    }
                }
            }

            return [
                'is_finalized' => false,
                'month' => $month,
                'project_id' => $projectId,
                'project_name' => $projectName ?? 'غير محدد',
                'total_employees' => $totalEmployees,
                'lyd_count' => $lydCount,
                'usd_count' => $usdCount,
                'lyd_total' => $lydTotal,
                'usd_total' => $usdTotal,
                'end_service_bonuses' => $endServiceBonuses,
                'total_net' => $lydTotal + $usdTotal,
                'approval_id' => null,
                'snapshots' => $filteredData,
                'exchange_rate' => $this->getExchangeRate($projectId, $month),
                'calculated_for_full_month' => true,
                'total_days' => $totalDaysInMonth,
            ];
            
        } catch (\Exception $e) {
            Log::error('❌ خطأ في getUnfinalizedMonthlyDataFull: ' . $e->getMessage());
            return $this->getEmptyData($projectId, $month);
        }
    }

    /**
     * إرجاع بيانات فارغة للشهر
     */
    private function getEmptyData($projectId, $month)
    {
        return [
            'is_finalized' => false,
            'month' => $month,
            'project_id' => $projectId,
            'project_name' => 'لا توجد بيانات',
            'total_employees' => 0,
            'lyd_count' => 0,
            'usd_count' => 0,
            'lyd_total' => 0,
            'usd_total' => 0,
            'end_service_bonuses' => 0,
            'total_net' => 0,
            'approval_id' => null,
            'snapshots' => [],
            'exchange_rate' => $this->getExchangeRate($projectId, $month),
            'calculated_for_full_month' => false,
            'total_days' => 0,
        ];
    }

    /**
     * جمع بيانات جميع المشاريع المختارة لشهر معين
     */
    private function getCombinedMonthlyData($projectIds, $month)
    {
        if (!is_array($projectIds)) {
            $projectIds = [$projectIds];
        }

        Log::info('🔍 جمع بيانات المشاريع:', [
            'project_ids' => $projectIds,
            'month' => $month
        ]);

        $combinedData = [
            'is_finalized' => false,
            'month' => $month,
            'project_id' => implode(',', $projectIds),
            'project_name' => 'مشاريع متعددة',
            'total_employees' => 0,
            'lyd_count' => 0,
            'usd_count' => 0,
            'lyd_total' => 0,
            'usd_total' => 0,
            'end_service_bonuses' => 0,
            'total_net' => 0,
            'approval_id' => null,
            'snapshots' => [],
            'exchange_rate' => null,
            'calculated_for_full_month' => false,
            'total_days' => 0,
        ];

        $allSnapshots = [];

        foreach ($projectIds as $projectId) {
            try {
                $projectData = $this->getMonthlyComparisonData($projectId, $month);
                
                if ($projectData && is_array($projectData)) {
                    $combinedData['total_employees'] += $projectData['total_employees'] ?? 0;
                    $combinedData['lyd_count'] += $projectData['lyd_count'] ?? 0;
                    $combinedData['usd_count'] += $projectData['usd_count'] ?? 0;
                    $combinedData['lyd_total'] += $projectData['lyd_total'] ?? 0;
                    $combinedData['usd_total'] += $projectData['usd_total'] ?? 0;
                    $combinedData['end_service_bonuses'] += $projectData['end_service_bonuses'] ?? 0;
                    $combinedData['total_net'] += $projectData['total_net'] ?? 0;
                    
                    if ($projectData['is_finalized'] ?? false) {
                        $combinedData['is_finalized'] = true;
                        $combinedData['approval_id'] = $projectData['approval_id'] ?? null;
                    }
                    
                    if ($projectData['calculated_for_full_month'] ?? false) {
                        $combinedData['calculated_for_full_month'] = true;
                        $combinedData['total_days'] = $projectData['total_days'] ?? 30;
                    }
                    
                    if (isset($projectData['snapshots']) && is_array($projectData['snapshots'])) {
                        $allSnapshots = array_merge($allSnapshots, $projectData['snapshots']);
                    }
                }
                
            } catch (\Exception $e) {
                Log::error('❌ خطأ في جلب بيانات المشروع ' . $projectId . ': ' . $e->getMessage());
            }
        }

        $combinedData['snapshots'] = $allSnapshots;
        
        Log::info('✅ البيانات المجمعة:', [
            'total_employees' => $combinedData['total_employees'],
            'lyd_total' => $combinedData['lyd_total'],
            'usd_total' => $combinedData['usd_total'],
        ]);

        return $combinedData;
    }

    /**
     * حساب الملخص
     */
    private function calculateSummary($comparisonData)
    {
        if (empty($comparisonData)) {
            return null;
        }

        $summary = [
            'total_employees' => [],
            'lyd_totals' => [],
            'usd_totals' => [],
            'total_net_totals' => [],
            'lyd_counts' => [],
            'usd_counts' => [],
            'approved_months' => 0,
            'unapproved_months' => 0,
            'best_month' => null,
            'worst_month' => null,
            'average_net' => 0,
            'trend' => 'stable',
            'trend_percent' => '0%',
            'total_lyd_sum' => 0,
            'total_usd_sum' => 0,
        ];

        $maxNet = -1;
        $minNet = PHP_INT_MAX;
        $bestMonth = null;
        $worstMonth = null;
        $totalNetSum = 0;

        $sortedData = $comparisonData;
        usort($sortedData, function($a, $b) {
            return strtotime($a['month']) - strtotime($b['month']);
        });

        foreach ($comparisonData as $data) {
            $monthLabel = $this->getArabicMonth(Carbon::parse($data['month'])->format('F')) . ' ' . Carbon::parse($data['month'])->format('Y');
            $netTotal = ($data['lyd_total'] ?? 0) + ($data['usd_total'] ?? 0);
            
            $summary['total_employees'][$monthLabel] = $data['total_employees'] ?? 0;
            $summary['lyd_totals'][$monthLabel] = $data['lyd_total'] ?? 0;
            $summary['usd_totals'][$monthLabel] = $data['usd_total'] ?? 0;
            $summary['total_net_totals'][$monthLabel] = $netTotal;
            $summary['lyd_counts'][$monthLabel] = $data['lyd_count'] ?? 0;
            $summary['usd_counts'][$monthLabel] = $data['usd_count'] ?? 0;

            $summary['total_lyd_sum'] += $data['lyd_total'] ?? 0;
            $summary['total_usd_sum'] += $data['usd_total'] ?? 0;

            if ($data['is_finalized']) {
                $summary['approved_months']++;
            } else {
                $summary['unapproved_months']++;
            }

            $totalNetSum += $netTotal;

            if ($netTotal < $minNet && $netTotal > 0) {
                $minNet = $netTotal;
                $bestMonth = $monthLabel;
            }
            
            if ($netTotal > $maxNet) {
                $maxNet = $netTotal;
                $worstMonth = $monthLabel;
            }
        }

        $summary['best_month'] = $bestMonth;
        $summary['worst_month'] = $worstMonth;
        $summary['average_net'] = count($comparisonData) > 0 ? $totalNetSum / count($comparisonData) : 0;

        $trendValues = [];
        foreach ($sortedData as $data) {
            $trendValues[] = ($data['lyd_total'] ?? 0) + ($data['usd_total'] ?? 0);
        }
        
        if (count($trendValues) >= 2) {
            $firstValue = $trendValues[0];
            $lastValue = end($trendValues);
            
            $changePercent = 0;
            if ($firstValue > 0) {
                $changePercent = (($lastValue - $firstValue) / $firstValue) * 100;
            }
            
            if ($changePercent > 5) {
                $summary['trend'] = 'up_bad';
                $summary['trend_percent'] = '+' . number_format($changePercent, 1) . '%';
            } elseif ($changePercent < -5) {
                $summary['trend'] = 'down_good';
                $summary['trend_percent'] = number_format($changePercent, 1) . '%';
            } else {
                $summary['trend'] = 'stable';
                $summary['trend_percent'] = '0%';
            }
        } else {
            $summary['trend_percent'] = '0%';
        }

        return $summary;
    }

    /**
     * تحويل اسم الشهر إلى العربية
     */
    private function getArabicMonth($month)
    {
        $months = [
            'January' => 'يناير',
            'February' => 'فبراير',
            'March' => 'مارس',
            'April' => 'أبريل',
            'May' => 'مايو',
            'June' => 'يونيو',
            'July' => 'يوليو',
            'August' => 'أغسطس',
            'September' => 'سبتمبر',
            'October' => 'أكتوبر',
            'November' => 'نوفمبر',
            'December' => 'ديسمبر',
        ];
        
        return $months[$month] ?? $month;
    }

    /**
     * تنسيق عرض الشهر بالعربية
     */
    private function formatMonthArabic($month)
    {
        $monthNames = [
            'January' => 'يناير', 'February' => 'فبراير', 'March' => 'مارس',
            'April' => 'أبريل', 'May' => 'مايو', 'June' => 'يونيو',
            'July' => 'يوليو', 'August' => 'أغسطس', 'September' => 'سبتمبر',
            'October' => 'أكتوبر', 'November' => 'نوفمبر', 'December' => 'ديسمبر',
        ];
        
        $monthName = Carbon::parse($month)->format('F');
        $monthArabic = $monthNames[$monthName] ?? $monthName;
        $monthYear = Carbon::parse($month)->format('Y');
        
        return $monthArabic . ' ' . $monthYear;
    }

    /**
     * الصفحة الرئيسية - مقارنة بين شهرين محددين
     */
    public function index(Request $request)
    {
        try {
            Log::info('🚀 بدء index - مقارنة شهرين');
            
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $userProjectIds = $user->projects()->pluck('project_id')->toArray();

            if (empty($userProjectIds)) {
                return view('payroll-comparison.four-months', [
                    'projects' => collect([]),
                    'selectedProjectIds' => [],
                    'comparisonData' => [],
                    'months' => [],
                    'availableMonths' => [],
                    'summary' => null,
                    'month1' => now()->subMonth()->format('Y-m'),
                    'month2' => now()->format('Y-m'),
                    'projectNames' => null,
                ])->with('error', 'غير مصرح لك بالوصول لأنك غير مرتبط بأي مشاريع');
            }

            // الحصول على المشاريع المحددة
            $selectedProjectIds = $request->query('project_ids', []);
            
            if (!is_array($selectedProjectIds)) {
                $selectedProjectIds = [$selectedProjectIds];
            }
            
            $selectedProjectIds = array_intersect($selectedProjectIds, $userProjectIds);
            
            if (empty($selectedProjectIds)) {
                $selectedProjectIds = $userProjectIds;
            }

            // ✅ الحصول على الشهرين المحددين
            $month1 = $request->query('month1', now()->subMonth()->format('Y-m'));
            $month2 = $request->query('month2', now()->format('Y-m'));

            // ✅ ترتيب الشهرين
            $months = [$month1, $month2];
            sort($months);
            $month1 = $months[0];
            $month2 = $months[1];

            $projects = Project::whereIn('id', $userProjectIds)->orderBy('name')->get();

            // ✅ جلب البيانات للشهرين فقط
            $availableMonths = [];
            $comparisonData = [];
            
            // معالجة الشهر الأول
            try {
                $data = $this->getCombinedMonthlyData($selectedProjectIds, $month1);
                if ($data && is_array($data)) {
                    $isApproved = $this->isMonthApproved($selectedProjectIds, $month1);
                    $data['type'] = $isApproved ? 'approved' : 'unapproved';
                    $data['label'] = Carbon::parse($month1)->format('F Y') . ($isApproved ? ' ✅' : ' ⏳');
                    $comparisonData[] = $data;
                    $availableMonths[] = [
                        'month' => $month1,
                        'type' => $isApproved ? 'approved' : 'unapproved',
                        'label' => Carbon::parse($month1)->format('F Y') . ($isApproved ? ' ✅' : ' ⏳')
                    ];
                }
            } catch (\Exception $e) {
                Log::error('❌ خطأ في معالجة الشهر ' . $month1 . ': ' . $e->getMessage());
            }

            // معالجة الشهر الثاني
            try {
                $data = $this->getCombinedMonthlyData($selectedProjectIds, $month2);
                if ($data && is_array($data)) {
                    $isApproved = $this->isMonthApproved($selectedProjectIds, $month2);
                    $data['type'] = $isApproved ? 'approved' : 'unapproved';
                    $data['label'] = Carbon::parse($month2)->format('F Y') . ($isApproved ? ' ✅' : ' ⏳');
                    $comparisonData[] = $data;
                    $availableMonths[] = [
                        'month' => $month2,
                        'type' => $isApproved ? 'approved' : 'unapproved',
                        'label' => Carbon::parse($month2)->format('F Y') . ($isApproved ? ' ✅' : ' ⏳')
                    ];
                }
            } catch (\Exception $e) {
                Log::error('❌ خطأ في معالجة الشهر ' . $month2 . ': ' . $e->getMessage());
            }

            // ترتيب البيانات حسب الشهر
            usort($comparisonData, function($a, $b) {
                return strtotime($a['month']) - strtotime($b['month']);
            });

            $summary = $this->calculateSummary($comparisonData);
            
            $projectNames = Project::whereIn('id', $selectedProjectIds)->pluck('name')->implode('، ');

            return view('payroll-comparison.four-months', compact(
                'projects',
                'selectedProjectIds',
                'comparisonData',
                'months',
                'availableMonths',
                'summary',
                'month1',
                'month2',
                'projectNames'
            ));
            
        } catch (\Exception $e) {
            Log::error('❌ خطأ في index: ' . $e->getMessage());
            Log::error('❌ Trace: ' . $e->getTraceAsString());
            
            return view('payroll-comparison.four-months', [
                'projects' => collect([]),
                'selectedProjectIds' => [],
                'comparisonData' => [],
                'months' => [],
                'availableMonths' => [],
                'summary' => null,
                'month1' => now()->subMonth()->format('Y-m'),
                'month2' => now()->format('Y-m'),
                'projectNames' => null,
            ])->with('error', 'حدث خطأ في تحميل البيانات: ' . $e->getMessage());
        }
    }

    /**
     * طباعة التقرير
     */
    public function printReport(Request $request)
    {
        try {
            $user = Auth::user();
            $userProjectIds = $user->projects()->pluck('project_id')->toArray();

            if (empty($userProjectIds)) {
                return back()->with('error', 'لا توجد مشاريع متاحة');
            }

            $selectedProjectIds = $request->query('project_ids', []);
            
            if (!is_array($selectedProjectIds)) {
                $selectedProjectIds = [$selectedProjectIds];
            }
            
            $selectedProjectIds = array_intersect($selectedProjectIds, $userProjectIds);
            
            if (empty($selectedProjectIds)) {
                $selectedProjectIds = $userProjectIds;
            }
            
            $month1 = $request->query('month1', now()->subMonth()->format('Y-m'));
            $month2 = $request->query('month2', now()->format('Y-m'));

            $months = [$month1, $month2];
            sort($months);
            $month1 = $months[0];
            $month2 = $months[1];

            $comparisonData = [];
            
            // معالجة الشهر الأول
            try {
                $data = $this->getCombinedMonthlyData($selectedProjectIds, $month1);
                if ($data && is_array($data)) {
                    $isApproved = $this->isMonthApproved($selectedProjectIds, $month1);
                    $data['type'] = $isApproved ? 'approved' : 'unapproved';
                    $data['label'] = Carbon::parse($month1)->format('F Y') . ($isApproved ? ' ✅' : ' ⏳');
                    $comparisonData[] = $data;
                }
            } catch (\Exception $e) {
                Log::error('❌ خطأ في معالجة الشهر ' . $month1 . ': ' . $e->getMessage());
            }

            // معالجة الشهر الثاني
            try {
                $data = $this->getCombinedMonthlyData($selectedProjectIds, $month2);
                if ($data && is_array($data)) {
                    $isApproved = $this->isMonthApproved($selectedProjectIds, $month2);
                    $data['type'] = $isApproved ? 'approved' : 'unapproved';
                    $data['label'] = Carbon::parse($month2)->format('F Y') . ($isApproved ? ' ✅' : ' ⏳');
                    $comparisonData[] = $data;
                }
            } catch (\Exception $e) {
                Log::error('❌ خطأ في معالجة الشهر ' . $month2 . ': ' . $e->getMessage());
            }

            usort($comparisonData, function($a, $b) {
                return strtotime($a['month']) - strtotime($b['month']);
            });

            $summary = $this->calculateSummary($comparisonData);
            
            $projectNames = Project::whereIn('id', $selectedProjectIds)->pluck('name')->implode('، ');

            return view('payroll-comparison.print', compact(
                'comparisonData',
                'summary',
                'projectNames',
                'month1',
                'month2'
            ));
            
        } catch (\Exception $e) {
            Log::error('❌ خطأ في طباعة التقرير: ' . $e->getMessage());
            return back()->with('error', 'حدث خطأ في طباعة التقرير: ' . $e->getMessage());
        }
    }
}