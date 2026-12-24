<?php

namespace App\Http\Controllers;

use App\Services\PayrollCalculationService;
use App\Services\PayrollCalculationServiceV2;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PayrollComparisonController extends Controller
{
    public function comparePayrolls($month = null)
    {
        $month = $month ?: Carbon::now()->format('Y-m');
        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();

        // تشغيل النظامين
        $v1Data = collect((new PayrollCalculationService())->calculatePayroll(
            $month, null, null, 'all', $projectIds
        ))->keyBy('employee_id');
        
        $v2Data = collect((new PayrollCalculationServiceV2())->calculatePayroll(
            $month, null, null, 'all', $projectIds
        ))->keyBy('employee_id');
        
        // 🔍 المقارنة
        $results = [
            'missing_in_v2' => [],   // في V1 فقط
            'new_in_v2' => [],       // في V2 فقط
            'same_salary' => [],     // نفس الراتب
            'different_salary' => [] // رواتب مختلفة
        ];
        
        // 1. في V1 فقط (مفقود في V2)
        foreach ($v1Data as $id => $emp) {
            if (!isset($v2Data[$id])) {
                $results['missing_in_v2'][$id] = $emp;
            }
        }
        
        // 2. في V2 فقط (جديد)
        foreach ($v2Data as $id => $emp) {
            if (!isset($v1Data[$id])) {
                $results['new_in_v2'][$id] = $emp;
            }
        }
        
        // 3. المقارنة بين المشتركين
        foreach ($v1Data as $id => $emp1) {
            if (isset($v2Data[$id])) {
                $emp2 = $v2Data[$id];
                
                // الفرق في أيام العمل
                $workingDaysDiff = $emp2['working_days'] - $emp1['working_days'];
                
                // 🔴 **سبب الفرق الرئيسي**
                $reason = $this->getDifferenceReason($emp1, $emp2, $workingDaysDiff);
                
                // الفرق في الراتب
                $salaryDiff = $emp2['net_salary'] - $emp1['net_salary'];
                $absSalaryDiff = abs($salaryDiff);
                
                if ($absSalaryDiff < 1) {
                    // نفس الراتب تقريباً
                    $results['same_salary'][$id] = [
                        'employee_name' => $emp1['employee_name'],
                        'v1' => $emp1,
                        'v2' => $emp2,
                        'working_days_diff' => $workingDaysDiff,
                        'salary_diff' => $salaryDiff,
                        'reason' => $reason
                    ];
                } else {
                    // رواتب مختلفة
                    $results['different_salary'][$id] = [
                        'employee_name' => $emp1['employee_name'],
                        'v1' => $emp1,
                        'v2' => $emp2,
                        'working_days_diff' => $workingDaysDiff,
                        'salary_diff' => $salaryDiff,
                        'reason' => $reason
                    ];
                }
            }
        }
        
        // 📊 إحصائيات
        $summary = [
            'month' => $month,
            'total_v1' => count($v1Data),
            'total_v2' => count($v2Data),
            'missing_in_v2' => count($results['missing_in_v2']),
            'new_in_v2' => count($results['new_in_v2']),
            'same_salary' => count($results['same_salary']),
            'different_salary' => count($results['different_salary'])
        ];
        
        return view('payroll-comparison', compact('results', 'summary'));
    }
    
    /**
     * تحديد سبب الفرق بين V1 و V2
     */
    private function getDifferenceReason($v1, $v2, $workingDaysDiff)
    {
        $reasons = [];
        
        // 1. فرق في أيام العمل
        if ($workingDaysDiff != 0) {
            $reasons[] = "أيام العمل: V1({$v1['working_days']}) ≠ V2({$v2['working_days']})";
        }
        
        // 2. تحقق من الإجازات
        if (isset($v2['leave_days_info'])) {
            $v2Leaves = $v2['leave_days_info']['annual'] + $v2['leave_days_info']['deductible'];
            
            // إذا كان في V2 إجازات ولكن V1 لم يحسبها
            if ($v2Leaves > 0 && !isset($v1['annual_leave_days'])) {
                $reasons[] = "V2 حسب {$v2Leaves} يوم إجازة بينما V1 لم يحسبها";
            }
        }
        
        // 3. شرط check_in/check_out
        if (isset($v2['requires_check_in_check_out']) && $v2['requires_check_in_check_out']) {
            $reasons[] = "V2 يشترط check_in أو check_out للحضور";
        }
        
        // 4. الراتب الأساسي
        if (abs(($v2['base_salary'] ?? 0) - ($v1['base_salary'] ?? 0)) > 1) {
            $reasons[] = "فرق في الراتب الأساسي";
        }
        
        return !empty($reasons) ? implode(' • ', $reasons) : "سبب غير محدد";
    }
}