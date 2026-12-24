<?php
// app/Http/Controllers/OwnerDashboardController.php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Project;
use App\Models\PayrollApproval;
use App\Models\PayrollEmployeeSnapshot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class OwnerDashboardController extends Controller
{
    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        if (empty($projectIds)) {
            return view('OwnerDashboard.OwnerDashboard', [
                'projects' => [],
                'selectedProjectId' => null,
                'stats' => (object)[],
                'employees' => collect(),
                'nationalities' => collect(),
                'expiringContracts' => collect(),
                'recentLeaves' => collect(),
                'excludedEmployees' => collect(),
                'totalEmployees' => 0,
                'totalWithContract' => 0,
                'totalWithoutContract' => 0,
                'payrollMonths' => collect(),
                'selectedPayroll' => null,
            ]);
        }

        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
        
        $selectedProjectId = $request->get('project_id', $projectIds[0] ?? null);
        $selectedMonth = $request->get('month', null);

        $data = $this->getDashboardData($selectedProjectId, $selectedMonth);

        return view('OwnerDashboard.OwnerDashboard', array_merge($data, [
            'projects' => $projects,
            'selectedProjectId' => $selectedProjectId,
        ]));
    }

    private function getDashboardData($projectId, $selectedMonth = null)
    {
        $data = [
            'stats' => (object)[],
            'employees' => collect(),
            'nationalities' => collect(),
            'expiringContracts' => collect(),
            'recentLeaves' => collect(),
            'excludedEmployees' => collect(),
            'totalEmployees' => 0,
            'totalWithContract' => 0,
            'totalWithoutContract' => 0,
            'payrollMonths' => collect(),
            'selectedPayroll' => null,
        ];

        if (!$projectId) {
            return $data;
        }

        // جلب بيانات الموظفين
        $employees = Employee::where('project_id', $projectId)
            ->where('is_active', true)
            ->with(['department', 'project'])
            ->get();

        $data['employees'] = $employees;
        $total = $employees->count();

        // الإحصائيات الأساسية
        $data['stats'] = (object) [
            'total' => $total,
            'with_contract' => $employees->where('has_contract', true)->count(),
            'without_contract' => $employees->where('has_contract', false)->count(),
            'with_census' => $employees->whereNotNull('census_card_issue_date')
                ->where('census_card_issue_date', '!=', '')
                ->count(),
            'total_salary_lyd' => $employees->where('currency', 'LYD')->sum('base_salary'),
            'total_salary_usd' => $employees->where('currency', 'USD')->sum('base_salary'),
            'vip' => $employees->where('employee_type', 'vip')->count(),
            'normal' => $employees->where('employee_type', 'normal')->count(),
            'excluded' => $employees->where('employee_type', 'excluded')->count(),
            'insured' => $employees->where('insured', 'yes')->count(),
            'not_insured' => $employees->where('insured', 'no')->count(),
            'male' => $employees->where('gender', 'male')->count(),
            'female' => $employees->where('gender', 'female')->count(),
        ];

        // إجماليات العقود
        $data['totalEmployees'] = $total;
        $data['totalWithContract'] = $employees->where('has_contract', true)->count();
        $data['totalWithoutContract'] = $employees->where('has_contract', false)->count();

        // أهم 6 جنسيات
        $data['nationalities'] = $employees->groupBy('nationality')
            ->map(function ($group) use ($total) {
                return (object) [
                    'name' => $group->first()->nationality ?? 'غير محدد',
                    'count' => $group->count(),
                    'percentage' => $total > 0 ? round(($group->count() / $total) * 100, 1) : 0,
                ];
            })
            ->sortByDesc('count')
            ->take(6)
            ->values();

        // الموظفين المستثنيين و VIP
        $data['excludedEmployees'] = $employees
            ->whereIn('employee_type', ['excluded', 'vip'])
            ->values();

        // ===== بيانات الرواتب والاعتمادات =====
        $payrollMonths = PayrollApproval::where('project_id', $projectId)
            ->where('status', 'approved')
            ->orderBy('month', 'desc')
            ->get()
            ->map(function ($item) {
                return (object) [
                    'value' => $item->month,
                    'label' => Carbon::parse($item->month . '-01')->format('F Y'),
                    'data' => $item
                ];
            });

        $data['payrollMonths'] = $payrollMonths;

        $parseCurrencyBreakdown = function($data) {
            if (is_null($data)) {
                return null;
            }
            if (is_string($data)) {
                return json_decode($data, true);
            }
            if (is_array($data)) {
                return $data;
            }
            return null;
        };

        // ===== دالة لحساب إجماليات الرواتب لكل عملة من الـ Snapshots =====
        $calculateSalaryTotalsByCurrency = function($projectId, $month) {
            $totals = [
                'LYD' => [
                    'base_salary' => 0,
                    'allowances' => 0,
                    'penalties' => 0,
                    'advances' => 0,
                    'bonuses' => 0,
                    'meal_allowance' => 0,
                    'net_salary' => 0,
                    'count' => 0,
                ],
                'USD' => [
                    'base_salary' => 0,
                    'allowances' => 0,
                    'penalties' => 0,
                    'advances' => 0,
                    'bonuses' => 0,
                    'meal_allowance' => 0,
                    'net_salary' => 0,
                    'count' => 0,
                ]
            ];

            $snapshots = PayrollEmployeeSnapshot::whereHas('approval', function($query) use ($projectId, $month) {
                $query->where('project_id', $projectId)
                    ->where('month', $month)
                    ->where('status', 'approved');
            })->get();

            foreach ($snapshots as $snapshot) {
                $currency = $snapshot->currency ?? 'LYD';
                
                if ($currency === 'LYD') {
                    $totals['LYD']['base_salary'] += $snapshot->base_salary ?? 0;
                    $totals['LYD']['allowances'] += $snapshot->total_allowances ?? 0;
                    $totals['LYD']['penalties'] += $snapshot->total_penalties ?? 0;
                    $totals['LYD']['advances'] += $snapshot->total_advances ?? 0;
                    $totals['LYD']['bonuses'] += $snapshot->total_bonuses ?? 0;
                    $totals['LYD']['meal_allowance'] += $snapshot->meal_allowance ?? 0;
                    $totals['LYD']['net_salary'] += $snapshot->net_salary ?? 0;
                    $totals['LYD']['count']++;
                } else {
                    $meal = \App\Support\MealAllowanceAmounts::fromRow($snapshot);
                    $totals['USD']['base_salary'] += $snapshot->base_salary ?? 0;
                    $totals['USD']['allowances'] += $snapshot->total_allowances ?? 0;
                    $totals['USD']['penalties'] += $snapshot->total_penalties ?? 0;
                    $totals['USD']['advances'] += $snapshot->total_advances ?? 0;
                    $totals['USD']['bonuses'] += $snapshot->total_bonuses ?? 0;
                    if ($meal['separate']) {
                        $totals['LYD']['meal_allowance'] += $meal['lyd'];
                        $totals['LYD']['net_salary'] += $meal['lyd'];
                    } else {
                        $totals['USD']['meal_allowance'] += $meal['usd'];
                    }
                    $totals['USD']['net_salary'] += $snapshot->net_salary ?? 0;
                    $totals['USD']['count']++;
                }
            }

            return $totals;
        };

        if ($selectedMonth) {
            $payrolls = PayrollApproval::where('project_id', $projectId)
                ->where('month', $selectedMonth)
                ->where('status', 'approved')
                ->get();
            $payroll = $payrolls->first();
            
            if ($payroll) {
                $currencyBreakdown = $parseCurrencyBreakdown($payroll->currency_breakdown);
                
                // حساب إجماليات الرواتب لكل عملة
                $salaryTotals = $calculateSalaryTotalsByCurrency($projectId, $selectedMonth);
                
                $data['selectedPayroll'] = (object) [
                    'id' => $payroll->id,
                    'month' => $payroll->month,
                    'project_id' => $payroll->project_id,
                    'total_base_salary' => $payrolls->sum('total_base_salary'),
                    'total_allowances' => $payrolls->sum('total_allowances'),
                    'total_penalties' => $payrolls->sum('total_penalties'),
                    'total_advances' => $payrolls->sum('total_advances'),
                    'total_bonuses' => $payrolls->sum('total_bonuses'),
                    'net_salary' => $payrolls->sum('net_salary'),
                    'currency_breakdown' => $currencyBreakdown,
                    'currency_breakdown_lyd' => $payroll->currency_breakdown_lyd,
                    'exchange_rate' => $payroll->exchange_rate,
                    'employee_count' => $payrolls->sum('employee_count'),
                    'active_employee_count' => $payrolls->sum('active_employee_count'),
                    'inactive_employee_count' => $payrolls->sum('inactive_employee_count'),
                    'excluded_count' => $payrolls->sum('excluded_count'),
                    'approved_by' => $payroll->approved_by,
                    'approved_at' => $payroll->approved_at,
                    'status' => $payroll->status,
                    'notes' => $payroll->notes,
                    'has_exchange_rate' => $payroll->has_exchange_rate,
                    // إجماليات كل عملة
                    'totals_lyd' => (object) $salaryTotals['LYD'],
                    'totals_usd' => (object) $salaryTotals['USD'],
                ];
            }
        } else {
            if ($payrollMonths->isNotEmpty()) {
                $firstMonth = $payrollMonths->first();
                $payrolls = PayrollApproval::where('project_id', $projectId)
                    ->where('month', $firstMonth->value)
                    ->where('status', 'approved')
                    ->get();
                $payroll = $payrolls->first();
                
                if ($payroll) {
                    $currencyBreakdown = $parseCurrencyBreakdown($payroll->currency_breakdown);
                    
                    // حساب إجماليات الرواتب لكل عملة
                    $salaryTotals = $calculateSalaryTotalsByCurrency($projectId, $firstMonth->value);
                    
                    $data['selectedPayroll'] = (object) [
                        'id' => $payroll->id,
                        'month' => $payroll->month,
                        'project_id' => $payroll->project_id,
                        'total_base_salary' => $payrolls->sum('total_base_salary'),
                        'total_allowances' => $payrolls->sum('total_allowances'),
                        'total_penalties' => $payrolls->sum('total_penalties'),
                        'total_advances' => $payrolls->sum('total_advances'),
                        'total_bonuses' => $payrolls->sum('total_bonuses'),
                        'net_salary' => $payrolls->sum('net_salary'),
                        'currency_breakdown' => $currencyBreakdown,
                        'currency_breakdown_lyd' => $payroll->currency_breakdown_lyd,
                        'exchange_rate' => $payroll->exchange_rate,
                        'employee_count' => $payrolls->sum('employee_count'),
                        'active_employee_count' => $payrolls->sum('active_employee_count'),
                        'inactive_employee_count' => $payrolls->sum('inactive_employee_count'),
                        'excluded_count' => $payrolls->sum('excluded_count'),
                        'approved_by' => $payroll->approved_by,
                        'approved_at' => $payroll->approved_at,
                        'status' => $payroll->status,
                        'notes' => $payroll->notes,
                        'has_exchange_rate' => $payroll->has_exchange_rate,
                        // إجماليات كل عملة
                        'totals_lyd' => (object) $salaryTotals['LYD'],
                        'totals_usd' => (object) $salaryTotals['USD'],
                    ];
                }
            }
        }

        return $data;
    }

    public function getEmployeeSalaryDetails(Request $request)
    {
        $employeeId = $request->get('employee_id');
        $month = $request->get('month');
        $projectId = $request->get('project_id');
        
        if (!$employeeId || !$month || !$projectId) {
            return response()->json(['error' => 'بيانات غير مكتملة'], 400);
        }
        
        $snapshot = PayrollEmployeeSnapshot::where('employee_id', $employeeId)
            ->where('month', $month)
            ->whereHas('approval', function($query) use ($projectId) {
                $query->where('project_id', $projectId)
                    ->where('status', 'approved');
            })
            ->first();
        
        if (!$snapshot) {
            return response()->json(['error' => 'لا توجد بيانات مرتب لهذا الشهر'], 404);
        }
        
        $employee = Employee::find($employeeId);
        
        return response()->json([
            'id' => $snapshot->id,
            'employee_id' => $employeeId,
            'employee_name' => $snapshot->employee_name ?? ($employee ? $employee->name : ''),
            'department_name' => $snapshot->department_name ?? ($employee && $employee->department ? $employee->department->name : ''),
            'month' => $snapshot->month,
            'base_salary' => $snapshot->base_salary ?? 0,
            'total_allowances' => $snapshot->total_allowances ?? 0,
            'total_penalties' => $snapshot->total_penalties ?? 0,
            'total_advances' => $snapshot->total_advances ?? 0,
            'total_bonuses' => $snapshot->total_bonuses ?? 0,
            'net_salary' => $snapshot->net_salary ?? 0,
            'currency' => $snapshot->currency ?? 'LYD',
            'attendance_days' => $snapshot->attendance_days ?? 0,
            'absence_days' => $snapshot->absence_days ?? 0,
            'is_active' => $snapshot->is_active ?? true,
            'snapshot_data' => $snapshot->snapshot_data,
            'notes' => $snapshot->notes,
            'base_salary_in_lyd' => $snapshot->base_salary_in_lyd ?? 0,
            'net_salary_in_lyd' => $snapshot->net_salary_in_lyd ?? 0,
            'meal_allowance' => $snapshot->meal_allowance ?? 0,
            'meal_allowance_in_lyd' => $snapshot->meal_allowance_in_lyd ?? 0,
            'meal_amount_per_day' => $snapshot->meal_amount_per_day ?? 0,
            'actual_attendance_days_for_meal' => $snapshot->actual_attendance_days_for_meal ?? 0,
        ]);
    }

    public function getEmployeeSalaryHistory(Request $request)
{
    $employeeId = $request->get('employee_id');
    $projectId = $request->get('project_id');
    
    if (!$employeeId || !$projectId) {
        return response()->json(['error' => 'بيانات غير مكتملة'], 400);
    }
    
    $snapshots = PayrollEmployeeSnapshot::where('employee_id', $employeeId)
        ->whereHas('approval', function($query) use ($projectId) {
            $query->where('project_id', $projectId)
                ->where('status', 'approved');
        })
        ->orderBy('month', 'desc')
        ->get();
    
    $history = [];
    $currency = 'LYD';
    
    foreach ($snapshots as $snapshot) {
        $monthName = Carbon::parse($snapshot->month . '-01')->translatedFormat('F Y');
        
        // تحديد العملة
        if ($snapshot->currency) {
            $currency = $snapshot->currency;
        }
        
        $history[] = [
            'month' => $snapshot->month,
            'month_name' => $monthName,
            'base_salary' => (float)($snapshot->base_salary ?? 0),
            'total_allowances' => (float)($snapshot->total_allowances ?? 0),
            'total_penalties' => (float)($snapshot->total_penalties ?? 0),
            'total_advances' => (float)($snapshot->total_advances ?? 0),
            'total_bonuses' => (float)($snapshot->total_bonuses ?? 0),
            'net_salary' => (float)($snapshot->net_salary ?? 0),
            'currency' => $snapshot->currency ?? 'LYD',
            'attendance_days' => (int)($snapshot->attendance_days ?? 0),
            'absence_days' => (int)($snapshot->absence_days ?? 0),
            'is_active' => $snapshot->is_active ?? true,
            'meal_allowance' => (float)($snapshot->meal_allowance ?? 0),
            'meal_allowance_in_lyd' => (float)($snapshot->meal_allowance_in_lyd ?? 0),
            'meal_amount_per_day' => (float)($snapshot->meal_amount_per_day ?? 0),
            'actual_attendance_days_for_meal' => (int)($snapshot->actual_attendance_days_for_meal ?? 0),
        ];
    }
    
    $employee = Employee::find($employeeId);
    
    return response()->json([
        'employee_name' => $employee ? $employee->name : '',
        'employee_id' => $employeeId,
        'department_name' => $employee && $employee->department ? $employee->department->name : '',
        'currency' => $currency,
        'history' => $history,
        'snapshots_count' => count($history),
    ]);
}

    public function searchEmployeesForSalary(Request $request)
    {
        $projectId = $request->get('project_id');
        $searchTerm = $request->get('term', '');
        
        if (!$projectId) {
            return response()->json([]);
        }
        
        $employees = Employee::where('project_id', $projectId)
            ->where('is_active', true)
            ->where(function($query) use ($searchTerm) {
                if ($searchTerm) {
                    $query->where('name', 'like', "%{$searchTerm}%")
                        ->orWhere('id', 'like', "%{$searchTerm}%");
                }
            })
            ->with(['department'])
            ->limit(20)
            ->get();
        
        $results = [];
        foreach ($employees as $emp) {
            $hasSalary = PayrollEmployeeSnapshot::where('employee_id', $emp->id)
                ->whereHas('approval', function($q) use ($projectId) {
                    $q->where('project_id', $projectId)
                        ->where('status', 'approved');
                })
                ->exists();
            
            if ($hasSalary) {
                $results[] = [
                    'id' => $emp->id,
                    'name' => $emp->name,
                    'employee_id' => $emp->employee_id,
                    'department_name' => $emp->department ? $emp->department->name : '',
                    'photo' => $emp->photo,
                    'job_title' => $emp->job_title,
                ];
            }
        }
        
        return response()->json($results);
    }
}