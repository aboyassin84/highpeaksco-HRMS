<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeTraining;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class EmployeeTrainingController extends Controller
{
    /**
     * عرض تقرير التعيينات الشهرية مع التبويبات
     */
    public function monthlyRecruitment(Request $request)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();

        if (empty($projectIds)) {
            return redirect()->route('employees.index')->with('error', 'غير مصرح لك 🚫');
        }

        $projects = Project::whereIn('id', $projectIds)->get();

        $month = $request->get('month', now()->format('Y-m'));
        $selectedProject = $request->get('project_id', 'all');

        $startDate = \Carbon\Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = \Carbon\Carbon::createFromFormat('Y-m', $month)->endOfMonth();

        $employeesQuery = Employee::with(['project', 'department'])
            ->whereIn('project_id', $projectIds)
            ->whereBetween('hire_date', [$startDate, $endDate]);

        if ($selectedProject && $selectedProject !== 'all') {
            $employeesQuery->where('project_id', $selectedProject);
        }

        $employees = $employeesQuery->orderBy('hire_date', 'desc')->get();

        $employeeIds = $employees->pluck('id')->toArray();
        $trainings = EmployeeTraining::whereIn('employee_id', $employeeIds)
            ->get()
            ->keyBy('employee_id');

        $employeesData = $employees->map(function($employee) use ($trainings) {
            $training = $trainings->get($employee->id);
            
            $data = [
                'id' => $employee->id,
                'name' => $employee->name,
                'project_name' => $employee->project->name ?? '-',
                'department_name' => $employee->department->name ?? '-',
                'hire_date' => $employee->hire_date ? \Carbon\Carbon::parse($employee->hire_date)->format('d/m/Y') : '-',
                'hire_date_raw' => $employee->hire_date ? \Carbon\Carbon::parse($employee->hire_date)->format('Y-m-d') : date('Y-m-d'),
                'job_title' => $employee->job_title ?? '-',
                'has_training' => false,
                'employment_type' => null,
                'training_duration' => null,
                'training_end_date' => null,
                'remaining_days' => null,
                'progress' => null,
                'notes' => null,
                'status' => 'pending',
                'training_id' => null,
            ];

            if ($training) {
                $data['has_training'] = true;
                $data['employment_type'] = $training->employment_type;
                $data['training_duration'] = $training->training_duration_months;
                $data['training_end_date'] = $training->training_end_date;
                $data['notes'] = $training->notes;
                $data['training_id'] = $training->id;
                
                if ($training->employment_type === 'training') {
                    $data['status'] = 'training';
                    $data['remaining_days'] = $training->remaining_days;
                    $data['progress'] = $training->training_progress;
                } else {
                    $data['status'] = 'permanent';
                }
            }

            return $data;
        });

        $grouped = [
            'pending' => $employeesData->filter(fn($e) => $e['status'] === 'pending'),
            'training' => $employeesData->filter(fn($e) => $e['status'] === 'training'),
            'permanent' => $employeesData->filter(fn($e) => $e['status'] === 'permanent'),
        ];

        return view('employee-trainings.index', compact(
            'projects', 
            'employeesData', 
            'grouped',
            'month', 
            'selectedProject',
            'startDate',
            'endDate'
        ));
    }

    /**
     * حفظ بيانات التدريب (إضافة أو تحديث)
     */
    public function saveRecruitment(Request $request)
    {
        try {
            Log::info('محاولة حفظ بيانات التدريب', $request->all());

            $validated = $request->validate([
                'employee_id' => 'required|exists:employees,id',
                'employment_type' => 'required|in:training,permanent',
                'training_duration_months' => 'required_if:employment_type,training|integer|in:1,2,3|nullable',
                'hire_date' => 'required|date',
                'notes' => 'nullable|string',
            ]);

            Log::info('البيانات بعد التحقق', $validated);

            // استخدام updateOrCreate للإضافة أو التحديث
            $training = EmployeeTraining::updateOrCreate(
                ['employee_id' => $validated['employee_id']],
                [
                    'employment_type' => $validated['employment_type'],
                    'hire_date' => $validated['hire_date'],
                    'notes' => $validated['notes'] ?? null,
                    'created_by' => Auth::id(),
                    'training_duration_months' => $validated['employment_type'] === 'training' 
                        ? ($validated['training_duration_months'] ?? 3) 
                        : 0,
                    'training_end_date' => $validated['employment_type'] === 'training'
                        ? \Carbon\Carbon::parse($validated['hire_date'])->addMonths($validated['training_duration_months'] ?? 3)
                        : null,
                ]
            );

            Log::info('تم حفظ البيانات بنجاح', ['id' => $training->id]);

            // إرجاع استجابة مع إعادة التوجيه
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => '✅ تم الحفظ بنجاح',
                    'redirect' => route('monthly.recruitment', [
                        'month' => $request->get('month', date('Y-m')),
                        'project_id' => $request->get('project_id', 'all')
                    ])
                ]);
            }

            // إذا لم يكن طلب AJAX، يتم التوجيه مباشرة
            return redirect()->route('monthly.recruitment', [
                'month' => $request->get('month', date('Y-m')),
                'project_id' => $request->get('project_id', 'all')
            ])->with('success', '✅ تم الحفظ بنجاح');

        } catch (\Exception $e) {
            Log::error('خطأ في حفظ البيانات', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'حدث خطأ: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }
}