<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use App\Models\Payroll;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
    {
        $projectIds = Auth::user()->accessibleProjectIds();
        $projects = Project::withCount(['activeEmployees' => function ($query) {
            $query->where('is_active', 1);
        }])->whereIn('id', $projectIds)->get();
        
        // إعادة تسمية العداد ليتوافق مع الفيو
        foreach($projects as $project) {
            $project->active_employees_count = $project->active_employees_count;
        }
        
        return view('projects', compact('projects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:projects',
            'description' => 'nullable|string',
        ]);

        Project::create([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => true, // دائماً نشط عند الإنشاء
        ]);

        return redirect()->route('projects.index')->with('success', 'تم إضافة المشروع بنجاح');
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'name' => 'required|string|unique:projects,name,' . $project->id,
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $data = $request->only(['name', 'description', 'is_active']);
        
        // إذا تم تغيير الحالة إلى غير نشط، تسجيل التاريخ
        if (!$request->is_active && $project->is_active) {
            $data['inactive_date'] = now();
        }
        
        // إذا تم تغيير الحالة إلى نشط، حذف تاريخ التعطيل
        if ($request->is_active && !$project->is_active) {
            $data['inactive_date'] = null;
        }

        $project->update($data);
        return redirect()->route('projects.index')->with('success', 'تم تعديل المشروع بنجاح');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'تم حذف المشروع بنجاح');
    }

    // دالة لتغيير حالة المشروع
    public function toggleStatus(Project $project)
    {
        $project->update([
            'is_active' => !$project->is_active,
            'inactive_date' => $project->is_active ? now() : null
        ]);

        $status = $project->is_active ? 'تفعيل' : 'تعطيل';
        return redirect()->route('projects.index')->with('success', "تم $status المشروع بنجاح");
    }

    public function projectCosts()
    {
        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        $projects = Project::active()->whereIn('id', $projectIds)->orderBy('name')->get();
        return view('project_costs', compact('projects'));
    }

    public function report(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'start_month' => 'required|date_format:Y-m',
            'end_month' => 'required|date_format:Y-m|after_or_equal:start_month',
        ]);

        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        if (!in_array((int) $request->project_id, array_map('intval', $projectIds))) {
            abort(403);
        }

        $project = Project::findOrFail($request->project_id);

        // التحقق من أن المشروع نشط
        if (!$project->is_active) {
            return redirect()->route('projectCosts')->with('warning', 'هذا المشروع غير نشط حالياً');
        }

        $startMonth = Carbon::createFromFormat('Y-m', $request->start_month)->startOfMonth();
        $endMonth = Carbon::createFromFormat('Y-m', $request->end_month)->endOfMonth();

        // استبعاد الشهر الحالي
        $currentMonth = Carbon::now()->startOfMonth();
        if ($endMonth->greaterThanOrEqualTo($currentMonth)) {
            $endMonth = $currentMonth->subMonth()->endOfMonth(); // ضبط نهاية الفترة على الشهر السابق
        }

        // جلب كشوفات الرواتب للمشروع والفترة المحددة، مع استبعاد الشهر الحالي
        $payrolls = Payroll::where('project_id', $project->id)
            ->where('status', 'finalized')
            ->whereBetween('month', [$startMonth->format('Y-m'), $endMonth->format('Y-m')])
            ->with('employee')
            ->get();

        // إذا لم تكن هناك بيانات (لأن الفترة كلها مستقبلية أو غير معتمدة)
        if ($payrolls->isEmpty()) {
            return view('project_costs', [
                'projects' => Project::active()->whereIn('id', $projectIds)->orderBy('name')->get(),
                'no_data_message' => 'لا توجد بيانات متاحة للفترة المحددة. الشهر الحالي (' . $currentMonth->format('Y-m') . ') لن يظهر إلا بعد اعتماده.',
            ]);
        }

        // حساب الإجماليات
        $totalSalaries = $payrolls->sum('net_salary');
        $employeeCount = $payrolls->pluck('employee_id')->unique()->count();

        // تحضير تفاصيل التقرير
        $reportDetails = $payrolls->groupBy('month')->map(function ($monthPayrolls, $month) {
            return [
                'month' => $month,
                'total_salary' => $monthPayrolls->sum('net_salary'),
                'employee_count' => $monthPayrolls->pluck('employee_id')->unique()->count(),
                'employees' => $monthPayrolls->map(function ($payroll) {
                    return [
                        'employee_name' => $payroll->employee->name,
                        'net_salary' => $payroll->net_salary,
                    ];
                })->toArray(),
            ];
        })->values()->toArray();

        // تحديد الفترة الفعلية بناءً على البيانات
        $actualStartMonth = $reportDetails ? min(array_column($reportDetails, 'month')) : $request->start_month;
        $actualEndMonth = $reportDetails ? max(array_column($reportDetails, 'month')) : $request->end_month;

        $summary = [
            'project_name' => $project->name,
            'project_status' => $project->is_active ? 'نشط' : 'غير نشط',
            'inactive_date' => $project->inactive_date ? $project->inactive_date->format('Y-m-d') : null,
            'total_salaries' => $totalSalaries,
            'employee_count' => $employeeCount,
            'start_month' => $actualStartMonth,
            'end_month' => $actualEndMonth,
            'has_data' => !empty($reportDetails),
        ];

        $projects = Project::active()->whereIn('id', $projectIds)->orderBy('name')->get();
        return view('project_costs', compact('projects', 'summary', 'reportDetails'));
    }
}