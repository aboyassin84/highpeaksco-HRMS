<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Project;
use App\Models\Department;
use App\Models\Payroll;
use App\Models\EmployeePenalty;
use App\Models\EmployeeBonus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SalaryBulkAction extends Controller
{
    public function salaryBulkAction(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        $projects = Project::whereIn('id', $projectIds)->get();
        $departments = Department::whereIn('id', Employee::whereIn('project_id', $projectIds)->pluck('department_id'))->get();

        $selectedProject = null;
        $selectedDepartment = null;
        $employees = collect();

        if ($request->filled('project_id')) {
            $selectedProject = $request->project_id;
            $query = Employee::with(['project', 'department', 'shift'])
                ->whereIn('project_id', $projectIds)
                ->where('project_id', $selectedProject)
                ->where('is_active', 1);

            if ($request->filled('department_id')) {
                $selectedDepartment = $request->department_id;
                $query->where('department_id', $selectedDepartment);
            }

            $employees = $query->orderBy('name')->get()->map(function ($emp) {
                $emp->last_attendance = $emp->attendances()->max('date');
                return $emp;
            });
        }

        return view('bulk-action', compact('projects', 'departments', 'employees', 'selectedProject', 'selectedDepartment'));
    }

    public function storeBulkPenaltyOrBonus(Request $request)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        $validator = Validator::make($request->all(), [
            'employee_ids' => 'required|array',
            'employee_ids.*' => 'exists:employees,id',
            'action_type' => 'required|in:penalty,bonus',
            'notes' => 'required|string|max:255',
            'type' => 'required|in:percentage,hourly_percentage,fixed',
            'percentage' => 'nullable|required_if:type,percentage|numeric|in:0.25,0.5,1,1.5,2',
            'hourly_percentage' => 'nullable|required_if:type,hourly_percentage|numeric|min:0.01',
            'hours' => 'nullable|required_if:type,hourly_percentage|numeric|min:1',
            'fixed_amount' => 'nullable|required_if:type,fixed|numeric|min:0.01',
            'month' => 'required|date_format:Y-m',
            'action_date' => 'required|date|before_or_equal:today',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $employeeIds = $request->employee_ids;
        $employees = Employee::whereIn('id', $employeeIds)
            ->whereIn('project_id', $projectIds)
            ->get();

        if ($employees->count() !== count($employeeIds)) {
            return back()->withErrors(['employee_ids' => 'بعض الموظفين غير مصرح لك بالوصول إليهم.'])->withInput();
        }

        $month = $request->month;

        $isClosed = Payroll::where('month', $month)
            ->where('status', 'finalized')
            ->exists();

        if ($isClosed) {
            return back()->withErrors(['month' => 'لا يمكن إضافة عملية لأن هذا الشهر تم اعتماده مسبقًا.'])->withInput();
        }

        DB::beginTransaction();
        try {
            $createdRecords = [];
            $appliedDate = Carbon::parse($request->action_date); // تم استخدام التاريخ المدخل

            foreach ($employees as $employee) {
                $amount = 0;
                $notes = trim($request->notes);
                $baseSalary = $employee->base_salary;
                $shiftHours = $employee->shift ? $employee->shift->hours : 8;

                if ($request->type === 'percentage') {
                    $dailyRate = $baseSalary / 30;
                    $amount = round($dailyRate * $request->percentage, 2);
                    $desc = $this->getDayText($request->percentage);
                    $notes .= " ({$desc})";
                } elseif ($request->type === 'hourly_percentage') {
                    $hourlyRate = $baseSalary / 30 / $shiftHours;
                    $amount = round($hourlyRate * $request->hourly_percentage * $request->hours, 2);
                    $notes .= " ({$request->hourly_percentage} ساعة × {$request->hours} ساعة)";
                } elseif ($request->type === 'fixed') {
                    $amount = $request->fixed_amount;
                }

                if ($amount <= 0) {
                    continue;
                }

                if ($request->action_type === 'penalty') {
                    EmployeePenalty::create([
                        'employee_id' => $employee->id,
                        'attendance_id' => null,
                        'amount' => $amount,
                        'applied_date' => $appliedDate,
                        'notes' => $notes,
                    ]);
                } else {
                    EmployeeBonus::create([
                        'employee_id' => $employee->id,
                        'attendance_id' => null,
                        'amount' => $amount,
                        'applied_date' => $appliedDate,
                        'notes' => $notes,
                        'bonus_type' => 'manual',
                    ]);
                }

                $createdRecords[] = [
                    'employee_name' => $employee->name,
                    'amount' => $amount,
                    'type' => $request->action_type,
                ];
            }

            DB::commit();

            return back()->with('success', 'تمت إضافة ' . ($request->action_type === 'penalty' ? 'الخصومات' : 'المكافآت') . ' بنجاح لـ ' . count($createdRecords) . ' موظفًا.');

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('فشل في إضافة خصم/مكافأة جماعية: ' . $e->getMessage());
            return back()->withErrors(['error' => 'حدث خطأ أثناء المعالجة.'])->withInput();
        }
    }

    private function getDayText($percentage)
    {
        switch ($percentage) {
            case 0.25: return 'ربع يوم';
            case 0.5: return 'نصف يوم';
            case 1: return 'يوم';
            case 1.5: return 'يوم ونص';
            case 2: return 'يومين';
            default: return $percentage . ' يوم';
        }
    }

    public function getBulkEmployees(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        $projectId = $request->query('project_id');
        $departmentId = $request->query('department_id');

        if (!$projectId || !in_array($projectId, $projectIds)) {
            return response()->json(['error' => 'غير مصرح'], 403);
        }

        $query = Employee::with(['department', 'shift'])
            ->where('project_id', $projectId)
            ->where('is_active', 1)
            ->orderBy('name');

        if ($departmentId) {
            $query->where('department_id', $departmentId);
        }

        $employees = $query->get()->map(function ($emp) {
            $emp->last_attendance = $emp->attendances()->max('date');
            return $emp;
        });

        if ($employees->isEmpty()) {
            return '<div class="alert alert-info text-center py-3">لا يوجد موظفون نشطون في هذا المشروع والقسم.</div>';
        }

        return response()->json($employees);
    }
}