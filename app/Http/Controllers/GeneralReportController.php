<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Attendance;
use App\Models\EmployeePenalty;
use App\Models\EmployeeBonus;
use App\Models\Allowance;
use App\Models\Advance;
use App\Models\Holiday;
use App\Models\Setting;
use App\Models\LeaveRequest;
use App\Models\Payroll;
use App\Models\Department;
use App\Models\Project;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class GeneralReportController extends Controller
{
    /**
     * Display the general payroll report.
     */
    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        // Default values
        $periodType = $request->query('period_type', 'month');
        $month = $request->query('month', now()->format('Y-m'));
        $year = $request->query('year', now()->year);
        $employeeId = $request->query('employee_id');

        // Validate inputs
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = now()->format('Y-m');
        }
        if (!preg_match('/^\d{4}$/', $year) || $year < 2000 || $year > now()->year + 1) {
            $year = now()->year;
        }
        if (!in_array($periodType, ['month', 'year'])) {
            $periodType = 'month';
        }

        // Fetch employees for filter
        $employees = Employee::whereIn('project_id', $projectIds)
            ->select('id', 'name')
            ->get();

        // If user has no projects or no employees, return empty data
        if (empty($projectIds) || $employees->isEmpty()) {
            return view('general_report', [
                'reportData' => [
                    'employee_stats' => [],
                    'total_base_salaries' => 0,
                    'total_allowances' => 0,
                    'total_advances' => 0,
                    'total_penalties' => 0,
                    'total_bonuses' => 0,
                    'total_net_salaries' => 0,
                ],
                'employees' => [],
                'month' => $month,
                'year' => $year,
                'periodType' => $periodType,
                'employeeId' => $employeeId,
            ]);
        }

        // Log query for debugging
        Log::info('General Report Index Queries', [
            'user_id' => $user->id,
            'project_ids' => $projectIds,
            'period_type' => $periodType,
            'month' => $month,
            'year' => $year,
            'employee_id' => $employeeId,
        ]);

        // Calculate report data
        $reportData = $periodType === 'month'
            ? $this->calculateMonthlyReport($month, $employeeId, $projectIds)
            : $this->calculateYearlyReport($year, $employeeId, $projectIds);

        return view('general_report', compact(
            'reportData',
            'employees',
            'month',
            'year',
            'periodType',
            'employeeId'
        ));
    }

    /**
     * Calculate monthly report data.
     */
    private function calculateMonthlyReport($month, $employeeId, $projectIds)
    {
        $startDate = Carbon::parse($month . '-01')->startOfMonth();
        $monthEndDate = $startDate->copy()->endOfMonth();
        $endDate = min(Carbon::today(), $monthEndDate);
        $daysInMonth = $startDate->daysInMonth;

        // Fetch holidays and weekly holiday
        $holidays = Holiday::whereBetween('date', [$startDate, $monthEndDate])->pluck('date')->toArray();
        $weeklyHoliday = Setting::getWeeklyHoliday() ?? 'Friday';
        $weeklyHolidayDay = ['Friday' => 5, 'Saturday' => 6][$weeklyHoliday] ?? 5;

        Log::info('Monthly Report Calculation Parameters', [
            'month' => $month,
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'holidays' => $holidays,
            'weekly_holiday' => $weeklyHoliday,
            'project_ids' => $projectIds,
        ]);

        // Check if the month is finalized
        $isFinalized = Payroll::where('month', $month)
            ->whereIn('employee_id', function ($query) use ($projectIds) {
                $query->select('id')
                    ->from('employees')
                    ->whereIn('project_id', $projectIds);
            })
            ->where('status', 'finalized')
            ->exists();

        if ($isFinalized) {
            // Fetch finalized payroll data
            $payrollQuery = Payroll::with([
                'employee' => function ($query) {
                    $query->select('id', 'name', 'department_id', 'base_salary', 'currency', 'is_active', 'hire_date', 'project_id')
                        ->with(['department' => function ($q) {
                            $q->select('id', 'name');
                        }, 'project' => function ($q) {
                            $q->select('id', 'name');
                        }]);
                },
                'penalties',
                'bonuses',
                'allowances',
                'deductions'
            ])
                ->where('month', $month)
                ->whereIn('employee_id', function ($query) use ($projectIds) {
                    $query->select('id')
                        ->from('employees')
                        ->whereIn('project_id', $projectIds);
                });

            if ($employeeId) {
                $payrollQuery->where('employee_id', $employeeId);
            }

            $payrollRecords = $payrollQuery->get();

            $employeeStats = $payrollRecords->map(function ($record) use ($startDate, $endDate) {
                $lateDays = Attendance::where('employee_id', $record->employee_id)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->where('status', 'late')
                    ->count();

                $overtimeHours = Attendance::where('employee_id', $record->employee_id)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->sum('overtime_hours');

                return [
                    'employee_id' => $record->employee_id,
                    'employee_name' => $record->employee->name,
                    'working_days' => $record->working_days,
                    'absence_days' => $record->absence_days,
                    'late_days' => $lateDays,
                    'overtime_hours' => $overtimeHours,
                    'base_salary' => $record->base_salary,
                    'allowance_amount' => $record->total_allowances,
                    'advance_amount' => $record->total_advances,
                    'penalty_amount' => $record->total_penalties,
                    'bonus_amount' => $record->total_bonuses,
                    'net_salary' => $record->net_salary,
                    'currency' => $record->currency,
                    'penalties_details' => $record->penalties->map(function ($penalty) {
                        return [
                            'name' => $penalty->name ?? 'جزاء غير محدد',
                            'amount' => $penalty->amount,
                            'applied_date' => Carbon::parse($penalty->applied_date)->format('Y-m-d'),
                            'notes' => $penalty->notes ?? '-',
                        ];
                    })->toArray(),
                    'bonuses_details' => $record->bonuses->map(function ($bonus) {
                        return [
                            'name' => $bonus->name ?? 'مكافأة غير محددة',
                            'amount' => $bonus->amount,
                            'applied_date' => Carbon::parse($bonus->applied_date)->format('Y-m-d'),
                            'notes' => $bonus->notes ?? '-',
                        ];
                    })->toArray(),
                    'allowances_details' => $record->allowances->map(function ($allowance) {
                        return [
                            'name' => $allowance->type,
                            'amount' => $allowance->amount,
                            'applied_date' => Carbon::parse($allowance->date)->format('Y-m-d'),
                            'notes' => $allowance->notes ?? '-',
                        ];
                    })->toArray(),
                    'advances_details' => $record->deductions->map(function ($advance) {
                        return [
                            'amount' => $advance->amount,
                            'deduction_per_month' => $advance->deduction_per_month,
                            'installments_count' => $advance->installments_count,
                            'start_date' => Carbon::parse($advance->start_date)->format('Y-m'),
                            'deferred_month_list' => $advance->deferrals->map(function ($deferral) {
                                return Carbon::parse($deferral->deferred_month)->format('Y-m');
                            })->toArray(),
                        ];
                    })->toArray(),
                ];
            })->toArray();
        } else {
            // Calculate payroll dynamically
            $employeeStats = $this->calculatePayroll($month, $employeeId, null, null, $projectIds);
        }

        // Calculate totals
        $totals = [
            'total_base_salaries' => collect($employeeStats)->sum('base_salary'),
            'total_allowances' => collect($employeeStats)->sum('allowance_amount'),
            'total_advances' => collect($employeeStats)->sum('advance_amount'),
            'total_penalties' => collect($employeeStats)->sum('penalty_amount'),
            'total_bonuses' => collect($employeeStats)->sum('bonus_amount'),
            'total_net_salaries' => collect($employeeStats)->sum('net_salary'),
        ];

        Log::info('Monthly Report Totals', array_merge($totals, [
            'month' => $month,
            'employee_id' => $employeeId,
            'project_ids' => $projectIds,
        ]));

        return array_merge(['employee_stats' => $employeeStats], $totals);
    }

    /**
     * Calculate yearly report data.
     */
    private function calculateYearlyReport($year, $employeeId, $projectIds)
    {
        $employeeStats = [];
        $months = collect(range(1, 12))->map(function ($month) use ($year) {
            return sprintf('%d-%02d', $year, $month);
        });

        foreach ($months as $month) {
            $monthlyData = $this->calculatePayroll($month, $employeeId, null, null, $projectIds);
            foreach ($monthlyData as $data) {
                $employeeId = $data['employee_id'];
                if (!isset($employeeStats[$employeeId])) {
                    $employeeStats[$employeeId] = [
                        'employee_id' => $data['employee_id'],
                        'employee_name' => $data['employee_name'],
                        'working_days' => 0,
                        'absence_days' => 0,
                        'late_days' => 0,
                        'overtime_hours' => 0,
                        'base_salary' => 0,
                        'allowance_amount' => 0,
                        'advance_amount' => 0,
                        'penalty_amount' => 0,
                        'bonus_amount' => 0,
                        'net_salary' => 0,
                        'currency' => $data['currency'],
                        'penalties_details' => [],
                        'bonuses_details' => [],
                        'allowances_details' => [],
                        'advances_details' => [],
                    ];
                }

                $employeeStats[$employeeId]['working_days'] += $data['working_days'];
                $employeeStats[$employeeId]['absence_days'] += $data['absence_days'];
                $employeeStats[$employeeId]['late_days'] += $data['late_days'];
                $employeeStats[$employeeId]['overtime_hours'] += $data['overtime_hours'];
                $employeeStats[$employeeId]['base_salary'] += $data['base_salary'];
                $employeeStats[$employeeId]['allowance_amount'] += $data['allowance_amount'];
                $employeeStats[$employeeId]['advance_amount'] += $data['advance_amount'];
                $employeeStats[$employeeId]['penalty_amount'] += $data['penalty_amount'];
                $employeeStats[$employeeId]['bonus_amount'] += $data['bonus_amount'];
                $employeeStats[$employeeId]['net_salary'] += $data['net_salary'];
                $employeeStats[$employeeId]['penalties_details'] = array_merge(
                    $employeeStats[$employeeId]['penalties_details'],
                    array_map(function ($penalty) use ($month) {
                        return array_merge($penalty, ['month' => $month]);
                    }, $data['penalties_details'])
                );
                $employeeStats[$employeeId]['bonuses_details'] = array_merge(
                    $employeeStats[$employeeId]['bonuses_details'],
                    array_map(function ($bonus) use ($month) {
                        return array_merge($bonus, ['month' => $month]);
                    }, $data['bonuses_details'])
                );
                $employeeStats[$employeeId]['allowances_details'] = array_merge(
                    $employeeStats[$employeeId]['allowances_details'],
                    array_map(function ($allowance) use ($month) {
                        return array_merge($allowance, ['month' => $month]);
                    }, $data['allowances_details'])
                );
                $employeeStats[$employeeId]['advances_details'] = array_merge(
                    $employeeStats[$employeeId]['advances_details'],
                    array_map(function ($advance) use ($month) {
                        return array_merge($advance, ['month' => $month]);
                    }, $data['advances_details'])
                );
            }
        }

        $employeeStats = array_values($employeeStats);

        // Calculate totals
        $totals = [
            'total_base_salaries' => collect($employeeStats)->sum('base_salary'),
            'total_allowances' => collect($employeeStats)->sum('allowance_amount'),
            'total_advances' => collect($employeeStats)->sum('advance_amount'),
            'total_penalties' => collect($employeeStats)->sum('penalty_amount'),
            'total_bonuses' => collect($employeeStats)->sum('bonus_amount'),
            'total_net_salaries' => collect($employeeStats)->sum('net_salary'),
        ];

        Log::info('Yearly Report Totals', array_merge($totals, [
            'year' => $year,
            'employee_id' => $employeeId,
            'project_ids' => $projectIds,
        ]));

        return array_merge(['employee_stats' => $employeeStats], $totals);
    }

    /**
     * Calculate payroll data for a given month.
     */
    private function calculatePayroll($month, $employeeId, $departmentId, $projectId, $projectIds)
    {
        $startDate = Carbon::parse($month . '-01')->startOfMonth();
        $monthEndDate = $startDate->copy()->endOfMonth();
        $endDate = min(Carbon::today(), $monthEndDate);
        $daysInMonth = $startDate->daysInMonth;

        // Fetch holidays and weekly holiday
        $holidays = Holiday::whereBetween('date', [$startDate, $monthEndDate])->pluck('date')->toArray();
        $weeklyHoliday = Setting::getWeeklyHoliday() ?? 'Friday';
        $weeklyHolidayDay = ['Friday' => 5, 'Saturday' => 6][$weeklyHoliday] ?? 5;

        Log::info('Payroll Calculation Parameters', [
            'month' => $month,
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'holidays' => $holidays,
            'weekly_holiday' => $weeklyHoliday,
            'project_ids' => $projectIds,
        ]);

        // Fetch employees
        $query = Employee::with([
            'penalties',
            'bonuses',
            'allowances',
            'advances.deferrals',
            'department' => function ($query) {
                $query->select('id', 'name');
            },
            'project' => function ($query) {
                $query->select('id', 'name');
            }
        ])
            ->whereIn('project_id', $projectIds)
            ->select('id', 'name', 'department_id', 'base_salary', 'currency', 'is_active', 'hire_date', 'project_id');

        if ($employeeId) {
            $query->where('id', $employeeId);
        }
        if ($departmentId) {
            $query->where('department_id', $departmentId);
        }
        if ($projectId && $projectId !== 'all' && $projectId !== 'none') {
            $query->where('project_id', $projectId);
        } elseif ($projectId === 'none') {
            $query->whereNull('project_id');
        }

        $employees = $query->get();

        // Filter employees
        $filteredEmployees = $employees->filter(function ($employee) use ($startDate, $endDate) {
            if ($employee->is_active) {
                return true;
            }
            return Attendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$startDate, $endDate])
                ->whereIn('status', ['present', 'late', 'early_leave'])
                ->exists();
        });

        $payrollData = [];
        foreach ($filteredEmployees as $employee) {
            $hireDate = $employee->hire_date ? Carbon::parse($employee->hire_date) : $startDate;
            $effectiveStartDate = $hireDate->isSameMonth($startDate) && $hireDate->gt($startDate)
                ? $hireDate
                : $startDate;

            // Get last attendance date for inactive employees
            $lastAttendanceDate = Attendance::where('employee_id', $employee->id)
                ->whereIn('status', ['present', 'late', 'early_leave'])
                ->whereNotNull('check_in')
                ->whereBetween('date', [$startDate, $endDate])
                ->max('date');

            if (!$employee->is_active && !$lastAttendanceDate) {
                continue;
            }

            // Adjust last attendance date if next day is a holiday
            if ($lastAttendanceDate && !$employee->is_active) {
                $nextDay = Carbon::parse($lastAttendanceDate)->addDay();
                if (in_array($nextDay->toDateString(), $holidays) || $nextDay->dayOfWeekIso === $weeklyHolidayDay) {
                    // Keep lastAttendanceDate as is
                } else {
                    $lastAttendanceDate = min($lastAttendanceDate, $endDate->toDateString());
                }
            }

            $calculationEndDate = $employee->is_active ? $endDate : Carbon::parse($lastAttendanceDate);

            if ($effectiveStartDate->gt($calculationEndDate)) {
                continue;
            }

            $attendances = Attendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$effectiveStartDate, $calculationEndDate])
                ->get();

            $lateDays = $attendances->where('status', 'late')->count();
            $overtimeHours = $attendances->sum('overtime_hours');

            Log::info('Attendance Records', [
                'employee_id' => $employee->id,
                'employee_name' => $employee->name,
                'month' => $month,
                'attendance_count' => $attendances->count(),
                'late_days' => $lateDays,
                'overtime_hours' => $overtimeHours,
                'attendance_dates' => $attendances->pluck('date')->toArray(),
                'project_id' => $employee->project_id,
            ]);

            // Calculate working days and absence days
            $workingDays = 0;
            $absenceDays = 0;
            $weeklyHolidayIncluded = [];
            $leaveDaysIncluded = [];

            $current = $effectiveStartDate->copy();
            while ($current <= $calculationEndDate) {
                $isHoliday = in_array($current->toDateString(), $holidays);
                $isWeeklyHoliday = $current->dayOfWeekIso === $weeklyHolidayDay;
                $isPresent = $attendances->contains(function ($attendance) use ($current) {
                    return $attendance->date === $current->toDateString() &&
                        in_array($attendance->status, ['present', 'late', 'early_leave']);
                });
                $isOnLeave = LeaveRequest::where('employee_id', $employee->id)
                    ->where('start_date', '<=', $current)
                    ->where('end_date', '>=', $current)
                    ->exists();

                if ($isPresent && !$isHoliday) {
                    $workingDays++;
                } elseif ($isOnLeave && !$isHoliday) {
                    $workingDays++;
                    $leaveDaysIncluded[] = $current->toDateString();
                } elseif ($isWeeklyHoliday && !$isHoliday) {
                    $prevDay = $current->copy()->subDay();
                    $nextDay = $current->copy()->addDay();
                    $prevDayIsHoliday = in_array($prevDay->toDateString(), $holidays);
                    $nextDayIsHoliday = in_array($nextDay->toDateString(), $holidays);
                    $prevDayPresent = $attendances->contains(function ($attendance) use ($prevDay) {
                        return $attendance->date === $prevDay->toDateString() &&
                            in_array($attendance->status, ['present', 'late', 'early_leave']);
                    });
                    $nextDayPresent = $attendances->contains(function ($attendance) use ($nextDay) {
                        return $attendance->date === $nextDay->toDateString() &&
                            in_array($attendance->status, ['present', 'late', 'early_leave']);
                    });

                    if (($prevDayPresent || $prevDayIsHoliday) && $nextDayPresent && !$nextDayIsHoliday) {
                        $workingDays++;
                        $weeklyHolidayIncluded[] = $current->toDateString();
                    } else {
                        $absenceDays++;
                    }
                } elseif (!$isHoliday && !$isWeeklyHoliday && !$isPresent) {
                    $absenceDays++;
                }

                $current->addDay();
            }

            Log::info('Payroll Calculation Details', [
                'employee_id' => $employee->id,
                'employee_name' => $employee->name,
                'working_days' => $workingDays,
                'absence_days' => $absenceDays,
                'weekly_holiday_included' => $weeklyHolidayIncluded,
                'leave_days_included' => $leaveDaysIncluded,
                'project_id' => $employee->project_id,
            ]);

            // Fetch penalties, bonuses, allowances, advances
            $employeePenalties = $employee->penalties()
                ->whereBetween('applied_date', [$effectiveStartDate, $calculationEndDate])
                ->get();
            $totalPenalties = Setting::isPenaltiesEnabled() ? $employeePenalties->sum('amount') : 0;
            $penaltiesDetails = $employeePenalties->map(function ($penalty) {
                return [
                    'name' => $penalty->name ?? $penalty->notes ?? 'جزاء',
                    'amount' => $penalty->amount,
                    'applied_date' => Carbon::parse($penalty->applied_date)->format('Y-m-d'),
                    'notes' => $penalty->notes ?? '-',
                ];
            })->toArray();

            $employeeBonuses = $employee->bonuses()
                ->whereBetween('applied_date', [$effectiveStartDate, $calculationEndDate])
                ->get();
            $totalBonuses = (Setting::isOvertimeBonusEnabled() || Setting::isHolidayBonusEnabled()) ? $employeeBonuses->sum('amount') : 0;
            $bonusesDetails = $employeeBonuses->map(function ($bonus) {
                return [
                    'name' => $bonus->bonus_type ?? 'مكافأة',
                    'amount' => $bonus->amount,
                    'applied_date' => Carbon::parse($bonus->applied_date)->format('Y-m-d'),
                    'notes' => $bonus->notes ?? '-',
                ];
            })->toArray();

            $employeeAllowances = $employee->allowances()
                ->whereBetween('date', [$effectiveStartDate, $calculationEndDate])
                ->get();
            $totalAllowances = $employeeAllowances->sum('amount');
            $allowancesDetails = $employeeAllowances->map(function ($allowance) {
                return [
                    'name' => $allowance->type,
                    'amount' => $allowance->amount,
                    'applied_date' => Carbon::parse($allowance->date)->format('Y-m-d'),
                    'notes' => $allowance->notes ?? '-',
                ];
            })->toArray();

            $employeeAdvances = $employee->advances()
                ->where('start_date', '<=', $calculationEndDate)
                ->with('deferrals')
                ->get();
            $totalAdvances = 0;
            $advancesDetails = [];
            foreach ($employeeAdvances as $advance) {
                $advanceStart = Carbon::parse($advance->start_date);
                $advanceEnd = $advanceStart->copy()->addMonths($advance->installments_count + $advance->deferred_months)->subDay();
                if ($advanceStart->lessThanOrEqualTo($calculationEndDate) && $advanceEnd->greaterThanOrEqualTo($effectiveStartDate)) {
                    $isDeferred = $advance->deferrals->contains(function ($deferral) use ($startDate) {
                        return Carbon::parse($deferral->deferred_month)->isSameMonth($startDate);
                    });
                    if (!$isDeferred) {
                        $totalAdvances += round($advance->deduction_per_month, 2);
                    }
                    $advancesDetails[] = [
                        'amount' => $advance->amount,
                        'deduction_per_month' => $advance->deduction_per_month,
                        'installments_count' => $advance->installments_count,
                        'start_date' => $advanceStart->format('Y-m'),
                        'deferred_month_list' => $advance->deferrals->map(function ($deferral) {
                            return Carbon::parse($deferral->deferred_month)->format('Y-m');
                        })->toArray(),
                    ];
                }
            }

            // Unified salary calculation
            $baseSalary = $employee->base_salary;
            $dailyRate = $baseSalary / $daysInMonth;
            $proratedBaseSalary = round($dailyRate * $workingDays, 2);
            $netSalary = $proratedBaseSalary + $totalAllowances + $totalBonuses - $totalPenalties - $totalAdvances;
            $netSalary = max(0, $netSalary);

            $payrollData[] = [
                'employee_id' => $employee->id,
                'employee_name' => $employee->name,
                'working_days' => $workingDays,
                'absence_days' => $absenceDays,
                'late_days' => $lateDays,
                'overtime_hours' => $overtimeHours,
                'base_salary' => $proratedBaseSalary,
                'allowance_amount' => $totalAllowances,
                'advance_amount' => $totalAdvances,
                'penalty_amount' => $totalPenalties,
                'bonus_amount' => $totalBonuses,
                'net_salary' => $netSalary,
                'currency' => $employee->currency,
                'penalties_details' => $penaltiesDetails,
                'bonuses_details' => $bonusesDetails,
                'allowances_details' => $allowancesDetails,
                'advances_details' => $advancesDetails,
            ];

            Log::info('Employee Payroll Details', [
                'employee_id' => $employee->id,
                'employee_name' => $employee->name,
                'month' => $month,
                'working_days' => $workingDays,
                'absence_days' => $absenceDays,
                'late_days' => $lateDays,
                'overtime_hours' => $overtimeHours,
                'base_salary' => $proratedBaseSalary,
                'allowance_amount' => $totalAllowances,
                'advance_amount' => $totalAdvances,
                'penalty_amount' => $totalPenalties,
                'bonus_amount' => $totalBonuses,
                'net_salary' => $netSalary,
                'project_id' => $employee->project_id,
            ]);
        }

        return $payrollData;
    }

    /**
     * Fetch monthly data for charts (AJAX).
     */
    public function monthlyData(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        $request->validate([
            'year' => 'required|digits:4|integer|min:2000|max:' . (now()->year + 1),
            'data_type' => 'required|in:base_salaries,net_salaries,penalties,bonuses,allowances,advances',
            'employee_id' => 'nullable|exists:employees,id',
        ]);

        $year = $request->input('year');
        $dataType = $request->input('data_type');
        $employeeId = $request->input('employee_id');

        if (empty($projectIds)) {
            return response()->json([
                'labels' => ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'],
                'data' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                'currency' => 'LYD',
            ]);
        }

        Log::info('Monthly Chart Data Request', [
            'user_id' => $user->id,
            'project_ids' => $projectIds,
            'year' => $year,
            'data_type' => $dataType,
            'employee_id' => $employeeId,
        ]);

        $labels = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];
        $data = [];
        $currency = 'LYD';

        foreach (range(1, 12) as $month) {
            $monthStr = sprintf('%d-%02d', $year, $month);
            $reportData = $this->calculatePayroll($monthStr, $employeeId, null, null, $projectIds);
            $sum = 0;

            if ($reportData) {
                $currency = $reportData[0]['currency'] ?? 'LYD';
                switch ($dataType) {
                    case 'base_salaries':
                        $sum = collect($reportData)->sum('base_salary');
                        break;
                    case 'net_salaries':
                        $sum = collect($reportData)->sum('net_salary');
                        break;
                    case 'penalties':
                        $sum = collect($reportData)->sum('penalty_amount');
                        break;
                    case 'bonuses':
                        $sum = collect($reportData)->sum('bonus_amount');
                        break;
                    case 'allowances':
                        $sum = collect($reportData)->sum('allowance_amount');
                        break;
                    case 'advances':
                        $sum = collect($reportData)->sum('advance_amount');
                        break;
                }
            }

            $data[] = round($sum, 2);
        }

        return response()->json([
            'labels' => $labels,
            'data' => $data,
            'currency' => $currency,
        ]);
    }
}