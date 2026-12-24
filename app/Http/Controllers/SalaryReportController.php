<?php
// app/Http/Controllers/SalaryReportController.php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Project;
use App\Models\Department;
use App\Models\PayrollEmployeeSnapshot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SalaryReportController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return redirect()->route('login');
            }
            
            $allowedRoles = ['admin', 'purchase_manager', 'مدير الشؤون الادارية', 'مدير الإدارة المالية'];
            if (!in_array($user->role, $allowedRoles)) {
                return view('reports.salary.employee_salary_report', [
                    'error' => 'غير مصرح لك بالوصول إلى هذا التقرير',
                    'projects' => collect(),
                    'employees' => collect(),
                    'employeeData' => null,
                    'salaryReports' => [],
                    'selectedProjectId' => null,
                    'selectedEmployeeId' => null,
                    'startMonth' => null,
                    'endMonth' => null,
                ]);
            }
            
            $projectIds = $user->projects()->pluck('project_id')->toArray();
            $projectIds = is_array($projectIds) ? $projectIds : [];
            
            $projects = Project::whereIn('id', $projectIds)
                ->where('is_active', true)
                ->select('id', 'name')
                ->orderBy('name')
                ->get();
            
            $selectedProjectId = $request->input('project_id');
            $selectedEmployeeId = $request->input('employee_id');
            $startMonth = $request->input('start_month');
            $endMonth = $request->input('end_month');
            
            // Default: آخر 4 أشهر
            if (!$startMonth || !$endMonth) {
                $endMonth = Carbon::now()->format('Y-m');
                $startMonth = Carbon::now()->subMonths(4)->format('Y-m');
            }
            
            // جلب الموظفين للمشروع
            $employees = collect();
            if ($selectedProjectId && in_array($selectedProjectId, $projectIds)) {
                $employees = Employee::where('project_id', $selectedProjectId)
                    ->with(['department'])
                    ->orderByRaw("CASE WHEN is_active = 1 THEN 0 ELSE 1 END")
                    ->orderBy('name')
                    ->get();
            }
            
            $employeeData = null;
            $salaryReports = [];
            
            if ($selectedEmployeeId && $selectedProjectId) {
                $employee = Employee::with(['department', 'project'])
                    ->find($selectedEmployeeId);
                
                if ($employee && $employee->project_id == $selectedProjectId) {
                    $employeeData = $employee;
                    
                    $startDate = Carbon::parse($startMonth)->startOfMonth()->format('Y-m-d');
                    $endDate = Carbon::parse($endMonth)->endOfMonth()->format('Y-m-d');
                    
                    $snapshots = PayrollEmployeeSnapshot::where('employee_id', $selectedEmployeeId)
                        ->whereBetween('month', [$startDate, $endDate])
                        ->orderBy('month', 'desc')
                        ->get();
                    
                    foreach ($snapshots as $snapshot) {
                        $salaryReports[] = $this->getSalaryReportFromSnapshot($snapshot, $employee);
                    }
                }
            }
            
            return view('reports.salary.employee_salary_report', compact(
                'projects',
                'employees',
                'employeeData',
                'salaryReports',
                'selectedProjectId',
                'selectedEmployeeId',
                'startMonth',
                'endMonth'
            ));
            
        } catch (\Exception $e) {
            \Log::error('Error: ' . $e->getMessage());
            return view('reports.salary.employee_salary_report', [
                'error' => 'حدث خطأ: ' . $e->getMessage(),
                'projects' => collect(),
                'employees' => collect(),
                'employeeData' => null,
                'salaryReports' => [],
                'selectedProjectId' => null,
                'selectedEmployeeId' => null,
                'startMonth' => null,
                'endMonth' => null,
            ]);
        }
    }
    
    private function getSalaryReportFromSnapshot($snapshot, $employee)
    {
        $approval = $snapshot->approval;
        $snapshotData = is_array($snapshot->snapshot_data) 
            ? $snapshot->snapshot_data 
            : json_decode($snapshot->snapshot_data, true);
        
        $month = Carbon::parse($snapshot->month)->format('Y-m');
        
        return [
            'month' => $month,
            'month_name' => Carbon::parse($month)->translatedFormat('F Y'),
            'approved_at' => $approval->approved_at ?? null,
            
            'employee_name' => $snapshot->employee_name ?? $employee->name,
            'employee_id' => $snapshot->employee_id,
            'department_name' => $snapshot->department_name ?? $employee->department->name ?? '-',
            'project_name' => $snapshot->project_name ?? $employee->project->name ?? '-',
            'is_active' => $snapshot->is_active ?? $employee->is_active,
            'currency' => $snapshot->currency ?? $employee->currency ?? 'LYD',
            'base_salary' => $snapshot->base_salary ?? $employee->base_salary,
            'original_base_salary' => $snapshot->original_base_salary ?? $employee->base_salary,
            
            'housing_allowance' => $snapshotData['housing_allowance'] ?? 0,
            'transportation_allowance' => $snapshotData['transportation_allowance'] ?? 0,
            'food_allowance' => $snapshotData['food_allowance'] ?? 0,
            'other_allowances' => $snapshotData['other_allowances'] ?? 0,
            'total_allowances' => $snapshot->total_allowances ?? 0,
            
            'overtime_hours' => $snapshotData['overtime_hours'] ?? 0,
            'overtime_amount' => $snapshotData['overtime_amount'] ?? 0,
            
            'bonus_amount' => $snapshot->total_bonuses ?? 0,
            'bonuses_details' => $snapshotData['bonuses_details'] ?? [],
            
            'absence_days' => $snapshot->absence_days ?? 0,
            'absence_deduction' => $snapshotData['absence_deduction'] ?? 0,
            'late_deduction' => $snapshotData['late_deduction'] ?? 0,
            'penalties_amount' => $snapshot->total_penalties ?? 0,
            'penalties_details' => $snapshotData['penalties_details'] ?? [],
            
            'total_exempted_penalties' => $snapshotData['total_exempted_penalties'] ?? 0,
            'exempted_penalty_types' => $snapshotData['exempted_penalty_types'] ?? [],
            
            'social_security' => $snapshotData['social_security'] ?? 0,
            'income_tax' => $snapshotData['income_tax'] ?? 0,
            'total_deductions' => $snapshotData['total_deductions'] ?? 0,
            
            'meal_allowance' => $snapshot->meal_allowance ?? 0,
            'meal_allowance_in_lyd' => $snapshot->meal_allowance_in_lyd ?? 0,
            'meal_amount_per_day' => $snapshot->meal_amount_per_day ?? 0,
            'actual_attendance_days_for_meal' => $snapshot->actual_attendance_days_for_meal ?? 0,
            
            'total_advances' => $snapshot->total_advances ?? 0,
            'advances_details' => $snapshotData['advances_details'] ?? [],
            'allowances_details' => $snapshotData['allowances_details'] ?? [],
            'leave_details' => $snapshotData['leave_details'] ?? [],
            
            'actual_working_days' => $snapshot->attendance_days ?? 0,
            'net_salary' => $snapshot->net_salary ?? 0,
            
            'excluded_from_payroll' => $snapshot->excluded_from_payroll ?? false,
            'exclusion_reason' => $snapshotData['exclusion_reason'] ?? null,
            
            'hire_date' => $snapshot->hire_date ?? $employee->hire_date,
            'last_attendance_date' => $snapshot->last_attendance_date ?? null,
        ];
    }
}