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

class PayrollCalculationServiceV2
{
    /**
     * Calculate payroll data for a given month - VERSION 2
     * مع حساب الإجازات حتى لو كانت بعد آخر يوم حضور
     * 🔴 مع إضافة شرط: يجب وجود حضور وانصراف معاً ليتم حساب اليوم
     */
    public function calculatePayroll($month, $selectedEmployeeId, $selectedDepartmentId, $selectedProjectId, $projectIds)
    {
        $startDate = Carbon::parse($month . '-01')->startOfMonth();
        $monthEndDate = $startDate->copy()->endOfMonth();
        $endDate = min(Carbon::today(), $monthEndDate);

        // جلب قائمة الموظفين المستثنين
        $excludedEmployeeIds = \App\Models\MonthlyPayrollExclusion::where('payroll_month', $month)
            ->pluck('employee_id')
            ->toArray();

        // تعديل: استخدام عدد أيام الشهر الفعلي
        $actualDaysInMonth = $startDate->daysInMonth;
        $compensationDays = max(0, 30 - $actualDaysInMonth);
        $daysInMonth = $actualDaysInMonth < 30 ? $actualDaysInMonth + $compensationDays : 30;

        $holidays = Holiday::whereBetween('date', [$startDate, $monthEndDate])->pluck('date')->toArray();
        $weeklyHoliday = Setting::getWeeklyHoliday() ?? 'Friday';
        $weeklyHolidayDay = ['Friday' => 5, 'Saturday' => 6][$weeklyHoliday] ?? 5;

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

        // 🔴 **التعديل الجديد: تصفية الموظفين - يظهر فقط لمن له حضور أو إجازة**
        $filteredEmployees = $employees->filter(function ($employee) use ($startDate, $endDate) {
            // 1. وجود حضور فعلي (present, late, early_leave) مع 🔴 check_in و check_out
            $hasAttendance = Attendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$startDate, $endDate])
                ->whereIn('status', ['present', 'late', 'early_leave'])
                ->where(function($query) {
    $query->whereNotNull('check_in')
          ->orWhereNotNull('check_out');
})
                ->exists();

            // 2. وجود إجازة معتمدة في leave_requests (أي نوع)
            $hasLeaveRequest = LeaveRequest::where('employee_id', $employee->id)
                ->where('status', 'approved')
                ->where(function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('start_date', [$startDate, $endDate])
                        ->orWhereBetween('end_date', [$startDate, $endDate])
                        ->orWhere(function ($q) use ($startDate, $endDate) {
                            $q->where('start_date', '<=', $startDate)
                                ->where('end_date', '>=', $endDate);
                        });
                })
                ->exists();

            // 3. وجود إجازة في attendances
            $hasAttendanceLeave = Attendance::where('employee_id', $employee->id)
                ->where('status', 'leave')
                ->whereBetween('date', [$startDate, $endDate])
                ->exists();

            // الموظف يظهر إذا كان له: حضور (مع check_in و check_out)، أو إجازة معتمدة، أو إجازة في attendances
            return $hasAttendance || $hasLeaveRequest || $hasAttendanceLeave;
        });

        $payrollData = [];


    
        // 🔴 **تعديل: التكرار على الموظفين المفلترين فقط**
        foreach ($filteredEmployees as $employee) {
            $employeeStartDate = $startDate->copy();
            $employeeEndDate = $endDate->copy();
            
            $hireDate = $employee->hire_date ? Carbon::parse($employee->hire_date) : $employeeStartDate;
            
            // استخدام تاريخ التعيين أو بداية الشهر
            $effectiveStartDate = $hireDate->greaterThan($employeeStartDate) ? $hireDate : $employeeStartDate;
            
            // ========================
            // 🔴 **التحسين: حساب أول وأخر يوم تواجد**
            // ========================
            
            // 1. الحصول على أول يوم حضور 🔴 مع check_in و check_out
            $firstAttendanceDate = Attendance::where('employee_id', $employee->id)
                ->whereIn('status', ['present', 'late', 'early_leave', 'leave'])
                ->where(function($query) {
    $query->whereNotNull('check_in')
          ->orWhereNotNull('check_out');
})
                ->whereBetween('date', [$effectiveStartDate, $employeeEndDate])
                ->min('date');
            
            // 2. الحصول على آخر يوم حضور 🔴 مع check_in و check_out
            $lastAttendanceDate = Attendance::where('employee_id', $employee->id)
                ->whereIn('status', ['present', 'late', 'early_leave', 'leave'])
                ->where(function($query) {
    $query->whereNotNull('check_in')
          ->orWhereNotNull('check_out');
})
                ->whereBetween('date', [$effectiveStartDate, $employeeEndDate])
                ->max('date');
            
            // 3. الحصول على أول يوم إجازة معتمدة من leave_requests
            $firstLeaveRequestDate = LeaveRequest::where('employee_id', $employee->id)
                ->where('status', 'approved')
                ->where(function ($query) use ($effectiveStartDate, $endDate) {
                    $query->where(function ($q) use ($effectiveStartDate, $endDate) {
                        // الحالة 1: الإجازة داخل النطاق
                        $q->where('start_date', '>=', $effectiveStartDate)
                          ->where('end_date', '<=', $endDate);
                    })->orWhere(function ($q) use ($effectiveStartDate, $endDate) {
                        // الحالة 2: الإجازة تبدأ قبل وتنتهي داخل النطاق
                        $q->where('start_date', '<', $effectiveStartDate)
                          ->where('end_date', '>=', $effectiveStartDate)
                          ->where('end_date', '<=', $endDate);
                    })->orWhere(function ($q) use ($effectiveStartDate, $endDate) {
                        // الحالة 3: الإجازة تبدأ داخل وتنتهي بعد النطاق
                        $q->where('start_date', '>=', $effectiveStartDate)
                          ->where('start_date', '<=', $endDate)
                          ->where('end_date', '>', $endDate);
                    })->orWhere(function ($q) use ($effectiveStartDate, $endDate) {
                        // الحالة 4: الإجازة تشمل النطاق بالكامل
                        $q->where('start_date', '<', $effectiveStartDate)
                          ->where('end_date', '>', $endDate);
                    });
                })
                ->min('start_date');
            
            // 4. الحصول على آخر يوم إجازة معتمدة من leave_requests
            $lastLeaveRequestDate = LeaveRequest::where('employee_id', $employee->id)
                ->where('status', 'approved')
                ->where(function ($query) use ($effectiveStartDate, $endDate) {
                    $query->where(function ($q) use ($effectiveStartDate, $endDate) {
                        $q->where('start_date', '>=', $effectiveStartDate)
                          ->where('end_date', '<=', $endDate);
                    })->orWhere(function ($q) use ($effectiveStartDate, $endDate) {
                        $q->where('start_date', '<', $effectiveStartDate)
                          ->where('end_date', '>=', $effectiveStartDate)
                          ->where('end_date', '<=', $endDate);
                    })->orWhere(function ($q) use ($effectiveStartDate, $endDate) {
                        $q->where('start_date', '>=', $effectiveStartDate)
                          ->where('start_date', '<=', $endDate)
                          ->where('end_date', '>', $endDate);
                    })->orWhere(function ($q) use ($effectiveStartDate, $endDate) {
                        $q->where('start_date', '<', $effectiveStartDate)
                          ->where('end_date', '>', $endDate);
                    });
                })
                ->max('end_date');
            
            // 5. البحث عن الإجازات في attendances أيضاً
            $firstAttendanceLeaveDate = Attendance::where('employee_id', $employee->id)
                ->where('status', 'leave')
                ->whereBetween('date', [$effectiveStartDate, $employeeEndDate])
                ->min('date');
            
            $lastAttendanceLeaveDate = Attendance::where('employee_id', $employee->id)
                ->where('status', 'leave')
                ->whereBetween('date', [$effectiveStartDate, $employeeEndDate])
                ->max('date');
            
            // 6. تحديد أول يوم تواجد (من أي مصدر)
            $firstPresenceDate = null;
            $firstDates = [];
            
            if ($firstAttendanceDate) {
                $firstDates[] = Carbon::parse($firstAttendanceDate);
            }
            if ($firstLeaveRequestDate) {
                $firstDates[] = Carbon::parse($firstLeaveRequestDate);
            }
            if ($firstAttendanceLeaveDate) {
                $firstDates[] = Carbon::parse($firstAttendanceLeaveDate);
            }
            
            if (!empty($firstDates)) {
                $firstPresenceDate = min($firstDates);
            }
            
            // 7. تحديد آخر يوم تواجد (من أي مصدر)
            $lastPresenceDate = null;
            $lastDates = [];
            
            if ($lastAttendanceDate) {
                $lastDates[] = Carbon::parse($lastAttendanceDate);
            }
            if ($lastLeaveRequestDate) {
                $lastDates[] = Carbon::parse($lastLeaveRequestDate);
            }
            if ($lastAttendanceLeaveDate) {
                $lastDates[] = Carbon::parse($lastAttendanceLeaveDate);
            }
            
            if (!empty($lastDates)) {
                $lastPresenceDate = max($lastDates);
            }
            
            // 8. تحديد تاريخ نهاية الحساب
            $calculationEndDate = $employeeEndDate; // افتراضيًا نهاية الشهر
            
            if ($lastPresenceDate) {
                $calculationEndDate = $lastPresenceDate->lessThan($employeeEndDate) ? $lastPresenceDate : $employeeEndDate;
            }
            
            // 9. التأكد من عدم بدء الحساب بعد النهاية
            if ($effectiveStartDate->gt($calculationEndDate)) {
                continue;
            }
            
            // ========================
            // استمرار الحساب...
            // ========================
            
            // جلب جميع حالات الحضور في النطاق
            $attendances = Attendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$effectiveStartDate, $calculationEndDate])
                ->get();
                
            // حساب أيام الإجازات
            $leaveDays = $this->calculateLeaveDaysV2($employee->id, $effectiveStartDate, $calculationEndDate);
            $annualLeaveDays = $leaveDays['annual_leave_days'];
            $deductibleLeaveDays = $leaveDays['deductible_leave_days'];
            $unpaidLeaveDays = $leaveDays['unpaid_leave_days'] ?? [];
            
            $workingDays = 0;
            $absenceDays = 0;
            $weeklyHolidayIncluded = [];
            $isCasual = $employee->work_status === 'casual';
            
            // 🔴 **التعديل الهام: تحديد الحضور الفعلي (بدون leave) للتحقق من العطلات**
            // 🔴 مع إضافة شرط check_in و check_out
            $hasActualAttendance = $attendances->contains(function ($attendance) {
                return in_array($attendance->status, ['present', 'late', 'early_leave']) 
                    && (!empty($attendance->check_in) || !empty($attendance->check_out));
            });
            
            // 🔴 **إضافة: التحقق من وجود إجازات معتمدة أيضًا**
            $hasApprovedLeaves = !empty($annualLeaveDays) || !empty($deductibleLeaveDays);
            
            // 🔴 **التعديل الهام: الموظف له حضور إذا كان له حضور فعلي أو إجازات معتمدة**
            $hasAnyPresence = $hasActualAttendance || $hasApprovedLeaves;
            
            $current = $effectiveStartDate->copy();
            while ($current <= $calculationEndDate) {
                $isHoliday = in_array($current->toDateString(), $holidays);
                $isWeeklyHoliday = $current->dayOfWeekIso === $weeklyHolidayDay;
                
                // 🔴 **التعديل الهام: شرط وجود check_in و check_out ليتم اعتبار اليوم حضور**
     $isPresent = $attendances->contains(function ($attendance) use ($current) {
    return $attendance->date === $current->toDateString() &&
        in_array($attendance->status, ['present', 'late', 'early_leave', 'leave']) 
        && (
            in_array($attendance->status, ['present', 'late', 'early_leave']) 
                ? (!empty($attendance->check_in) || !empty($attendance->check_out))
                : true // للإجازات لا يشترط check_in/check_out
        );
});
                
                $isAnnualLeave = in_array($current->toDateString(), $annualLeaveDays);
                $isDeductibleLeave = in_array($current->toDateString(), $deductibleLeaveDays);
                $isUnpaidLeave = in_array($current->toDateString(), $unpaidLeaveDays);

                // 🔴 **التعديل الهام: حساب الإجازات والعطلات بشكل صحيح**
                if ($isCasual) {
                    // للموظفين المؤقتين
                    if ($isPresent || $isAnnualLeave || $isDeductibleLeave || $isUnpaidLeave) {
                        $workingDays++;
                    } else {
                        $absenceDays++;
                    }
                } else {
                    // للموظفين الدائمين
                    if ($isPresent || $isAnnualLeave || $isDeductibleLeave || $isUnpaidLeave) {
                        $workingDays++;
                    } elseif (($isHoliday || $isWeeklyHoliday) && $hasAnyPresence) {
                        // 🔴 **التعديل: استخدام $hasAnyPresence بدل $hasActualAttendance**
                        
                        // 🔴 **المنطق الجديد: نفحص إذا كان اليوم مجاور ليوم عمل أو إجازة**
                        $isAdjacentToWork = false;
                        
                        // 1. فحص اليوم السابق فقط (يوم واحد)
                        $previousDay = $current->copy()->subDay();
                        $isPrevAnyPresence = $this->checkDayPresence(
                            $previousDay, 
                            $attendances, 
                            $annualLeaveDays, 
                            $deductibleLeaveDays, 
                            $effectiveStartDate, 
                            $calculationEndDate
                        );
                        
                        // 2. فحص اليوم التالي فقط (يوم واحد)
                        $nextDay = $current->copy()->addDay();
                        $isNextAnyPresence = $this->checkDayPresence(
                            $nextDay, 
                            $attendances, 
                            $annualLeaveDays, 
                            $deductibleLeaveDays, 
                            $effectiveStartDate, 
                            $calculationEndDate
                        );
                        
                        if ($isPrevAnyPresence || $isNextAnyPresence) {
                            $isAdjacentToWork = true;
                        }
                        
                        // 3. فحص اليوم نفسه (للتأكد من الشرط الأساسي)
                        $isCurrentBeforeHire = $hireDate && $current->lt($hireDate);
                        
                        // 🔴 **القرار النهائي:**
                        if ($isCurrentBeforeHire) {
                            // قبل تاريخ التعيين - لا تُحسب أبداً
                            $absenceDays++;
                        } elseif ($isAdjacentToWork) {
                            // إذا مجاور ليوم عمل أو إجازة (يوم واحد قبل أو بعد) - ✅ تُحسب
                            $workingDays++;
                            if ($isWeeklyHoliday) {
                                $weeklyHolidayIncluded[] = $current->toDateString();
                            }
                        } elseif ($current->between($effectiveStartDate, $calculationEndDate)) {
                            // إذا داخل فترة الدفع الأصلية - ✅ تُحسب
                            $workingDays++;
                            if ($isWeeklyHoliday) {
                                $weeklyHolidayIncluded[] = $current->toDateString();
                            }
                        } else {
                            // خارج فترة الدفع وغير مجاور لعمل - ❌ لا تُحسب
                            $absenceDays++;
                        }
                    } else {
                        // تحقق من حالة absent في جدول الحضور
                        $attendanceOnDate = $attendances->firstWhere('date', $current->toDateString());
                        if ($attendanceOnDate && $attendanceOnDate->status === 'absent') {
                            $absenceDays++;
                        } else {
    // تحقق فقط من حالة absent في جدول الحضور
    $attendanceOnDate = $attendances->firstWhere('date', $current->toDateString());
    if ($attendanceOnDate && $attendanceOnDate->status === 'absent') {
        $absenceDays++;
    }
    // ❌ لا تزيد الغياب تلقائياً للحالات الأخرى
}
                    }
                }
                
                // إضافة الأيام التعويضية
                if ($current->isSameDay($calculationEndDate) && $compensationDays > 0) {
                    $workingDays += $compensationDays;
                }
                
                // تحديد الحد الأقصى لـ 30 يوم
                if ($actualDaysInMonth == 31 && $current->isSameDay($calculationEndDate)) {
                    $workingDays = min($workingDays, 30);
                }
                
                $current->addDay();
            }
            
            // 🔴 **تأكيد الشرط: إذا workingDays صفر، ما يظهرش**
            if ($workingDays === 0) {
                continue;
            }
            
            // حساب الجزاءات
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

            // حساب المكافآت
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

            // حساب العلاوات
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

            // حساب السلف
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
            
            // حساب الراتب الأساسي
            $originalBaseSalary = $employee->base_salary;
            $dailyRate = $originalBaseSalary / 30;
            $proratedBaseSalary = round($dailyRate * min($workingDays + $absenceDays, 30), 2);
            
            // حساب خصم التأمين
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
            
            // حساب الراتب النهائي
            $netSalary = $proratedBaseSalary + $totalAllowances + $totalBonuses - $totalPenalties - $totalAdvances - $insuranceDeduction;
            $netSalary = max(0, $netSalary);
            
            // إعداد بيانات النتيجة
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
                'last_attendance_date' => $lastAttendanceDate,
                'actual_working_days' => $workingDays,
                'department_name' => $employee->department ? $employee->department->name : 'بدون قسم',
                'project_name' => $employee->project ? $employee->project->name : 'بدون مشروع',
                'hire_date' => $employee->hire_date,
                'shift_hours' => $employee->shift ? $employee->shift->hours : null,
                'excluded_from_payroll' => in_array($employee->id, $excludedEmployeeIds),
                'calculation_method' => 'v2',
                'calculation_range' => [
                    'start' => $effectiveStartDate->format('Y-m-d'),
                    'end' => $calculationEndDate->format('Y-m-d')
                ],
                'leave_days_info' => [
                    'annual' => count($annualLeaveDays),
                    'deductible' => count($deductibleLeaveDays)
                ],
                // 🔴 **إضافة معلومات أول وآخر تواجد للتحقق**
                'presence_range' => [
                    'first_presence_date' => $firstPresenceDate ? $firstPresenceDate->format('Y-m-d') : null,
                    'last_presence_date' => $lastPresenceDate ? $lastPresenceDate->format('Y-m-d') : null
                ],
                // 🔴 إضافة مؤشر أن النظام يشترط check_in و check_out
                'requires_check_in_check_out' => true,
                'has_check_in_check_out_requirement' => 'نعم - يجب وجود حضور وانصراف معاً'
            ];
        }
        // 🔤 ترتيب نهائي لـ $payrollData نفسه — ضمان ظهور القسم أولًا
usort($payrollData, function ($a, $b) {
    $deptA = trim($a['department_name'] ?? '');
    $deptB = trim($b['department_name'] ?? '');
    
    $target = 'القوة التشغيلية و العمالة';
    
    if ($deptA === $target && $deptB !== $target) return -1;
    if ($deptB === $target && $deptA !== $target) return 1;
    if ($deptA === $target && $deptB === $target) return strcmp($a['employee_name'], $b['employee_name']);
    
    // أبجدي باقي الأقسام، ثم أسماء الموظفين
    $deptCmp = strcmp($deptA, $deptB);
    return $deptCmp !== 0 ? $deptCmp : strcmp($a['employee_name'], $b['employee_name']);
});
        return $payrollData;
    }
    
    /**
     * حساب أيام الإجازات - النسخة المحسنة
     */
    private function calculateLeaveDaysV2($employeeId, $startDate, $endDate)
    {
        $annualLeaveDays = [];
        $deductibleLeaveDays = [];
        $unpaidLeaveDays = [];

        $leaveRequests = LeaveRequest::where('employee_id', $employeeId)
            ->where('status', 'approved')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where(function ($q) use ($startDate, $endDate) {
                    // الحالة 1: الإجازة داخل النطاق
                    $q->where('start_date', '>=', $startDate)
                      ->where('end_date', '<=', $endDate);
                })->orWhere(function ($q) use ($startDate, $endDate) {
                    // الحالة 2: الإجازة تبدأ قبل وتنتهي داخل النطاق
                    $q->where('start_date', '<', $startDate)
                      ->where('end_date', '>=', $startDate)
                      ->where('end_date', '<=', $endDate);
                })->orWhere(function ($q) use ($startDate, $endDate) {
                    // الحالة 3: الإجازة تبدأ داخل وتنتهي بعد النطاق
                    $q->where('start_date', '>=', $startDate)
                      ->where('start_date', '<=', $endDate)
                      ->where('end_date', '>', $endDate);
                })->orWhere(function ($q) use ($startDate, $endDate) {
                    // الحالة 4: الإجازة تشمل النطاق بالكامل
                    $q->where('start_date', '<', $startDate)
                      ->where('end_date', '>', $endDate);
                });
            })
            ->get();

        foreach ($leaveRequests as $request) {
            $leaveStart = Carbon::parse($request->start_date)->startOfDay();
            $leaveEnd = Carbon::parse($request->end_date)->startOfDay();
            $leaveType = $request->type;
            
            // تحديد النطاق المتداخل
            $current = max($leaveStart, $startDate);
            $end = min($leaveEnd, $endDate);

            while ($current->lte($end)) {
                $dateString = $current->toDateString();
                
                if ($leaveType === 'annual') {
                    if (!in_array($dateString, $annualLeaveDays)) {
                        $annualLeaveDays[] = $dateString;
                    }
                } elseif ($leaveType === 'unpaid') {
                    if (!in_array($dateString, $unpaidLeaveDays)) {
                        $unpaidLeaveDays[] = $dateString;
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
            'unpaid_leave_days' => array_unique($unpaidLeaveDays),
        ];
    }
    
    /**
     * التحقق من وجود تواجد في يوم معين
     * 🔴 مع إضافة شرط check_in و check_out للحضور
     */
    private function checkDayPresence($day, $attendances, $annualLeaveDays, $deductibleLeaveDays, $startDate, $endDate)
    {
        if (!$day->between($startDate, $endDate)) {
            return false;
        }
        
        $dateString = $day->toDateString();
        
        // 1. تحقق من attendances (حضور أو إجازة) 🔴 مع شرط check_in و check_out
        $attendance = $attendances->firstWhere('date', $dateString);
        if ($attendance && in_array($attendance->status, ['present', 'late', 'early_leave', 'leave'])) {
            // 🔴 الشرط الجديد: يجب وجود check_in و check_out ليتم اعتبار الحضور
            if (!empty($attendance->check_in) || !empty($attendance->check_out)) {
                return true;
            }
        }
        
        // 2. تحقق من الإجازات المعتمدة (للإجازات لا يشترط check_in/check_out)
        if (in_array($dateString, $annualLeaveDays) || in_array($dateString, $deductibleLeaveDays)) {
            return true;
        }
        
        return false;
    }
}