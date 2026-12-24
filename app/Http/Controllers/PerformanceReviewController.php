<?php

namespace App\Http\Controllers;

use App\Models\PerformanceReview;
use App\Models\Employee;
use App\Models\Project;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PerformanceReviewController extends Controller
{
    // عرض صفحة التقييمات (كل شيء في صفحة واحدة)
    public function index(Request $request)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();

    if (empty($projectIds)) {
        return view('performance.index', [
            'reviews' => collect(),
            'projects' => collect(),
            'selectedProjectId' => null,
            'selectedPeriod' => null,
            'selectedDepartmentId' => null,
            'periods' => [],
            'statistics' => []
        ]);
    }

    $projects = Project::whereIn('id', $projectIds)->get();
    
    // الفلاتر
    $selectedProjectId = $request->get('project_id');
    $selectedPeriod = $request->get('period', Carbon::now()->format('F Y'));
    $selectedDepartmentId = $request->get('department_id');

    // جلب الموظفين النشطين للمشروع المحدد (مع فلتر القسم إذا تم اختياره)
    $employees = collect();
    $managers = collect();
    $departments = collect(); // لإضافة فلتر الأقسام
    
    if ($selectedProjectId) {
        // جلب الأقسام التابعة للمشروع (من خلال الموظفين)
        $departments = Department::whereHas('employees', function($query) use ($selectedProjectId) {
            $query->where('project_id', $selectedProjectId)->where('is_active', true);
        })->get();
        
        $employeesQuery = Employee::where('project_id', $selectedProjectId)
            ->where('is_active', true)
            ->with('department');
        
        // تطبيق فلتر القسم إذا تم اختياره
        if ($selectedDepartmentId) {
            $employeesQuery->where('department_id', $selectedDepartmentId);
        }
        
        $employees = $employeesQuery->get();
        
        // يمكن أن يكون المدير أي موظف في المشروع
        $managers = $employees;
    }

    // جلب التقييمات
    $reviewsQuery = PerformanceReview::with(['employee', 'reviewer', 'project', 'employee.department'])
        ->whereIn('project_id', $projectIds);

    if ($selectedProjectId) {
        $reviewsQuery->where('project_id', $selectedProjectId);
        
        // تطبيق فلتر القسم على التقييمات
        if ($selectedDepartmentId) {
            $reviewsQuery->whereHas('employee', function($query) use ($selectedDepartmentId) {
                $query->where('department_id', $selectedDepartmentId);
            });
        }
    }

    if ($selectedPeriod) {
        $reviewsQuery->where('review_period', $selectedPeriod);
    }

    $reviews = $reviewsQuery->orderBy('created_at', 'desc')->get();

    // الإحصائيات
    $statistics = $this->getStatistics($reviews, $employees);

    // قائمة الفترات
    $periods = $this->generatePeriods();

    return view('performance', compact(
        'reviews',
        'projects',
        'departments', // تمرير الأقسام للـ view
        'employees',
        'managers',
        'statistics',
        'selectedProjectId',
        'selectedPeriod',
        'selectedDepartmentId',
        'periods'
    ));
}

/**
 * توليد قائمة الموظفين المتاحين للتقييم (الذين ليس لديهم تقييم في الفترة المحددة)
 */
private function getAvailableEmployeesForPeriod($projectId, $period, $departmentId = null)
{
    $query = Employee::where('project_id', $projectId)
        ->where('is_active', true)
        ->with('department');
    
    // تطبيق فلتر القسم إذا وجد
    if ($departmentId) {
        $query->where('department_id', $departmentId);
    }
    
    // جلب الموظفين الذين لديهم تقييم بالفعل في هذه الفترة
    $employeesWithReviews = PerformanceReview::where('project_id', $projectId)
        ->where('review_period', $period)
        ->pluck('employee_id')
        ->toArray();
    
    // استبعاد الموظفين الذين لديهم تقييم
    if (!empty($employeesWithReviews)) {
        $query->whereNotIn('id', $employeesWithReviews);
    }
    
    return $query->get();
}

    // حفظ التقييم الجديد
    public function store(Request $request)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();

    $validated = $request->validate([
        'employee_id' => 'required|exists:employees,id',
        'reviewer_id' => 'required|exists:employees,id',
        'project_id' => 'required|exists:projects,id|in:' . implode(',', $projectIds),
        'rating' => 'required|integer|min:1|max:7',
        'comments' => 'nullable|string|max:1000',
        'review_period' => 'required|string'
    ]);

    // التحقق من عدم تقييم الموظف لنفسه
    if ($request->employee_id == $request->reviewer_id) {
        return redirect()->back()
            ->with('error', 'لا يمكن للموظف أن يقيم نفسه!')
            ->withInput();
    }

    // التحقق من التقييم المكرر
    $existingReview = PerformanceReview::where('employee_id', $request->employee_id)
        ->where('review_period', $request->review_period)
        ->first();

    if ($existingReview) {
        return redirect()->back()
            ->with('error', 'هذا الموظف لديه تقييم بالفعل في هذه الفترة!')
            ->withInput();
    }

    // التحقق من التقييم المكرر من نفس المدير
    $existingReviewByReviewer = PerformanceReview::where('employee_id', $request->employee_id)
        ->where('reviewer_id', $request->reviewer_id)
        ->where('review_period', $request->review_period)
        ->first();

    if ($existingReviewByReviewer) {
        return redirect()->back()
            ->with('error', 'تم تسجيل تقييم لهذا الموظف من نفس المدير لهذه الفترة بالفعل')
            ->withInput();
    }

    PerformanceReview::create($validated);

    return redirect()->route('performance.index')
        ->with('success', 'تم إضافة التقييم بنجاح ✅');
}

    // تعديل التقييم
    public function update(Request $request, PerformanceReview $performanceReview)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();

        if (!in_array($performanceReview->project_id, $projectIds)) {
            return redirect()->route('performance.index')
                ->with('error', 'غير مصرح لك بتعديل هذا التقييم');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:7',
            'comments' => 'nullable|string|max:1000',
            'review_period' => 'required|string'
        ]);

        $performanceReview->update($validated);

        return redirect()->route('performance.index')
            ->with('success', 'تم تحديث التقييم بنجاح ✅');
    }

    // حذف التقييم
    public function destroy(PerformanceReview $performanceReview)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();

        if (!in_array($performanceReview->project_id, $projectIds)) {
            return redirect()->route('performance.index')
                ->with('error', 'غير مصرح لك بحذف هذا التقييم');
        }

        $performanceReview->delete();

        return redirect()->route('performance.index')
            ->with('success', 'تم حذف التقييم بنجاح ✅');
    }

    // توليد قائمة الفترات
    private function generatePeriods()
    {
        $periods = [];
        $currentDate = Carbon::now();
        
        for ($i = 0; $i < 12; $i++) {
            $date = $currentDate->copy()->subMonths($i);
            $periods[] = $date->format('F Y');
        }
        
        return $periods;
    }

    // حساب الإحصائيات
    private function getStatistics($reviews, $employees)
    {
        if ($reviews->isEmpty()) {
            return [
                'average_rating' => 0,
                'employee_with_reviews' => 0,
                'total_employees' => $employees->count(),
                'rating_distribution' => array_fill(1, 7, 0)
            ];
        }

        // توزيع التقييمات
        $distribution = [];
        for ($i = 1; $i <= 7; $i++) {
            $distribution[$i] = $reviews->where('rating', $i)->count();
        }

        // الموظفين الذين لديهم تقييمات
        $employeeWithReviews = $reviews->groupBy('employee_id')->count();

        return [
            'employee_with_reviews' => $employeeWithReviews,
            'total_employees' => $employees->count(),
            'rating_distribution' => $distribution
        ];
    }
}