<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Services\AdvancedReportService;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AdvancedReportController extends Controller
{
    private $reportService;

    public function __construct(AdvancedReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * عرض التقرير الرئيسي
     */
    // في AdvancedReportController - أضف تحقق إضافي
// في AdvancedReportController - استبدل دالة index بهذا
public function index(Request $request)
{
    try {
        $user = Auth::user();
        
        // تحقق من بيانات المستخدم أولاً
        \Log::info('User Data', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_role' => $user->role
        ]);

        $filters = $this->prepareFilters($request, $user);
        
        \Log::info('Filters Data', [
            'project_id' => $filters['project_id'],
            'department_id' => $filters['department_id'],
            'employee_id' => $filters['employee_id'],
            'month' => $filters['month'],
            'user_project_ids' => $filters['user_project_ids']
        ]);

        $initialData = $this->reportService->getInitialData($filters);
        
        // تحقق مفصل من كل جزء من البيانات
        \Log::info('Comprehensive Data Check', [
            'projects_count' => $initialData['projects']->count(),
            'departments_count' => $initialData['departments']->count(),
            'employees_count' => $initialData['employees']->count(),
            'selected_project_id' => $initialData['selected_project_id'],
            'selected_department_id' => $initialData['selected_department_id'],
            'selected_employee_id' => $initialData['selected_employee_id'],
            'month' => $initialData['month']
        ]);

        // إذا كان هناك مشروع محدد، تحقق من الموظفين فيه
        if ($filters['project_id']) {
            $employeesInProject = \App\Models\Employee::where('project_id', $filters['project_id'])->count();
            \Log::info('Employees in selected project', [
                'project_id' => $filters['project_id'],
                'total_employees' => $employeesInProject
            ]);
        }
        
        return view('advanced_penalties_bonuses', array_merge($initialData, [
            'filters' => $filters
        ]));
        
    } catch (\Exception $e) {
        \Log::error('AdvancedReport Full Error: ' . $e->getMessage());
        \Log::error('Stack Trace: ' . $e->getTraceAsString());
        return back()->with('error', 'حدث خطأ في تحميل التقرير: ' . $e->getMessage());
    }
}
    /**
     * جلب بيانات التقرير عبر AJAX
     */
    public function getReportData(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $filters = $this->prepareFilters($request, $user);
            
            // التحقق من وجود مشروع صالح قبل جلب البيانات
            if (!$this->isValidProject($filters)) {
                return response()->json([
                    'success' => false,
                    'message' => 'يرجى اختيار مشروع صالح'
                ], 400);
            }
            
            $data = $this->reportService->generateReport($filters);
            
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
            
        } catch (\Exception $e) {
            logger()->error('AdvancedReport AJAX Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في جلب البيانات'
            ], 500);
        }
    }

    /**
     * إحصائيات سريعة
     */
    public function getQuickStats(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $filters = $this->prepareFilters($request, $user);
            
            // التحقق من وجود مشروع صالح
            if (!$this->isValidProject($filters)) {
                return response()->json([
                    'success' => false,
                    'message' => 'يرجى اختيار مشروع صالح'
                ], 400);
            }
            
            // استخدام الدالة الجديدة من الـ Service
            $stats = $this->reportService->getQuickStatistics($filters);
            
            return response()->json([
                'success' => true,
                'stats' => $stats
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في جلب الإحصائيات'
            ], 500);
        }
    }

    /**
     * جلب البيانات الديناميكية عند تغيير المشروع
     */
    public function getDynamicData(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $filters = $this->prepareFilters($request, $user);
            
            $data = $this->reportService->getDynamicData($filters);
            
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
            
        } catch (\Exception $e) {
            logger()->error('Dynamic Data Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في جلب البيانات'
            ], 500);
        }
    }

    /**
     * تحضير الفلاتر
     */
    // في AdvancedReportController - استبدل دالة prepareFilters بهذا
// في AdvancedReportController - استبدل دالة prepareFilters بهذا
private function prepareFilters(Request $request, $user): array
{
    // جلب مشاريع المستخدم
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    
    $requestProjectId = $request->input('project_id');
    
    \Log::info('Project Selection Debug', [
        'request_project_id' => $requestProjectId,
        'user_project_ids' => $projectIds
    ]);

    // تحديد المشروع المختار
    $selectedProjectId = $requestProjectId;

    // إذا لم يكن هناك مشروع محدد أو المشروع المحدد لا يحتوي موظفين
    if (!$selectedProjectId || !$this->projectHasEmployees($selectedProjectId)) {
        \Log::info('Finding project with employees...');
        $selectedProjectId = $this->findFirstProjectWithEmployees($projectIds);
        
        if ($selectedProjectId) {
            \Log::info('Auto-selecting project with employees', ['project_id' => $selectedProjectId]);
        } else {
            \Log::warning('No projects with employees found for user');
        }
    }

    \Log::info('Final Project Selection', [
        'selected_project_id' => $selectedProjectId,
        'is_valid' => $selectedProjectId && in_array($selectedProjectId, $projectIds),
        'has_employees' => $selectedProjectId ? $this->projectHasEmployees($selectedProjectId) : false
    ]);

    return [
        'project_id' => $selectedProjectId,
        'department_id' => $request->input('department_id', 'all'),
        'employee_id' => $request->input('employee_id'),
        'month' => $request->input('month', Carbon::now()->format('Y-m')),
        'search_term' => $request->input('search_term'),
        'page' => $request->input('page', 1),
        'per_page' => $request->input('per_page', 50),
        'user_project_ids' => $projectIds
    ];
}

// دالة مساعدة للتحقق من وجود موظفين في المشروع
private function projectHasEmployees($projectId): bool
{
    $employeeCount = \App\Models\Employee::where('project_id', $projectId)->count();
    \Log::info('Project employees check', [
        'project_id' => $projectId,
        'employee_count' => $employeeCount
    ]);
    return $employeeCount > 0;
}

// دالة للعثور على أول مشروع به موظفين
private function findFirstProjectWithEmployees(array $projectIds)
{
    foreach ($projectIds as $projectId) {
        if ($this->projectHasEmployees($projectId)) {
            \Log::info('Found project with employees', [
                'project_id' => $projectId,
                'employee_count' => \App\Models\Employee::where('project_id', $projectId)->count()
            ]);
            return $projectId;
        }
    }
    return null;
}

    /**
     * التحقق من صحة المشروع
     */
    private function isValidProject(array $filters): bool
    {
        return !empty($filters['project_id']) && 
               in_array($filters['project_id'], $filters['user_project_ids']);
    }
    
    /**
 * Add an overtime bonus for an employee.
 */
public function addOvertimeBonus(Request $request)
{
    try {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        
        if (empty($projectIds)) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بإضافة مكافأة لأنك غير مرتبط بأي مشاريع'
            ], 403);
        }
        
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'hours' => 'required|numeric|min:0.5',
            'percentage' => 'required|numeric',
            'applied_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);
        
        $employee = Employee::with('shift')->findOrFail($request->employee_id);
        
        // التحقق من الصلاحيات
        if (!in_array($employee->project_id, $projectIds)) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بإضافة مكافأة لهذا الموظف'
            ], 403);
        }
        
        // التحقق من أن تاريخ التطبيق ليس قبل تاريخ التعيين
        if ($employee->hire_date && Carbon::parse($request->applied_date)->lt(Carbon::parse($employee->hire_date))) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن تطبيق المكافأة بتاريخ أقدم من تاريخ تعيين الموظف.'
            ], 400);
        }
        
        // حساب قيمة المكافأة
        if (!$employee->shift || !$employee->shift->hours || $employee->shift->hours <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن إضافة مكافأة ساعات إضافية لأن الموظف ليس لديه شيفت محدد.'
            ], 400);
        }
        
        $shiftHours = $employee->shift->hours;
        $hourlyRate = $employee->base_salary / (30 * $shiftHours);
        $hours = $request->hours;
        $bonusAmount = round($hourlyRate * $request->percentage * $hours, 2);
        
        // إعداد الملاحظات
        $notes = $request->notes;
        if (empty($notes)) {
            $percentageText = $request->percentage * 100;
            $notes = "مكافأة ساعات إضافية ({$hours} ساعة) بنسبة {$percentageText}%";
        }
        
        // حفظ المكافأة
        EmployeeBonus::create([
            'employee_id' => $employee->id,
            'bonus_type' => 'overtime',
            'attendance_id' => null,
            'amount' => $bonusAmount,
            'applied_date' => $request->applied_date,
            'notes' => $notes,
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'تم إضافة مكافأة الساعات الإضافية بنجاح.'
        ]);
        
    } catch (\Exception $e) {
        Log::error('Add Overtime Bonus Failed', [
            'error' => $e->getMessage(),
            'employee_id' => $request->employee_id,
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'فشل إضافة مكافأة الساعات الإضافية. الرجاء المحاولة لاحقًا.'
        ], 500);
    }
}
}