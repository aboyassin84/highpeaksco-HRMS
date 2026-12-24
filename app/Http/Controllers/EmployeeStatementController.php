<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Project;
use App\Models\PayrollEmployeeSnapshot;
use App\Models\MonthlyPayrollExclusion;
use App\Models\ProjectExchangeRate;
use App\Models\PayrollApproval;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class EmployeeStatementController extends Controller
{
    /**
     * عرض صفحة كشف حساب الموظف
     */
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $userProjectIds = $user->projects()->pluck('project_id')->toArray();
        
        // جلب المشاريع المسموح بها
        $projects = Project::whereIn('id', $userProjectIds)->orderBy('name')->get();
        
        // القيم المحددة
        $selectedProjectId = $request->get('project_id');
        $selectedEmployeeId = $request->get('employee_id');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        
        $employees = [];
        $statementData = [];
        $exchangeRates = [];
        $employee = null;
        $project = null;
        $availableMonths = []; // الشهور المتاحة للمشروع
        $months = []; // مصفوفة الشهور المحددة للعرض
        
        // إذا تم اختيار المشروع، نجلب الموظفين والشهور المتاحة
        if ($selectedProjectId) {
            $project = Project::find($selectedProjectId);
            
            // جلب الموظفين النشطين في المشروع
            $employees = Employee::where('project_id', $selectedProjectId)
                ->where('is_active', true)
                ->orderBy('name')
                ->get();
            
            // جلب الشهور المتاحة (التي بها اعتمادات لهذا المشروع)
            $availableMonths = PayrollApproval::where('project_id', $selectedProjectId)
                ->where('status', 'approved')
                ->orderBy('month', 'desc')
                ->get()
                ->map(function($approval) {
                    return [
                        'value' => $approval->month->format('Y-m'),
                        'label' => $approval->month->translatedFormat('F Y'),
                        'month_date' => $approval->month
                    ];
                })
                ->values()
                ->toArray();
        }
        
        // ✅ تحديد الديفولت (آخر 3 شهور) إذا لم يتم تحديد تواريخ
        if (empty($dateFrom) && empty($dateTo) && !empty($availableMonths)) {
            // آخر 3 شهور من الشهور المتاحة
            $lastThreeMonths = collect($availableMonths)->take(3)->values();
            
            if ($lastThreeMonths->isNotEmpty()) {
                $dateFrom = $lastThreeMonths->last()['value']; // أقدم شهر
                $dateTo = $lastThreeMonths->first()['value']; // أحدث شهر
            }
        }
        
        // ✅ إنشاء قائمة الشهور بين من وإلى
        if ($dateFrom && $dateTo && $selectedProjectId) {
            $fromDate = Carbon::parse($dateFrom)->startOfMonth();
            $toDate = Carbon::parse($dateTo)->startOfMonth();
            
            // التحقق من صحة التواريخ
            if ($fromDate->gt($toDate)) {
                // إذا كان من > إلى، نبدل القيم
                $temp = $dateFrom;
                $dateFrom = $dateTo;
                $dateTo = $temp;
                
                $fromDate = Carbon::parse($dateFrom)->startOfMonth();
                $toDate = Carbon::parse($dateTo)->startOfMonth();
            }
            
            // جلب جميع الشهور المعتمدة بين التاريخين
            $approvedMonths = PayrollApproval::where('project_id', $selectedProjectId)
                ->where('status', 'approved')
                ->whereBetween('month', [$fromDate->format('Y-m-d'), $toDate->format('Y-m-d')])
                ->orderBy('month', 'desc')
                ->get()
                ->pluck('month')
                ->map(function($month) {
                    return $month->format('Y-m');
                })
                ->toArray();
            
            $months = $approvedMonths;
        }
        
        // إذا تم اختيار الموظف والشهور، نجلب البيانات
        if ($selectedEmployeeId && !empty($months) && $selectedProjectId) {
            $employee = Employee::with('department')->find($selectedEmployeeId);
            
            if (!$employee) {
                return back()->withErrors('الموظف غير موجود');
            }
            
            // تحقق من صلاحية المشروع
            if (!in_array($selectedProjectId, $userProjectIds)) {
                return back()->withErrors('غير مصرح لك بالوصول إلى هذا المشروع');
            }
            
            // جلب بيانات كل شهر
            foreach ($months as $month) {
                $monthData = $this->getEmployeeMonthData($employee->id, $selectedProjectId, $month);
                
                if ($monthData) {
                    // جلب سعر الصرف لهذا الشهر والمشروع
                    $exchangeRate = $this->getExchangeRate($selectedProjectId, $month);
                    
                    $statementData[$month] = $monthData;
                    $exchangeRates[$month] = $exchangeRate;
                } else {
                    // لا توجد بيانات لهذا الشهر
                    $statementData[$month] = null;
                    $exchangeRates[$month] = null;
                }
            }
        }
        
        return view('employee-statement.index', compact(
            'projects',
            'employees',
            'selectedProjectId',
            'selectedEmployeeId',
            'statementData',
            'exchangeRates',
            'employee',
            'project',
            'availableMonths',
            'dateFrom',
            'dateTo',
            'months'
        ));
    }
    
    /**
     * جلب بيانات موظف لشهر محدد
     */
    private function getEmployeeMonthData($employeeId, $projectId, $month)
    {
        $monthDate = Carbon::parse($month)->startOfMonth()->format('Y-m-d');
        
        // البحث عن snapshot لهذا الموظف في هذا الشهر والمشروع
        $snapshot = PayrollEmployeeSnapshot::whereHas('approval', function($query) use ($projectId, $monthDate) {
                $query->where('project_id', $projectId)
                    ->where('month', $monthDate)
                    ->where('status', 'approved');
            })
            ->where('employee_id', $employeeId)
            ->first();
        
        if (!$snapshot) {
            return null;
        }
        
        // التحقق من الاستثناء
        $excluded = MonthlyPayrollExclusion::where('employee_id', $employeeId)
            ->where('payroll_month', $month)
            ->first();
        
        // دالة مساعدة لتحويل البيانات
        $decodeIfNeeded = function($data) {
            if (is_null($data)) return [];
            if (is_array($data)) return $data;
            if (is_string($data)) {
                $decoded = json_decode($data, true);
                return is_array($decoded) ? $decoded : [];
            }
            return [];
        };
        
        $leaveDetails = $decodeIfNeeded($snapshot->leave_details);
        $penaltiesDetails = $decodeIfNeeded($snapshot->penalties_details);
        $bonusesDetails = $decodeIfNeeded($snapshot->bonuses_details);
        $allowancesDetails = $decodeIfNeeded($snapshot->allowances_details);
        $advancesDetails = $decodeIfNeeded($snapshot->advances_details);
        
        // معالجة الخصومات المعفاة
        $snapshotData = $decodeIfNeeded($snapshot->snapshot_data);
        $exemptedPenaltiesDetails = $snapshotData['exempted_penalties_details'] ?? [];
        
        // تجميع الخصومات المعفاة حسب النوع
        $exemptedPenaltyTypes = [];
        $totalExemptedPenalties = 0;
        
        foreach ($exemptedPenaltiesDetails as $penalty) {
            $type = $penalty['type'] ?? 'غير محدد';
            $amount = $penalty['amount'] ?? 0;
            
            if (!isset($exemptedPenaltyTypes[$type])) {
                $exemptedPenaltyTypes[$type] = [
                    'total' => 0,
                    'count' => 0
                ];
            }
            
            $exemptedPenaltyTypes[$type]['total'] += $amount;
            $exemptedPenaltyTypes[$type]['count']++;
            $totalExemptedPenalties += $amount;
        }
        
        return [
            'snapshot' => $snapshot,
            'employee_name' => $snapshot->employee_name,
            'department_name' => $snapshot->department_name,
            'project_name' => $snapshot->project_name,
            'is_active' => $snapshot->is_active,
            'currency' => $snapshot->currency,
            'excluded_from_payroll' => $snapshot->excluded_from_payroll,
            'exclusion_reason' => $excluded ? $excluded->reason : null,
            
            'base_salary' => $snapshot->base_salary,
            'original_base_salary' => $snapshot->original_base_salary ?? $snapshot->base_salary,
            'net_salary' => $snapshot->net_salary,
            'net_salary_in_lyd' => $snapshot->net_salary_in_lyd,
            
            'actual_working_days' => $snapshot->attendance_days,
            'absence_days' => $snapshot->absence_days,
            
            'hire_date' => $snapshot->hire_date,
            'last_attendance_date' => $snapshot->last_attendance_date,
            
            'leave_details' => $leaveDetails,
            'penalties_details' => $penaltiesDetails,
            'bonuses_details' => $bonusesDetails,
            'allowances_details' => $allowancesDetails,
            'advances_details' => $advancesDetails,
            
            'exempted_penalty_types' => $exemptedPenaltyTypes,
            'total_exempted_penalties' => $totalExemptedPenalties,
            
            'total_penalties' => $snapshot->total_penalties,
            'total_bonuses' => $snapshot->total_bonuses,
            'total_allowances' => $snapshot->total_allowances,
            'total_advances' => $snapshot->total_advances,
        ];
    }
    
    /**
     * جلب سعر الصرف
     */
    private function getExchangeRate($projectId, $month)
    {
        $monthDate = Carbon::parse($month)->startOfMonth()->format('Y-m-d');
        
        $rate = ProjectExchangeRate::where('project_id', $projectId)
            ->where('month', $monthDate)
            ->first();
        
        return $rate ? $rate->exchange_rate : null;
    }
    
    /**
     * API لجلب موظفي المشروع (لـ AJAX)
     */
    public function getProjectEmployees(Request $request)
    {
        try {
            $projectId = $request->get('project_id');
            
            if (!$projectId) {
                return response()->json([
                    'success' => false,
                    'message' => 'لم يتم تحديد المشروع',
                    'data' => []
                ], 400);
            }
            
            // التحقق من صلاحية المستخدم على المشروع
            $user = Auth::user();
            $userProjectIds = $user->projects()->pluck('project_id')->toArray();
            
            if (!in_array($projectId, $userProjectIds)) {
                return response()->json([
                    'success' => false,
                    'message' => 'غير مصرح لك بالوصول إلى هذا المشروع',
                    'data' => []
                ], 403);
            }
            
            $employees = Employee::where('project_id', $projectId)
                ->where('is_active', true)
                ->orderBy('name')
                ->get()
                ->map(function($employee) {
                    return [
                        'id' => $employee->id,
                        'name' => $employee->name,
                        'code' => $employee->job_number ?? 'EMP-' . $employee->id,
                        'job_title' => $employee->job_title,
                        'department' => $employee->department->name ?? '',
                    ];
                });
            
            return response()->json([
                'success' => true,
                'data' => $employees
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error in getProjectEmployees: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء جلب البيانات',
                'data' => []
            ], 500);
        }
    }
    
    /**
     * API لجلب الشهور المتاحة للمشروع
     */
    public function getProjectMonths(Request $request)
    {
        try {
            $projectId = $request->get('project_id');
            
            if (!$projectId) {
                return response()->json([
                    'success' => false,
                    'message' => 'لم يتم تحديد المشروع',
                    'data' => []
                ], 400);
            }
            
            $months = PayrollApproval::where('project_id', $projectId)
                ->where('status', 'approved')
                ->orderBy('month', 'desc')
                ->get()
                ->map(function($approval) {
                    return [
                        'value' => $approval->month->format('Y-m'),
                        'label' => $approval->month->translatedFormat('F Y'),
                    ];
                });
            
            return response()->json([
                'success' => true,
                'data' => $months
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error in getProjectMonths: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء جلب الشهور',
                'data' => []
            ], 500);
        }
    }
}