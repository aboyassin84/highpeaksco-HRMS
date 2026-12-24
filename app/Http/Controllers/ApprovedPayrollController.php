<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\PayrollApproval;
use App\Models\PayrollEmployeeSnapshot;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ApprovedPayrollController extends Controller
{
    /**
     * الصفحة 1: اختيار الشهر والمشاريع المعتمدة
     */
    public function select(Request $request)
    {
        $user = Auth::user();
        $userProjectIds = $user->projects()->pluck('project_id')->toArray();
        
        // جلب الأشهر المعتمدة
        $approvedMonths = PayrollApproval::whereIn('project_id', $userProjectIds)
            ->where('status', 'approved')
            ->select('month')
            ->distinct()
            ->orderBy('month', 'desc')
            ->pluck('month');
        
        $monthsForDisplay = $approvedMonths->map(function ($month) {
            return [
                'value' => $month,
                'display' => Carbon::parse($month)->translatedFormat('F Y')
            ];
        });
        
        $selectedMonth = $request->get('month', $approvedMonths->first());
        
        // جلب المشاريع المعتمدة في الشهر المختار
        $approvedProjects = [];
        
        if ($selectedMonth) {
            $approvedProjectIds = PayrollApproval::whereIn('project_id', $userProjectIds)
                ->where('month', $selectedMonth)
                ->where('status', 'approved')
                ->pluck('project_id')
                ->toArray();
            
            $projects = Project::whereIn('id', $approvedProjectIds)
                ->orderBy('name')
                ->get();
            
            foreach ($projects as $project) {
                $approval = PayrollApproval::where('project_id', $project->id)
                    ->where('month', $selectedMonth)
                    ->where('status', 'approved')
                    ->first();
                
                if ($approval) {
                    $approvedProjects[] = [
                        'id' => $project->id,
                        'name' => $project->name,
                        'code' => $project->code,
                        'approval_id' => $approval->id,
                        'employee_count' => $approval->employee_count,
                        'net_salary' => $approval->net_salary
                    ];
                }
            }
        }
        
        return view('approved-payroll.select', compact(
            'monthsForDisplay',
            'selectedMonth',
            'approvedProjects'
        ));
    }
    
    public function summary(Request $request)
    {
        $user = Auth::user();
        $userProjectIds = $user->projects()->pluck('project_id')->toArray();
        
        // جلب البيانات من الـRequest أو الجلسة
        $month = $request->input('month') ?? session('approved_month');
        $selectedProjectIds = $request->input('projects') ?? session('selected_projects');
        
        // إذا ما زالت فارغة، ارجع للاختيار
        if (!$month || empty($selectedProjectIds)) {
            return redirect()->route('approved.payroll.select')
                ->withErrors('يرجى اختيار المشاريع أولاً!');
        }
        
        // تخزين في الجلسة للمستقبل
        session([
            'approved_month' => $month,
            'selected_projects' => $selectedProjectIds
        ]);
        
        // جلب الاعتمادات المختارة
        $approvals = PayrollApproval::with(['project', 'snapshots'])
            ->whereIn('project_id', $selectedProjectIds)
            ->whereIn('project_id', $userProjectIds)
            ->where('month', $month)
            ->where('status', 'approved')
            ->orderBy('project_id')
            ->get();
        
        if ($approvals->isEmpty()) {
            return redirect()->route('approved.payroll.select')
                ->withErrors('لم يتم العثور على المشاريع المختارة!');
        }
        
        // تحليل بيانات كل اعتماد
        foreach ($approvals as $approval) {
            $this->parseApprovalData($approval);
        }
        
        // حساب الإجماليات الكاملة
        $summaryData = $this->calculateCompleteSummary($approvals);
        
        // إعداد المتغيرات المطلوبة للعرض
        $projectTotals = $this->prepareProjectTotals($summaryData);
        
        // حساب الإجماليات النهائية
        $totals = $this->calculateFinalTotals($summaryData);
        
        return view('approved-payroll.summary', array_merge(
            compact('approvals', 'month', 'summaryData'),
            [
                'projectTotals' => $projectTotals,
                'totalUnconvertedLYD' => $totals['total_lyd_net'],
                'totalConvertedLYD' => $totals['total_usd_converted_net'],
                'totalUnconvertedUSD' => $totals['total_usd_unconverted']
            ]
        ));
    }

    /**
     * إعداد بيانات المشاريع للعرض
     */
    private function prepareProjectTotals($summaryData)
    {
        $projectTotals = [];
        
        foreach ($summaryData['projects'] as $projectId => $project) {
            $projectTotals[$projectId] = [
                'project_name' => $project['name'],
                'employee_count' => $project['employee_count'],
                'excluded_count' => $project['excluded_count'],
                'currency_breakdown' => [
                    'LYD' => $project['lyd_net'],
                    'USD' => $project['usd_net']
                ],
                'has_exchange_rate' => $project['has_exchange_rate'],
                'exchange_rate' => $project['exchange_rate'],
                'lyd' => [
                    'base_salary' => $project['lyd_base'],
                    'total_penalties' => $project['lyd_penalties'],
                    'total_bonuses' => $project['lyd_bonuses'],
                    'total_allowances' => $project['lyd_allowances'],
                    'total_advances' => $project['lyd_advances'],
                    'total_meals' => $project['lyd_meals'] ?? 0,
                    'net_salary' => $project['lyd_net']
                ],
                'usd' => [
                    'base_salary' => $project['usd_base'],
                    'total_penalties' => $project['usd_penalties'],
                    'total_bonuses' => $project['usd_bonuses'],
                    'total_allowances' => $project['usd_allowances'],
                    'total_advances' => $project['usd_advances'],
                    'total_meals' => $project['usd_meals'] ?? 0,
                    'net_salary' => $project['usd_net']
                ]
            ];
        }
        
        return $projectTotals;
    }

    /**
     * حساب الإجماليات النهائية
     */
    private function calculateFinalTotals($summaryData)
    {
        return [
            'total_lyd_net' => $summaryData['totals']['total_lyd_net'],
            'total_usd_converted_net' => $summaryData['totals']['total_usd_converted_net'],
            'total_usd_unconverted' => $summaryData['totals']['total_usd_unconverted']
        ];
    }
    
  /**
 * حساب إحصائيات المشروع الواحد - مع البدلات (الإعاشة)
 */
private function calculateProjectStats($approval)
{
    // تهيئة القيم الأساسية
    $stats = [
        'total_employees' => $approval->employee_count ?? 0,
        'active_employees' => $approval->active_employee_count ?? 0,
        'excluded_employees' => $approval->excluded_count ?? 0,
        
        // LYD
        'lyd_net' => 0,
        'lyd_base' => 0,
        'lyd_penalties' => 0,
        'lyd_bonuses' => 0,
        'lyd_allowances' => 0,
        'lyd_advances' => 0,
        'lyd_meals' => 0,
        
        // USD
        'usd_net' => 0,
        'usd_base' => 0,
        'usd_penalties' => 0,
        'usd_bonuses' => 0,
        'usd_allowances' => 0,
        'usd_advances' => 0,
        'usd_meals' => 0,
        
        // معلومات عامة
        'has_exchange_rate' => $approval->has_exchange_rate && $approval->exchange_rate > 0,
        'exchange_rate' => $approval->exchange_rate ?? 0,
        'net_salary' => $approval->net_salary ?? 0
    ];
    
    // حساب من اللقطات
    if ($approval->snapshots && $approval->snapshots->count() > 0) {
        foreach ($approval->snapshots as $snapshot) {
            // تخطي الموظفين الممنوعين من الصرف
            if ($snapshot->excluded_from_payroll) {
                continue;
            }
            
            if ($snapshot->currency === 'LYD') {
                $stats['lyd_net'] += floatval($snapshot->net_salary ?? 0);
                $stats['lyd_base'] += floatval($snapshot->base_salary ?? 0);
                $stats['lyd_penalties'] += floatval($snapshot->total_penalties ?? 0);
                $stats['lyd_bonuses'] += floatval($snapshot->total_bonuses ?? 0);
                $stats['lyd_allowances'] += floatval($snapshot->total_allowances ?? 0);
                $stats['lyd_advances'] += floatval($snapshot->total_advances ?? 0);
                
                $stats['lyd_meals'] += floatval($snapshot->meal_allowance ?? 0);
                
            } elseif ($snapshot->currency === 'USD') {
                $stats['usd_net'] += floatval($snapshot->net_salary ?? 0);
                $stats['usd_base'] += floatval($snapshot->base_salary ?? 0);
                $stats['usd_penalties'] += floatval($snapshot->total_penalties ?? 0);
                $stats['usd_bonuses'] += floatval($snapshot->total_bonuses ?? 0);
                $stats['usd_allowances'] += floatval($snapshot->total_allowances ?? 0);
                $stats['usd_advances'] += floatval($snapshot->total_advances ?? 0);
                
                $meal = \App\Support\MealAllowanceAmounts::fromRow($snapshot);
                if ($meal['separate']) {
                    $stats['lyd_meals'] += $meal['lyd'];
                } else {
                    $stats['usd_meals'] += $meal['usd'];
                }
            }
        }
    }
    
    return $stats;
}
  
    /**
     * تحديد فئة البطاقة
     */
    private function getCardClass($approval)
    {
        $currencyBreakdown = $approval->currency_breakdown ?? [];
        $hasUsd = isset($currencyBreakdown['USD']) && $currencyBreakdown['USD'] > 0;
        $hasExchange = $approval->has_exchange_rate && $approval->exchange_rate > 0;
        
        if ($hasUsd && $hasExchange) {
            return 'with-exchange';
        } elseif ($hasUsd && !$hasExchange) {
            return 'without-exchange';
        } else {
            return 'lyd-only';
        }
    }
    
    /**
     * تحديد نص الحالة
     */
    private function getStatusText($approval)
    {
        $currencyBreakdown = $approval->currency_breakdown ?? [];
        $hasUsd = isset($currencyBreakdown['USD']) && $currencyBreakdown['USD'] > 0;
        $hasExchange = $approval->has_exchange_rate && $approval->exchange_rate > 0;
        
        if ($hasUsd && $hasExchange) {
            return 'بسعر صرف';
        } elseif ($hasUsd && !$hasExchange) {
            return 'دولار غير محول';
        } else {
            return 'دينار فقط';
        }
    }
    
    /**
     * تحليل بيانات JSON
     */
    private function parseApprovalData($approval)
    {
        // تحليل currency_breakdown
        if (is_string($approval->currency_breakdown)) {
            $approval->currency_breakdown = json_decode($approval->currency_breakdown, true);
        }
        
        if (empty($approval->currency_breakdown) || !is_array($approval->currency_breakdown)) {
            $approval->currency_breakdown = [
                'LYD' => 0,
                'USD' => 0,
                'LYD_count' => 0,
                'USD_count' => 0
            ];
        }
        
        // تحليل currency_breakdown_lyd
        if (is_string($approval->currency_breakdown_lyd)) {
            $approval->currency_breakdown_lyd = json_decode($approval->currency_breakdown_lyd, true);
        }
        
        if (empty($approval->currency_breakdown_lyd) || !is_array($approval->currency_breakdown_lyd)) {
            $approval->currency_breakdown_lyd = $this->calculateFromSnapshots($approval);
        }
        
        return $approval;
    }
    
    /**
     * حساب بيانات من اللقطات
     */
    private function calculateFromSnapshots($approval)
    {
        $lydTotal = 0;
        $usdTotal = 0;
        
        if ($approval->snapshots && $approval->snapshots->count() > 0) {
            foreach ($approval->snapshots as $snapshot) {
                if ($snapshot->excluded_from_payroll) {
                    continue;
                }
                
                if ($snapshot->currency === 'LYD') {
                    $lydTotal += $snapshot->net_salary_in_lyd ?? $snapshot->net_salary;
                } elseif ($snapshot->currency === 'USD') {
                    $convertedAmount = $snapshot->net_salary_in_lyd ?? ($snapshot->net_salary * ($approval->exchange_rate ?? 1));
                    $usdTotal += $convertedAmount;
                }
            }
        }
        
        return [
            'LYD' => round($lydTotal, 2),
            'USD' => round($usdTotal, 2)
        ];
    }
    
    /**
     * حساب الإجماليات الكاملة للمشاريع المختارة
     */
    private function calculateCompleteSummary($approvals)
    {
        // تهيئة هيكل الإجماليات
        $summary = [
            'projects' => [],
            'totals' => [
                'projects_count' => $approvals->count(),
                'total_employees' => 0,
                'active_employees' => 0,
                'excluded_employees' => 0,
                
                // LYD
                'total_lyd_net' => 0,
                'total_lyd_base' => 0,
                'total_lyd_penalties' => 0,
                'total_lyd_bonuses' => 0,
                'total_lyd_allowances' => 0,
                'total_lyd_advances' => 0,
                'total_lyd_meals' => 0,
                
                // USD
                'total_usd_net' => 0,
                'total_usd_base' => 0,
                'total_usd_penalties' => 0,
                'total_usd_bonuses' => 0,
                'total_usd_allowances' => 0,
                'total_usd_advances' => 0,
                'total_usd_meals' => 0,
                
                // USD محول
                'total_usd_converted_net' => 0,
                'total_usd_converted_base' => 0,
                'total_usd_converted_penalties' => 0,
                'total_usd_converted_bonuses' => 0,
                'total_usd_converted_allowances' => 0,
                'total_usd_converted_advances' => 0,
                'total_usd_converted_meals' => 0,
                
                // USD غير محول
                'total_usd_unconverted' => 0,
                
                // إجماليات نهائية بالدينار
                'final_base' => 0,
                'final_penalties' => 0,
                'final_bonuses' => 0,
                'final_allowances' => 0,
                'final_advances' => 0,
                'final_meals' => 0,
                'final_net' => 0
            ]
        ];
        
        foreach ($approvals as $approval) {
            // حساب إحصائيات المشروع
            $projectStats = $this->calculateProjectStats($approval);
            
            // تحضير بيانات المشروع
            $projectData = [
                'id' => $approval->project_id,
                'name' => $approval->project->name ?? 'مشروع غير معروف',
                'employee_count' => $projectStats['total_employees'],
                'active_count' => $projectStats['active_employees'],
                'excluded_count' => $projectStats['excluded_employees'],
                
                // LYD
                'lyd_net' => $projectStats['lyd_net'],
                'lyd_base' => $projectStats['lyd_base'],
                'lyd_penalties' => $projectStats['lyd_penalties'],
                'lyd_bonuses' => $projectStats['lyd_bonuses'],
                'lyd_allowances' => $projectStats['lyd_allowances'],
                'lyd_advances' => $projectStats['lyd_advances'],
                'lyd_meals' => $projectStats['lyd_meals'],
                
                // USD
                'usd_net' => $projectStats['usd_net'],
                'usd_base' => $projectStats['usd_base'],
                'usd_penalties' => $projectStats['usd_penalties'],
                'usd_bonuses' => $projectStats['usd_bonuses'],
                'usd_allowances' => $projectStats['usd_allowances'],
                'usd_advances' => $projectStats['usd_advances'],
                'usd_meals' => $projectStats['usd_meals'],
                
                // USD المحول
                'usd_converted_net' => 0,
                'usd_converted_base' => 0,
                'usd_converted_penalties' => 0,
                'usd_converted_bonuses' => 0,
                'usd_converted_allowances' => 0,
                'usd_converted_advances' => 0,
                'usd_converted_meals' => 0,
                
                'has_exchange_rate' => $projectStats['has_exchange_rate'],
                'exchange_rate' => $projectStats['exchange_rate'],
                'net_salary' => $projectStats['net_salary'],
                'approval_id' => $approval->id
            ];
            
            // حساب USD المحول إذا كان هناك سعر صرف
            if ($projectStats['has_exchange_rate'] && $projectStats['exchange_rate'] > 0) {
                $projectData['usd_converted_net'] = $projectStats['usd_net'] * $projectStats['exchange_rate'];
                $projectData['usd_converted_base'] = $projectStats['usd_base'] * $projectStats['exchange_rate'];
                $projectData['usd_converted_penalties'] = $projectStats['usd_penalties'] * $projectStats['exchange_rate'];
                $projectData['usd_converted_bonuses'] = $projectStats['usd_bonuses'] * $projectStats['exchange_rate'];
                $projectData['usd_converted_allowances'] = $projectStats['usd_allowances'] * $projectStats['exchange_rate'];
                $projectData['usd_converted_advances'] = $projectStats['usd_advances'] * $projectStats['exchange_rate'];
                $projectData['usd_converted_meals'] = $projectStats['usd_meals'] * $projectStats['exchange_rate'];
            }
            
            $projectKey = $approval->project_id;
            if (!isset($summary['projects'][$projectKey])) {
                $summary['projects'][$projectKey] = $projectData;
            } else {
                foreach ($projectData as $field => $value) {
                    if (in_array($field, ['id', 'name', 'approval_id', 'exchange_rate', 'has_exchange_rate'], true)) {
                        continue;
                    }
                    if (is_numeric($value) && !is_bool($value)) {
                        $summary['projects'][$projectKey][$field] += $value;
                    }
                }
            }
            
            // تحديث الإجماليات
            $summary['totals']['total_employees'] += $projectStats['total_employees'];
            $summary['totals']['active_employees'] += $projectStats['active_employees'];
            $summary['totals']['excluded_employees'] += $projectStats['excluded_employees'];
            
            // LYD
            $summary['totals']['total_lyd_net'] += $projectStats['lyd_net'];
            $summary['totals']['total_lyd_base'] += $projectStats['lyd_base'];
            $summary['totals']['total_lyd_penalties'] += $projectStats['lyd_penalties'];
            $summary['totals']['total_lyd_bonuses'] += $projectStats['lyd_bonuses'];
            $summary['totals']['total_lyd_allowances'] += $projectStats['lyd_allowances'];
            $summary['totals']['total_lyd_advances'] += $projectStats['lyd_advances'];
            $summary['totals']['total_lyd_meals'] += $projectStats['lyd_meals'];
            
            // USD
            $summary['totals']['total_usd_net'] += $projectStats['usd_net'];
            $summary['totals']['total_usd_base'] += $projectStats['usd_base'];
            $summary['totals']['total_usd_penalties'] += $projectStats['usd_penalties'];
            $summary['totals']['total_usd_bonuses'] += $projectStats['usd_bonuses'];
            $summary['totals']['total_usd_allowances'] += $projectStats['usd_allowances'];
            $summary['totals']['total_usd_advances'] += $projectStats['usd_advances'];
            $summary['totals']['total_usd_meals'] += $projectStats['usd_meals'];
            
            // USD المحول وغير المحول
            if ($projectStats['has_exchange_rate']) {
                $summary['totals']['total_usd_converted_net'] += $projectData['usd_converted_net'];
                $summary['totals']['total_usd_converted_base'] += $projectData['usd_converted_base'];
                $summary['totals']['total_usd_converted_penalties'] += $projectData['usd_converted_penalties'];
                $summary['totals']['total_usd_converted_bonuses'] += $projectData['usd_converted_bonuses'];
                $summary['totals']['total_usd_converted_allowances'] += $projectData['usd_converted_allowances'];
                $summary['totals']['total_usd_converted_advances'] += $projectData['usd_converted_advances'];
                $summary['totals']['total_usd_converted_meals'] += $projectData['usd_converted_meals'];
            } else {
                $summary['totals']['total_usd_unconverted'] += $projectStats['usd_net'];
            }
        }
        
        // حساب الإجماليات النهائية بالدينار
        $summary['totals']['final_base'] = $summary['totals']['total_lyd_base'] + $summary['totals']['total_usd_converted_base'];
        $summary['totals']['final_penalties'] = $summary['totals']['total_lyd_penalties'] + $summary['totals']['total_usd_converted_penalties'];
        $summary['totals']['final_bonuses'] = $summary['totals']['total_lyd_bonuses'] + $summary['totals']['total_usd_converted_bonuses'];
        $summary['totals']['final_allowances'] = $summary['totals']['total_lyd_allowances'] + $summary['totals']['total_usd_converted_allowances'];
        $summary['totals']['final_advances'] = $summary['totals']['total_lyd_advances'] + $summary['totals']['total_usd_converted_advances'];
        $summary['totals']['final_meals'] = $summary['totals']['total_lyd_meals'] + $summary['totals']['total_usd_converted_meals'];
        $summary['totals']['final_net'] = $summary['totals']['total_lyd_net'] + $summary['totals']['total_usd_converted_net'];
        $summary['totals']['projects_count'] = count($summary['projects']);
        
        return $summary;
    }
    
    /**
     * الصفحة 1: اختيار الشهور المتعددة والمشاريع المعتمدة
     */
    public function selectMultiMonths(Request $request)
    {
        $user = Auth::user();
        $userProjectIds = $user->projects()->pluck('project_id')->toArray();
        
        // جلب الأشهر المعتمدة مع الترتيب التنازلي (الأحدث أولاً)
        $approvedMonths = PayrollApproval::whereIn('project_id', $userProjectIds)
            ->where('status', 'approved')
            ->select('month')
            ->distinct()
            ->orderBy('month', 'desc')
            ->pluck('month');
        
        // تحويل إلى Collection مع الحفاظ على الترتيب التنازلي
        $monthsForDisplay = $approvedMonths->map(function ($month) {
            return [
                'value' => $month,
                'display' => Carbon::parse($month . '-01')->translatedFormat('F Y'),
            ];
        });
        
        $selectedMonths = $request->get('months', []);
        if (!is_array($selectedMonths)) {
            $selectedMonths = $selectedMonths ? [$selectedMonths] : [];
        }
        
        // ترتيب الشهور المختارة تنازلياً
        if (!empty($selectedMonths)) {
            rsort($selectedMonths);
        }
        
        // جلب المشاريع
        $projects = collect();
        
        if (!empty($selectedMonths)) {
            $approvedProjectIds = PayrollApproval::whereIn('project_id', $userProjectIds)
                ->whereIn('month', $selectedMonths)
                ->where('status', 'approved')
                ->pluck('project_id')
                ->unique()
                ->toArray();
            
            $projects = Project::whereIn('id', $approvedProjectIds)
                ->orderBy('name')
                ->get();
        }
        
        return view('approved-payroll.select-multi-months', compact(
            'monthsForDisplay',
            'selectedMonths',
            'projects'
        ));
    }
    
    /**
     * الصفحة 2: عرض ملخص المرتبات لشهور متعددة
     */
    public function summaryMultiMonths(Request $request)
    {
        $user = Auth::user();
        $userProjectIds = $user->projects()->pluck('project_id')->toArray();
        
        $selectedMonths = $request->input('months', []);
        $selectedProjectIds = $request->input('projects', []);
        
        if (empty($selectedMonths) || empty($selectedProjectIds)) {
            return redirect()->route('approved.payroll.select.multi')
                ->withErrors('يرجى اختيار الشهور والمشاريع أولاً!');
        }
        
        if (!is_array($selectedMonths)) {
            $selectedMonths = [$selectedMonths];
        }
        
        if (!is_array($selectedProjectIds)) {
            $selectedProjectIds = [$selectedProjectIds];
        }
        
        sort($selectedMonths);
        
        // جلب الاعتمادات لجميع الشهور المختارة
        $approvals = PayrollApproval::with(['project', 'snapshots'])
            ->whereIn('project_id', $selectedProjectIds)
            ->whereIn('project_id', $userProjectIds)
            ->whereIn('month', $selectedMonths)
            ->where('status', 'approved')
            ->orderBy('project_id')
            ->orderBy('month')
            ->get();
        
        if ($approvals->isEmpty()) {
            return redirect()->route('approved.payroll.select.multi')
                ->withErrors('لم يتم العثور على المشاريع المختارة!');
        }
        
        // تحليل بيانات كل اعتماد
        foreach ($approvals as $approval) {
            $this->parseApprovalData($approval);
        }
        
        // حساب الإجماليات الكاملة للشهور المتعددة
        $summaryData = $this->calculateCompleteSummaryMultiMonths($approvals, $selectedMonths);
        
        $firstMonth = Carbon::parse(min($selectedMonths))->translatedFormat('F Y');
        $lastMonth = Carbon::parse(max($selectedMonths))->translatedFormat('F Y');
        $monthRange = ($firstMonth == $lastMonth) ? $firstMonth : $firstMonth . ' - ' . $lastMonth;
        
        return view('approved-payroll.summary-multi-months', compact('summaryData', 'selectedMonths', 'monthRange'));
    }
    
    /**
     * حساب الإجماليات الكاملة للشهور المتعددة
     */
    private function calculateCompleteSummaryMultiMonths($approvals, $selectedMonths)
    {
        // تجميع الاعتمادات حسب المشروع
        $approvalsByProject = [];
        foreach ($approvals as $approval) {
            $projectId = $approval->project_id;
            $month = (string)$approval->month;
            
            if (!isset($approvalsByProject[$projectId])) {
                $approvalsByProject[$projectId] = [];
            }
            $approvalsByProject[$projectId][$month][] = $approval;
        }
        
        $selectedMonths = array_map('strval', $selectedMonths);
        sort($selectedMonths);
        
        $summary = [
            'projects' => [],
            'totals' => [
                'projects_count' => count($approvalsByProject),
                'total_employees' => 0,
                'total_lyd_net' => 0,
                'total_usd_converted_lyd' => 0,
                'total_usd_converted_amount' => 0,
                'total_usd_unconverted' => 0,
                'final_net' => 0,
                'months_count' => count($selectedMonths)
            ],
            'selected_months' => $selectedMonths
        ];
        
        foreach ($approvalsByProject as $projectId => $projectApprovals) {
            $projectStats = [
                'total_employees' => 0,
                'excluded_count' => 0,
                'lyd_net' => 0,
                'usd_net' => 0,
                'usd_converted_amount' => 0,
                'usd_converted_lyd' => 0,
                'usd_unconverted' => 0,
                'lyd_base' => 0,
                'lyd_penalties' => 0,
                'lyd_bonuses' => 0,
                'lyd_allowances' => 0,
                'lyd_advances' => 0,
                'lyd_meals' => 0,
                'usd_base' => 0,
                'usd_penalties' => 0,
                'usd_bonuses' => 0,
                'usd_allowances' => 0,
                'usd_advances' => 0,
                'usd_meals' => 0,
            ];
            
            $monthsDetail = [];
            $projectName = '';
            
            foreach ($selectedMonths as $month) {
                $batchApprovals = $projectApprovals[$month] ?? [];
                $approval = $batchApprovals[0] ?? null;
                
                if ($approval) {
                    if (empty($projectName)) {
                        $projectName = $approval->project->name ?? 'مشروع غير معروف';
                    }
                    
                    $monthStats = $this->calculateProjectStats($approval);
                    foreach (array_slice($batchApprovals, 1) as $extraApproval) {
                        $extraStats = $this->calculateProjectStats($extraApproval);
                        foreach ($extraStats as $statKey => $statValue) {
                            if (isset($monthStats[$statKey]) && is_numeric($statValue) && !is_bool($statValue)) {
                                $monthStats[$statKey] += $statValue;
                            }
                        }
                    }
                    
                    $hasExchangeRate = $approval->has_exchange_rate && $approval->exchange_rate > 0;
                    $exchangeRate = $approval->exchange_rate ?? 0;
                    
                    $monthUSDNet = $monthStats['usd_net'];
                    $monthUSDConvertedAmount = 0;
                    $monthUSDConvertedLYD = 0;
                    $monthUSDUnconverted = 0;
                    
                    if ($hasExchangeRate && $monthUSDNet > 0) {
                        $monthUSDConvertedAmount = $monthUSDNet;
                        $monthUSDConvertedLYD = $monthUSDNet * $exchangeRate;
                    } elseif ($monthUSDNet > 0) {
                        $monthUSDUnconverted = $monthUSDNet;
                    }
                    
                    $monthData = [
                        'month' => $month,
                        'month_display' => Carbon::parse($month)->translatedFormat('F Y'),
                        'employee_count' => $monthStats['total_employees'],
                        'has_exchange_rate' => $hasExchangeRate,
                        'exchange_rate' => $exchangeRate,
                        'lyd_net' => $monthStats['lyd_net'],
                        'usd_net' => $monthUSDNet,
                        'usd_converted_amount' => $monthUSDConvertedAmount,
                        'usd_converted_lyd' => $monthUSDConvertedLYD,
                        'usd_unconverted' => $monthUSDUnconverted,
                        'lyd_base' => $monthStats['lyd_base'],
                        'lyd_penalties' => $monthStats['lyd_penalties'],
                        'lyd_bonuses' => $monthStats['lyd_bonuses'],
                        'lyd_allowances' => $monthStats['lyd_allowances'],
                        'lyd_advances' => $monthStats['lyd_advances'],
                        'lyd_meals' => $monthStats['lyd_meals'],
                        'usd_base' => $monthStats['usd_base'],
                        'usd_penalties' => $monthStats['usd_penalties'],
                        'usd_bonuses' => $monthStats['usd_bonuses'],
                        'usd_allowances' => $monthStats['usd_allowances'],
                        'usd_advances' => $monthStats['usd_advances'],
                        'usd_meals' => $monthStats['usd_meals'],
                    ];
                    
                    $projectStats['total_employees'] += $monthStats['total_employees'];
                    $projectStats['excluded_count'] += $monthStats['excluded_employees'];
                    $projectStats['lyd_net'] += $monthStats['lyd_net'];
                    $projectStats['lyd_base'] += $monthStats['lyd_base'];
                    $projectStats['lyd_penalties'] += $monthStats['lyd_penalties'];
                    $projectStats['lyd_bonuses'] += $monthStats['lyd_bonuses'];
                    $projectStats['lyd_allowances'] += $monthStats['lyd_allowances'];
                    $projectStats['lyd_advances'] += $monthStats['lyd_advances'];
                    $projectStats['lyd_meals'] += $monthStats['lyd_meals'];
                    $projectStats['usd_net'] += $monthUSDNet;
                    $projectStats['usd_converted_amount'] += $monthUSDConvertedAmount;
                    $projectStats['usd_converted_lyd'] += $monthUSDConvertedLYD;
                    $projectStats['usd_unconverted'] += $monthUSDUnconverted;
                    $projectStats['usd_base'] += $monthStats['usd_base'];
                    $projectStats['usd_penalties'] += $monthStats['usd_penalties'];
                    $projectStats['usd_bonuses'] += $monthStats['usd_bonuses'];
                    $projectStats['usd_allowances'] += $monthStats['usd_allowances'];
                    $projectStats['usd_advances'] += $monthStats['usd_advances'];
                    $projectStats['usd_meals'] += $monthStats['usd_meals'];
                    
                } else {
                    $monthData = [
                        'month' => $month,
                        'month_display' => Carbon::parse($month)->translatedFormat('F Y'),
                        'employee_count' => 0,
                        'has_exchange_rate' => false,
                        'exchange_rate' => 0,
                        'lyd_net' => 0,
                        'usd_net' => 0,
                        'usd_converted_amount' => 0,
                        'usd_converted_lyd' => 0,
                        'usd_unconverted' => 0,
                        'lyd_base' => 0,
                        'lyd_penalties' => 0,
                        'lyd_bonuses' => 0,
                        'lyd_allowances' => 0,
                        'lyd_advances' => 0,
                        'lyd_meals' => 0,
                        'usd_base' => 0,
                        'usd_penalties' => 0,
                        'usd_bonuses' => 0,
                        'usd_allowances' => 0,
                        'usd_advances' => 0,
                        'usd_meals' => 0,
                    ];
                }
                
                $monthsDetail[] = $monthData;
            }
            
            $hasConvertedUSD = $projectStats['usd_converted_amount'] > 0;
            $exchangeRateForProject = 0;
            foreach ($monthsDetail as $detail) {
                if ($detail['has_exchange_rate'] && $detail['exchange_rate'] > 0) {
                    $exchangeRateForProject = $detail['exchange_rate'];
                    break;
                }
            }
            
            $projectData = [
                'id' => $projectId,
                'name' => $projectName,
                'employee_count' => $projectStats['total_employees'],
                'excluded_count' => $projectStats['excluded_count'],
                'lyd_net' => $projectStats['lyd_net'],
                'usd_net' => $projectStats['usd_net'],
                'usd_converted_amount' => $projectStats['usd_converted_amount'],
                'usd_converted_lyd' => $projectStats['usd_converted_lyd'],
                'usd_unconverted' => $projectStats['usd_unconverted'],
                'lyd_base' => $projectStats['lyd_base'],
                'lyd_penalties' => $projectStats['lyd_penalties'],
                'lyd_bonuses' => $projectStats['lyd_bonuses'],
                'lyd_allowances' => $projectStats['lyd_allowances'],
                'lyd_advances' => $projectStats['lyd_advances'],
                'lyd_meals' => $projectStats['lyd_meals'],
                'usd_base' => $projectStats['usd_base'],
                'usd_penalties' => $projectStats['usd_penalties'],
                'usd_bonuses' => $projectStats['usd_bonuses'],
                'usd_allowances' => $projectStats['usd_allowances'],
                'usd_advances' => $projectStats['usd_advances'],
                'usd_meals' => $projectStats['usd_meals'],
                'has_exchange_rate' => $hasConvertedUSD,
                'exchange_rate' => $exchangeRateForProject,
                'months_detail' => $monthsDetail
            ];
            
            $summary['projects'][$projectId] = $projectData;
            
            $summary['totals']['total_employees'] += $projectStats['total_employees'];
            $summary['totals']['total_lyd_net'] += $projectStats['lyd_net'];
            $summary['totals']['total_usd_converted_lyd'] += $projectStats['usd_converted_lyd'];
            $summary['totals']['total_usd_converted_amount'] += $projectStats['usd_converted_amount'];
            $summary['totals']['total_usd_unconverted'] += $projectStats['usd_unconverted'];
        }
        
        $summary['totals']['final_net'] = $summary['totals']['total_lyd_net'] + $summary['totals']['total_usd_converted_lyd'];
        
        return $summary;
    }
}