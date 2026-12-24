<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Attendance;
use App\Models\EmployeePenalty;
use App\Models\EmployeeBonus;
use App\Models\Allowance;
use App\Models\Advance;
use App\Models\Holiday;
use App\Models\Setting;
use App\Models\LeaveRequest;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class PayrollCalculationService
{
    /**
     * Calculate payroll data for a given month.
     */
    public function calculatePayroll($month, $selectedEmployeeId, $selectedDepartmentId, $selectedProjectId, $projectIds)
    {
        $startDate = Carbon::parse($month . '-01')->startOfMonth();
        $monthEndDate = $startDate->copy()->endOfMonth();
        $endDate = min(Carbon::today(), $monthEndDate);

// جلب قائمة الموظفين المستثنين من الصرف لهذا الشهر
$excludedEmployeeIds = \App\Models\MonthlyPayrollExclusion::where('payroll_month', $month)
    ->pluck('employee_id')
    ->toArray();
    
    

    // أضف هذا التشخيص فوراً 👇
    Log::info('=== INITIAL DATES DEBUG ===', [
        'month' => $month,
        'initial_start_date' => $startDate->format('Y-m-d'),
        'initial_end_date' => $endDate->format('Y-m-d'),
        'today' => Carbon::today()->format('Y-m-d')
    ]);

    // ثم بعد أي كود يعدل على التواريخ، أضف:
    Log::info('=== AFTER MODIFICATIONS ===', [
        'modified_start_date' => $startDate->format('Y-m-d'),
        'modified_end_date' => $endDate->format('Y-m-d')
    ]);
   // أضف الكود التشخيصي هنا 👇
    if (in_array($selectedEmployeeId, [672]) || $selectedEmployeeId === null) {
        Log::info('=== PAYROLL START DEBUG ===', [
            'month' => $month,
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d')
        ]);
    }
    
    
        // تعديل: استخدام عدد أيام الشهر الفعلي مع التعامل مع الأيام التعويضية
        $actualDaysInMonth = $startDate->daysInMonth;
        $compensationDays = max(0, 30 - $actualDaysInMonth); // إضافة أيام تعويضية للأشهر أقل من 30 يومًا
        $daysInMonth = $actualDaysInMonth < 30 ? $actualDaysInMonth + $compensationDays : 30;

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
            'actual_days_in_month' => $actualDaysInMonth,
            'compensation_days' => $compensationDays,
            'days_in_month' => $daysInMonth,
        ]);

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
            },
            'shift' => function ($query) {
                $query->select('id', 'hours');
            }
        ])
            ->whereIn('project_id', $projectIds)
            ->select('id', 'name', 'department_id', 'base_salary', 'currency', 'is_active', 'hire_date', 'project_id', 'work_status', 'insured', 'insurance_type', 'insurance_value', 'shift_id');

        if ($selectedEmployeeId) {
            $query->where('id', $selectedEmployeeId);
        }
        if ($selectedDepartmentId) {
            $query->where('department_id', $selectedDepartmentId);
        }
        if ($selectedProjectId && $selectedProjectId !== 'all' && $selectedProjectId !== 'none') {
            $query->where('project_id', $selectedProjectId);
        } elseif ($selectedProjectId === 'none') {
            $query->whereNull('project_id');
        }

        $employees = $query->get();

        $filteredEmployees = $employees->filter(function ($employee) use ($startDate, $endDate) {
            $hasAttendance = Attendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$startDate, $endDate])
                ->whereIn('status', ['present', 'late', 'early_leave'])
                ->exists();

            $hasAnnualLeave = LeaveRequest::where('employee_id', $employee->id)
                ->where('status', 'approved')
                ->where('type', 'annual')
                ->where(function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('start_date', [$startDate, $endDate])
                        ->orWhereBetween('end_date', [$startDate, $endDate])
                        ->orWhere(function ($q) use ($startDate, $endDate) {
                            $q->where('start_date', '<=', $startDate)
                                ->where('end_date', '>=', $endDate);
                        });
                })
                ->exists();

            return $hasAttendance || $hasAnnualLeave;
        });

        $payrollData = [];

        foreach ($filteredEmployees as $employee) {
    $employeeStartDate = $startDate->copy();
    $employeeEndDate = $endDate->copy();
    
    $hireDate = $employee->hire_date ? Carbon::parse($employee->hire_date) : $employeeStartDate;
    
    // === الكود الجديد هنا ===
    $effectiveStartDate = $employeeStartDate;
    // === نهاية الكود الجديد ===
    
    $lastAttendanceDate = Attendance::where('employee_id', $employee->id)
        ->whereIn('status', ['present', 'late', 'early_leave','leave'])
        ->whereNotNull('check_in')
        ->whereBetween('date', [$effectiveStartDate, $employeeEndDate])
        ->max('date');
        

if ($employee->id == 672) {
    Log::info('=== FAYSAL COMPREHENSIVE DEBUG ===', [
        'step_1_hire_date' => $employee->hire_date,
        'step_2_start_date' => $startDate->format('Y-m-d'),
        'step_3_effective_start_date' => $effectiveStartDate->format('Y-m-d'),
        'step_4_calculation_end_date' => $calculationEndDate->format('Y-m-d'),
        'step_5_attendances_count' => $attendances->count(),
        'step_6_all_attendance_dates' => $attendances->pluck('date')->toArray()
    ]);
}

// وتحقق من الـ Query نفسه:
if ($employee->id == 672) {
    $testQuery = Attendance::where('employee_id', $employee->id)
        ->whereBetween('date', [$effectiveStartDate, $calculationEndDate])
        ->get();
    Log::info('FAYSAL MANUAL QUERY TEST:', [
        'query_range' => $effectiveStartDate->format('Y-m-d') . ' to ' . $calculationEndDate->format('Y-m-d'),
        'manual_count' => $testQuery->count(),
        'manual_dates' => $testQuery->pluck('date')->toArray()
    ]);
}

// أضف التشخيص هنا 👇
if ($employee->id == 672) {
    Log::info('FAYSAL EFFECTIVE START DATE:', [
        'effective_start_date' => $effectiveStartDate->format('Y-m-d')
    ]);
}


            $lastAttendanceDate = Attendance::where('employee_id', $employee->id)
                ->whereIn('status', ['present', 'late', 'early_leave','leave'])
                ->whereNotNull('check_in')
                ->whereBetween('date', [$effectiveStartDate, $endDate])
                ->max('date');

            $calculationEndDate = $lastAttendanceDate ? min(Carbon::parse($lastAttendanceDate), $endDate) : $endDate;

            if ($effectiveStartDate->gt($calculationEndDate)) {
                continue;
            }

            $attendances = Attendance::where('employee_id', $employee->id)
    ->whereBetween('date', [$effectiveStartDate, $calculationEndDate])
    ->get();

// === الكود الجديد - ضعه هنا مباشرة ===
if ($employee->id == 672) {
    \Log::info('### تحقق من البيانات بعد الQuery ###', [
        'الموظف' => $employee->name,
        'من تاريخ' => $effectiveStartDate->format('Y-m-d'),
        'إلى تاريخ' => $calculationEndDate->format('Y-m-d'), 
        'عدد أيام الحضور' => $attendances->count(),
        'كل التواريخ' => $attendances->pluck('date')->toArray()
    ]);
}
// === نهاية الكود الجديد ===
                
// === إضافة جديدة: تحقق من البيانات بعد الـ Query ===
if ($employee->id == 672) {
    Log::info('=== AFTER ATTENDANCE QUERY ===', [
        'employee_id' => $employee->id,
        'query_range' => $effectiveStartDate->format('Y-m-d') . ' to ' . $calculationEndDate->format('Y-m-d'),
        'attendances_count_after_query' => $attendances->count(),
        'all_dates_from_query' => $attendances->pluck('date')->toArray(),
        'has_26_dates' => $attendances->count() == 26 ? 'YES' : 'NO'
    ]);
}


            // في السطر بعد: $attendances = Attendance::where(...)->get();
// بعد سطر: $attendances = Attendance::where(...)->get();
if ($employee->id == 672) {
    Log::info('=== FAYSAL QUERY DEBUG ===', [
        'employee_id' => $employee->id,
        'query_effective_start_date' => $effectiveStartDate->format('Y-m-d'),
        'query_calculation_end_date' => $calculationEndDate->format('Y-m-d'),
        'raw_sql_query' => Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$effectiveStartDate, $calculationEndDate])
            ->toSql(),
        'first_5_attendance_dates' => $attendances->take(5)->pluck('date')->toArray()
    ]);
    
    // تحقق من الأيام من 1 إلى 4 سبتمبر
    $sept1to4 = $attendances->filter(function($att) {
        return in_array($att->date, ['2025-09-01', '2025-09-02', '2025-09-03', '2025-09-04']);
    });
    Log::info('FAYSAL SEPT 1-4 CHECK:', [
        'found_days_count' => $sept1to4->count(),
        'found_dates' => $sept1to4->pluck('date')->toArray()
    ]);
}

            $workingDays = 0;
            $absenceDays = 0;
            $weeklyHolidayIncluded = [];
            $leaveDays = $this->calculateLeaveDays($employee->id, $effectiveStartDate, $calculationEndDate);
            $annualLeaveDays = $leaveDays['annual_leave_days'];
            $deductibleLeaveDays = $leaveDays['deductible_leave_days'];
            $isCasual = $employee->work_status === 'casual';
            $hasAttendance = $attendances->contains(function ($attendance) {
                return in_array($attendance->status, ['present', 'late', 'early_leave']);
            });

            

            $current = $effectiveStartDate->copy();
            while ($current <= $calculationEndDate) {
                $isHoliday = in_array($current->toDateString(), $holidays);
                $isWeeklyHoliday = $current->dayOfWeekIso === $weeklyHolidayDay;
                $isPresent = $attendances->contains(function ($attendance) use ($current) {
                    return $attendance->date === $current->toDateString() &&
                        in_array($attendance->status, ['present', 'late', 'early_leave','leave']);
                });
                $isAnnualLeave = in_array($current->toDateString(), $annualLeaveDays);
                $isDeductibleLeave = in_array($current->toDateString(), $deductibleLeaveDays);

                Log::info('Day Processing', [
                    'employee_id' => $employee->id,
                    'date' => $current->toDateString(),
                    'is_holiday' => $isHoliday,
                    'is_weekly_holiday' => $isWeeklyHoliday,
                    'is_present' => $isPresent,
                    'is_annual_leave' => $isAnnualLeave,
                    'is_deductible_leave' => $isDeductibleLeave,
                ]);

                if (!$isPresent && !$isAnnualLeave && !$isDeductibleLeave && !($hasAttendance && ($isHoliday || $isWeeklyHoliday))) {
                    Log::info('Absence Day Recorded', [
                        'employee_id' => $employee->id,
                        'employee_name' => $employee->name,
                        'date' => $current->toDateString(),
                        'day_of_week' => $current->format('l'),
                        'reason' => 'Not present, not on leave, not holiday',
                    ]);
                }

// أحسب أول وآخر يوم حضور
$firstAttendanceDate = $attendances->min('date') ? Carbon::parse($attendances->min('date')) : null;
$lastAttendanceDate = $attendances->max('date') ? Carbon::parse($attendances->max('date')) : null;


                if ($isCasual) {
                    if ($isPresent) {
                        $workingDays++;
                    } else {
                        $absenceDays++;
                    }
                } else {
                    if ($isPresent) {
                        $workingDays++;
                    } elseif ($isAnnualLeave) {
                        $workingDays++;
                    } elseif ($isDeductibleLeave) {
                        $absenceDays++;
                    } elseif (($isHoliday || $isWeeklyHoliday) && $current->between($firstAttendanceDate, $lastAttendanceDate)) {
                        $workingDays++;
                        if ($isWeeklyHoliday) {
                            $weeklyHolidayIncluded[] = $current->toDateString();
                        }
                    } else {
                        $attendanceOnDate = $attendances->firstWhere('date', $current->toDateString());
                        if ($attendanceOnDate && $attendanceOnDate->status === 'absent') {
                            $absenceDays++;
                        }
                    }
                }

                // تعديل: إضافة الأيام التعويضية في اليوم الأخير من الشهر
                if ($current->isSameDay($calculationEndDate) && $compensationDays > 0) {
                    $workingDays += $compensationDays;
                    Log::info('Compensation Days Added', [
                        'employee_id' => $employee->id,
                        'compensation_days' => $compensationDays,
                        'total_working_days' => $workingDays,
                    ]);
                }

                // تعديل: استبعاد اليوم 31 إذا كان الشهر 31 يومًا
                if ($actualDaysInMonth == 31 && $current->isSameDay($calculationEndDate)) {
                    $workingDays = min($workingDays, 30);
                    Log::info('Capped Working Days for 31-day Month', [
                        'employee_id' => $employee->id,
                        'total_working_days' => $workingDays,
                    ]);
                }

                $current->addDay();
            }

            if ($workingDays === 0) {
                continue;
            }

            Log::info('Payroll Calculation Details', [
                'employee_id' => $employee->id,
                'employee_name' => $employee->name,
                'working_days' => $workingDays,
                'absence_days' => $absenceDays,
                'weekly_holiday_included' => $weeklyHolidayIncluded,
                'annual_leave_days' => $annualLeaveDays,
                'deductible_leave_days' => $deductibleLeaveDays,
                'project_id' => $employee->project_id,
                'shift_hours' => $employee->shift ? $employee->shift->hours : null,
            ]);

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
    ->whereBetween('applied_date', [$startDate, $monthEndDate])
    ->get();
            $totalBonuses = $employeeBonuses->sum('amount');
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

            // تعديل: الاحتفاظ بالراتب الأصلي وحساب الراتب بناءً على أيام الحضور والغياب
            $originalBaseSalary = $employee->base_salary; // الراتب الأصلي الثابت (مثل 2500 دينار)
            $dailyRate = $originalBaseSalary / 30; // المعدل اليومي بناءً على 30 يومًا
            $proratedBaseSalary = round($dailyRate * min($workingDays + $absenceDays, 30), 2);

            $insuranceDeduction = 0;
            if ($employee->insured === 'yes') {
                $insurableAllowances = $employee->allowances()
                    ->whereBetween('date', [$effectiveStartDate, $calculationEndDate])
                    ->where('is_insurable', true)
                    ->sum('amount');
                $totalInsurable = $originalBaseSalary + $insurableAllowances;
                if ($employee->insurance_type === 'percentage') {
                    $insuranceDeduction = ($employee->insurance_value / 100) * $totalInsurable;
                } elseif ($employee->insurance_type === 'fixed') {
                    $insuranceDeduction = $employee->insurance_value;
                }
            }

            $netSalary = $proratedBaseSalary + $totalAllowances + $totalBonuses - $totalPenalties - $totalAdvances - $insuranceDeduction;
            $netSalary = max(0, $netSalary);

            $payrollData[] = [
                'employee_id' => $employee->id,
                'employee_name' => $employee->name,
                'working_days' => $workingDays,
                'absence_days' => $absenceDays,
                'compensation_days' => $compensationDays,
                'original_base_salary' => $originalBaseSalary,
                'base_salary' => $proratedBaseSalary,
                'total_penalties' => $totalPenalties,
                'penalties_details' => $penaltiesDetails,
                'total_bonuses' => $totalBonuses,
                'bonuses_details' => $bonusesDetails,
                'total_allowances' => $totalAllowances,
                'allowances_details' => $allowancesDetails,
                'total_advances' => $totalAdvances,
                'advances_details' => $advancesDetails,
                'insurance_deduction' => $insuranceDeduction,
                'insurance_type' => $employee->insurance_type,
                'net_salary' => $netSalary,
                'currency' => $employee->currency,
                'is_active' => $employee->is_active,
                'last_attendance_date' => $lastAttendanceDate ? Carbon::parse($lastAttendanceDate)->format('Y-m-d') : null,
                'actual_working_days' => $workingDays,
                'department_name' => $employee->department ? $employee->department->name : 'بدون قسم',
                'project_name' => $employee->project ? $employee->project->name : 'بدون مشروع',
                'hire_date' => $employee->hire_date,
                'shift_hours' => $employee->shift ? $employee->shift->hours : null,
                'excluded_from_payroll' => in_array($employee->id, $excludedEmployeeIds),
            ];
        }

        return $payrollData;
    }

    /**
     * Calculate leave days based on leave type for a specific employee and period.
     */
    private function calculateLeaveDays($employeeId, $startDate, $endDate)
    {
        $annualLeaveDays = [];
        $deductibleLeaveDays = [];

        $leaveRequests = LeaveRequest::where('employee_id', $employeeId)
            ->where('status', 'approved')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate])
                    ->orWhere(function ($q) use ($startDate, $endDate) {
                        $q->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                    });
            })
            ->get();

       

        foreach ($leaveRequests as $request) {
            $leaveStart = Carbon::parse($request->start_date)->startOfDay();
            $leaveEnd = Carbon::parse($request->end_date)->startOfDay();
            $leaveType = $request->type;
            $current = $leaveStart->greaterThan($startDate) ? $leaveStart : $startDate;
            $end = $leaveEnd->lessThan($endDate) ? $leaveEnd : $endDate;

            while ($current->lte($end)) {
                $dateString = $current->toDateString();
                if ($leaveType === 'annual') {
                    if (!in_array($dateString, $annualLeaveDays)) {
                        $annualLeaveDays[] = $dateString;
                    }
                } elseif (in_array($leaveType, ['sick', 'official', 'other'])) {
                    if (!in_array($dateString, $deductibleLeaveDays)) {
                        $deductibleLeaveDays[] = $dateString;
                    }
                }
                $current->addDay();
            }
        }

       

        return [
            'annual_leave_days' => array_unique($annualLeaveDays),
            'deductible_leave_days' => array_unique($deductibleLeaveDays),
        ];
    }
}