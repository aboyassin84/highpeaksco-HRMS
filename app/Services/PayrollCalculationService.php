<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Attendance;
use App\Models\EmployeePenalty;
use App\Models\EmployeeBonus;
use App\Models\Allowance;
use App\Models\Advance;
use App\Models\Project;
use App\Models\Holiday;
use App\Models\Setting;
use App\Models\LeaveRequest;
use App\Models\MealSetting;
use App\Models\EmployeeHistory;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class PayrollCalculationService
{
 /**
 * Calculate payroll data for a given month
 * مع دعم الموظفين المنتقلين بين المشاريع في نفس الشهر
 */
public function calculatePayroll($month, $selectedEmployeeId, $selectedDepartmentId, $selectedProjectId, $projectIds)
{
    $startDate = Carbon::parse($month . '-01')->startOfMonth();
    $monthEndDate = $startDate->copy()->endOfMonth();
    
    $endDate = $monthEndDate;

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

    // ✅ جلب الموظفين من Attendance و LeaveRequests و EmployeeHistory
    $employeeIdsFromAttendance = Attendance::whereBetween('date', [$startDate, $endDate])
        ->where(function ($q) {
            $q->whereIn('status', ['present', 'late', 'early_leave'])
              ->where(function ($sub) {
                  $sub->whereNotNull('check_in')
                      ->orWhereNotNull('check_out');
              });
            $q->orWhereIn('status', ['leave', 'sick_leave', 'unpaid_leave', 'on_mission']);
        })
        ->distinct()
        ->pluck('employee_id')
        ->toArray();

    $employeeIdsFromHistory = EmployeeHistory::where('change_type', 'project_change')
        ->whereBetween('change_date', [$startDate, $endDate])
        ->distinct()
        ->pluck('employee_id')
        ->toArray();

    $employeeIdsFromLeave = LeaveRequest::where('status', 'approved')
        ->where(function ($query) use ($startDate, $endDate) {
            $query->whereBetween('start_date', [$startDate, $endDate])
                ->orWhereBetween('end_date', [$startDate, $endDate])
                ->orWhere(function ($q) use ($startDate, $endDate) {
                    $q->where('start_date', '<=', $startDate)
                        ->where('end_date', '>=', $endDate);
                });
        })
        ->distinct()
        ->pluck('employee_id')
        ->toArray();

    // دمج جميع IDs
    $allEmployeeIds = array_unique(array_merge(
        $employeeIdsFromAttendance,
        $employeeIdsFromHistory,
        $employeeIdsFromLeave
    ));

    // ✅✅✅ إضافة الموظفين الذين سينتقلون في أول يوم من الشهر التالي
    $nextMonthStart = $startDate->copy()->addMonth()->startOfMonth();
    $firstDayTransfers = EmployeeHistory::where('change_type', 'project_change')
        ->whereDate('change_date', $nextMonthStart->toDateString())
        ->distinct()
        ->pluck('employee_id')
        ->toArray();

    if (!empty($firstDayTransfers)) {
        $allEmployeeIds = array_unique(array_merge($allEmployeeIds, $firstDayTransfers));
    }
    
    // ✅✅✅ التعديل الأساسي: تصفية الموظفين حسب المشاريع المحددة مع الحفاظ على المنقولين
    if (!empty($projectIds) && is_array($projectIds)) {
        // 1. جلب الموظفين الذين مشروعهم الحالي في المشاريع المحددة
        $currentProjectEmployees = Employee::whereIn('project_id', $projectIds)
            ->pluck('id')
            ->toArray();
        
        // 2. جلب الموظفين الذين لهم تغييرات مشروع في هذه المشاريع (المنقولين)
        $transferredEmployees = EmployeeHistory::where('change_type', 'project_change')
            ->whereBetween('change_date', [$startDate, $endDate])
            ->where(function ($q) use ($projectIds) {
                $q->whereIn('old_value', $projectIds)
                  ->orWhereIn('new_value', $projectIds);
            })
            ->distinct()
            ->pluck('employee_id')
            ->toArray();
        
        // 3. ✅✅✅ جلب الموظفين الذين سينتقلون من أو إلى هذه المشاريع في أول يوم من الشهر التالي
        $nextMonthStart = $startDate->copy()->addMonth()->startOfMonth();
        $futureTransfers = EmployeeHistory::where('change_type', 'project_change')
            ->whereDate('change_date', $nextMonthStart->toDateString())
            ->where(function ($q) use ($projectIds) {
                $q->whereIn('old_value', $projectIds)
                  ->orWhereIn('new_value', $projectIds);
            })
            ->distinct()
            ->pluck('employee_id')
            ->toArray();
        
        // 4. دمج الكل
        $employeeIdsFromProjects = array_unique(array_merge(
            $currentProjectEmployees, 
            $transferredEmployees,
            $futureTransfers
        ));
        
        // 5. تصفية $allEmployeeIds
        $allEmployeeIds = array_intersect($allEmployeeIds, $employeeIdsFromProjects);
        
        // ✅ إذا كانت فارغة، أرجع مصفوفة فارغة
        if (empty($allEmployeeIds)) {
            return [];
        }
    }

    // ✅ إذا كان هناك فلتر مشروع محدد، أضف الموظفين الذين لهم تغييرات في هذا المشروع
    if ($selectedProjectId && $selectedProjectId !== 'all' && $selectedProjectId !== 'none') {
        $projectEmployeeIds = EmployeeHistory::where('change_type', 'project_change')
            ->whereBetween('change_date', [$startDate, $endDate])
            ->where(function ($q) use ($selectedProjectId) {
                $q->where('old_value', $selectedProjectId)
                  ->orWhere('new_value', $selectedProjectId);
            })
            ->distinct()
            ->pluck('employee_id')
            ->toArray();
        
        // إضافة الموظفين الذين مشروعهم الحالي هو المشروع المختار
        $currentProjectEmployees = Employee::where('project_id', $selectedProjectId)
            ->pluck('id')
            ->toArray();
        
        $allEmployeeIds = array_unique(array_merge($allEmployeeIds, $projectEmployeeIds, $currentProjectEmployees));
    }

    // ✅ جلب الموظفين بناءً على الـ IDs المجمعة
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
        ->whereIn('id', $allEmployeeIds)
        ->select('id', 'name', 'department_id', 'base_salary', 'currency', 'is_active', 'hire_date', 'project_id', 'work_status', 'insured', 'insurance_type', 'insurance_value', 'shift_id');

    if ($selectedEmployeeId) {
        $query->where('id', $selectedEmployeeId);
    }
    if ($selectedDepartmentId) {
    // ⭐ دعم int أو array (multi-select)
    $deptIds = is_array($selectedDepartmentId) 
        ? $selectedDepartmentId 
        : [$selectedDepartmentId];
    $query->whereIn('department_id', $deptIds);
}

    $employees = $query->get();

    $futureSalaryChangesByEmployee = collect();
    if ($employees->isNotEmpty()) {
        $futureSalaryChangesByEmployee = EmployeeHistory::whereIn('employee_id', $employees->pluck('id'))
            ->where('change_type', 'salary_change')
            ->whereDate('change_date', '>', $monthEndDate->toDateString())
            ->orderBy('change_date', 'desc')
            ->orderBy('id', 'desc')
            ->get()
            ->groupBy(function ($row) {
                return (int) $row->employee_id;
            });
    }

    $payrollData = [];

    foreach ($employees as $employee) {
        $employeeStartDate = $startDate->copy();
        $employeeEndDate = $endDate->copy();
        
        $hireDate = $employee->hire_date ? Carbon::parse($employee->hire_date) : $employeeStartDate;
        $effectiveStartDate = $hireDate->greaterThan($employeeStartDate) ? $hireDate : $employeeStartDate;

        // ========================
        // حساب أول وآخر يوم تواجد
        // ========================
        
        $firstAttendanceDate = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$effectiveStartDate, $employeeEndDate])
            ->where(function ($q) {
                $q->where(function ($sub) {
                    $sub->whereIn('status', ['present', 'late', 'early_leave'])
                        ->where(function ($check) {
                            $check->whereNotNull('check_in')
                                  ->orWhereNotNull('check_out');
                        });
                })
                ->orWhereIn('status', ['leave', 'sick_leave', 'unpaid_leave', 'absent', 'on_mission']);
            })
            ->min('date');
        
        $lastAttendanceDate = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$effectiveStartDate, $employeeEndDate])
            ->where(function ($q) {
                $q->where(function ($sub) {
                    $sub->whereIn('status', ['present', 'late', 'early_leave'])
                        ->where(function ($check) {
                            $check->whereNotNull('check_in')
                                  ->orWhereNotNull('check_out');
                        });
                })
                ->orWhereIn('status', ['leave', 'sick_leave', 'unpaid_leave', 'on_mission'])
                ->orWhere('status', 'absent');
            })
            ->max('date');
        
        $firstLeaveRequestDate = LeaveRequest::where('employee_id', $employee->id)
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
            ->min('start_date');
        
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
        
        $firstAttendanceLeaveDate = Attendance::where('employee_id', $employee->id)
            ->where('status', 'leave')
            ->whereBetween('date', [$effectiveStartDate, $employeeEndDate])
            ->min('date');
        
        $lastAttendanceLeaveDate = Attendance::where('employee_id', $employee->id)
            ->where('status', 'leave')
            ->whereBetween('date', [$effectiveStartDate, $employeeEndDate])
            ->max('date');
        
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
        
        $calculationEndDate = $employeeEndDate;
        if ($lastPresenceDate) {
            $calculationEndDate = $lastPresenceDate->lessThan($employeeEndDate) ? $lastPresenceDate : $employeeEndDate;
        }
        
        // التأكد من عدم بدء الحساب بعد النهاية
        if ($effectiveStartDate->gt($calculationEndDate)) {
            continue;
        }

        // ========================
        // جلب تغييرات المشروع للموظف في هذا الشهر
        // ========================
        
        $projectChangesRaw = EmployeeHistory::where('employee_id', $employee->id)
            ->where('change_type', 'project_change')
            ->whereRaw('old_value != new_value')
            ->whereBetween('change_date', [$effectiveStartDate, $employeeEndDate])
            ->orderBy('change_date', 'asc')
            ->get();

        // ✅ تحويل IDs إلى أسماء مشاريع
        $projectChanges = $projectChangesRaw->map(function($change) {
            $oldProject = Project::find($change->old_value);
            $oldProjectName = $oldProject ? $oldProject->name : ($change->old_value ?? 'بدون مشروع');
            
            $newProject = Project::find($change->new_value);
            $newProjectName = $newProject ? $newProject->name : ($change->new_value ?? 'بدون مشروع');
            
            return (object) [
                'id' => $change->id,
                'old_value' => $oldProjectName,
                'new_value' => $newProjectName,
                'change_date' => $change->change_date,
            ];
        });

        // ========================
        // ✅ نسخة مبسطة: تجاهل تقسيم الراتب على الفترات
        // ========================
        
        // ✅ تحديد المشروع النهائي فقط (آخر مشروع تم النقل إليه)
        $lastProjectName = $employee->project ? $employee->project->name : 'بدون مشروع';

        // ✅ إذا كان هناك تغييرات في الشهر، خذ آخر مشروع
        if ($projectChanges->count() > 0) {
            $lastChange = $projectChanges->last();
            $lastProjectName = $lastChange->new_value ?? 'بدون مشروع';
        }

        // ========================
        // جلب جميع حالات الحضور في النطاق
        // ========================
        
        $attendances = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$effectiveStartDate, $calculationEndDate])
            ->where(function($q) {
                $q->whereIn('status', ['present', 'late', 'early_leave', 'on_mission'])
                  ->orWhereIn('status', ['leave', 'sick_leave', 'unpaid_leave', 'absent']);
            })
            ->get();
        
        // تفاصيل الإجازات
        $leaveRequestDetails = LeaveRequest::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->where(function ($query) use ($effectiveStartDate, $calculationEndDate) {
                $query->whereBetween('start_date', [$effectiveStartDate, $calculationEndDate])
                      ->orWhereBetween('end_date', [$effectiveStartDate, $calculationEndDate])
                      ->orWhere(function ($q) use ($effectiveStartDate, $calculationEndDate) {
                          $q->where('start_date', '<=', $effectiveStartDate)
                            ->where('end_date', '>=', $calculationEndDate);
                      });
            })
            ->select('type', 'start_date', 'end_date', 'reason')
            ->get()
            ->map(function ($req) use ($effectiveStartDate, $calculationEndDate) {
                $leaveStart = Carbon::parse($req->start_date)->startOfDay();
                $leaveEnd = Carbon::parse($req->end_date)->startOfDay();
                $from = $leaveStart->copy();
                $to = $leaveEnd->copy();
                if ($req->type === 'unpaid') {
                    $periodStart = Carbon::parse($effectiveStartDate)->startOfDay();
                    $periodEnd = Carbon::parse($calculationEndDate)->startOfDay();
                    $from = $leaveStart->greaterThan($periodStart) ? $leaveStart->copy() : $periodStart->copy();
                    $to = $leaveEnd->lessThan($periodEnd) ? $leaveEnd->copy() : $periodEnd->copy();
                    if ($from->gt($to)) {
                        return null;
                    }
                }
                $typeName = match ($req->type) {
                    'annual' => 'إجازة سنوية',
                    'sick' => 'إجازة مرضية',
                    'official' => 'إجازة رسمية',
                    'other' => 'إجازة أخرى',
                    'unpaid' => 'أجازة بدون مرتب',
                    default => 'إجازة',
                };
                return [
                    'type' => $typeName,
                    'start_date' => $from->format('Y-m-d'),
                    'end_date' => $to->format('Y-m-d'),
                    'days' => $from->diffInDays($to, true) + 1,
                    'reason' => $req->reason ?? '-',
                ];
            })
            ->filter()
            ->values()
            ->all();

        $coveredLeaveDates = [];
        foreach ($leaveRequestDetails as $detail) {
            $coverFrom = Carbon::parse($detail['start_date'])->startOfDay();
            $coverTo = Carbon::parse($detail['end_date'])->startOfDay();
            $cursor = $coverFrom->copy();
            while ($cursor->lte($coverTo)) {
                $coveredLeaveDates[$cursor->toDateString()] = true;
                $cursor->addDay();
            }
        }

        $attendanceLeaveDetails = [];
        $attendanceLeaves = Attendance::where('employee_id', $employee->id)
            ->whereIn('status', ['leave', 'sick_leave'])
            ->whereBetween('date', [$effectiveStartDate, $calculationEndDate])
            ->orderBy('date')
            ->get(['date', 'status']);

        foreach ($attendanceLeaves as $att) {
            $dateString = Carbon::parse($att->date)->format('Y-m-d');
            if (isset($coveredLeaveDates[$dateString])) {
                continue;
            }

            $typeName = $att->status === 'sick_leave' ? 'إجازة مرضية' : 'إجازة (من الحضور)';
            $lastIndex = count($attendanceLeaveDetails) - 1;

            if ($lastIndex >= 0
                && $attendanceLeaveDetails[$lastIndex]['type'] === $typeName
                && Carbon::parse($attendanceLeaveDetails[$lastIndex]['end_date'])->addDay()->toDateString() === $dateString
            ) {
                $attendanceLeaveDetails[$lastIndex]['end_date'] = $dateString;
                $attendanceLeaveDetails[$lastIndex]['days']++;
                continue;
            }

            $attendanceLeaveDetails[] = [
                'type' => $typeName,
                'start_date' => $dateString,
                'end_date' => $dateString,
                'days' => 1,
                'reason' => $att->status === 'sick_leave' ? 'إجازة مرضية' : '-',
            ];
        }

        $allLeaveDetails = array_merge($leaveRequestDetails, $attendanceLeaveDetails);
        usort($allLeaveDetails, fn($a, $b) => strcmp($a['start_date'], $b['start_date']));

        // حساب أيام الإجازات
        $leaveDays = $this->calculateLeaveDaysV2($employee->id, $effectiveStartDate, $calculationEndDate);
        $annualLeaveDays = $leaveDays['annual_leave_days'];
        $deductibleLeaveDays = $leaveDays['deductible_leave_days'];
        $sickLeaveDays = $leaveDays['sick_leave_days'];
        $unpaidLeaveDays = $leaveDays['unpaid_leave_days'];
        
        $isCasual = $employee->work_status === 'casual';
        
        // =============================================
        // ✅ حساب الراتب الأساسي والخصومات العامة
        // =============================================
        
        $employeeSalaryChanges = $futureSalaryChangesByEmployee->get((int) $employee->id, collect());
        $salaryForMonth = $this->resolveSalaryForMonth($employee, $employeeSalaryChanges);
        $originalBaseSalary = $salaryForMonth['amount'];
        $payrollCurrency = $salaryForMonth['currency'];
        $dailyRate = $originalBaseSalary / 30;
        
        // حساب أيام العمل الكلية (باستخدام المنطق الأصلي)
        $workingDays = 0;
        $absenceDays = 0;
        $unpaidLeaveCount = 0;
        $weeklyHolidayIncluded = [];

        $current = $effectiveStartDate->copy();
        while ($current <= $calculationEndDate) {
            $dateString = $current->toDateString();
            $isHoliday = in_array($dateString, $holidays);
            $isWeeklyHoliday = $current->dayOfWeekIso === $weeklyHolidayDay;
            
            $isPresent = $attendances->contains(function ($attendance) use ($current) {
                if ($attendance->date !== $current->toDateString()) {
                    return false;
                }
                $status = $attendance->status;
                if ($status === 'on_mission') return true;
                if (in_array($status, ['leave', 'sick_leave', 'unpaid_leave'])) return true;
                if (in_array($status, ['present', 'late', 'early_leave'])) {
                    return !empty($attendance->check_in) || !empty($attendance->check_out);
                }
                return false;
            });
            
            $isAnnualLeave = in_array($current->toDateString(), $annualLeaveDays);
            $isDeductibleLeave = in_array($current->toDateString(), $deductibleLeaveDays);
            $isSickLeave = in_array($current->toDateString(), $sickLeaveDays);
            $isUnpaidLeave = in_array($current->toDateString(), $unpaidLeaveDays);
            $isUnpaidDay = $isUnpaidLeave || $attendances->contains(
                fn ($attendance) => $attendance->date === $dateString && $attendance->status === 'unpaid_leave'
            );

            if ($isCasual) {
                if ($isPresent || $isAnnualLeave || $isDeductibleLeave || $isSickLeave || $isUnpaidLeave) {
                    $workingDays++;
                    if ($isUnpaidDay) $unpaidLeaveCount++;
                } else {
                    $absenceDays++;
                }
            } else {
                if ($isPresent || $isAnnualLeave || $isDeductibleLeave || $isSickLeave || $isUnpaidLeave) {
                    $workingDays++;
                    if ($isUnpaidDay) $unpaidLeaveCount++;
                } elseif ($isHoliday || $isWeeklyHoliday) {
                    // منطق حساب العطلات
                    $hasPaidPresenceNearby = false;
                    
                    for ($i = 1; $i <= 3; $i++) {
                        $checkDay = $current->copy()->subDays($i);
                        if (!$checkDay->between($effectiveStartDate, $calculationEndDate)) {
                            continue;
                        }
                        $attendance = $attendances->firstWhere('date', $checkDay->toDateString());
                        if ($attendance) {
                            if (in_array($attendance->status, ['leave', 'sick_leave', 'present', 'late', 'early_leave', 'on_mission'])) {
                                $hasPaidPresenceNearby = true;
                                break;
                            }
                        }
                    }
                    
                    if (!$hasPaidPresenceNearby) {
                        for ($i = 1; $i <= 3; $i++) {
                            $checkDay = $current->copy()->addDays($i);
                            if (!$checkDay->between($effectiveStartDate, $calculationEndDate)) {
                                continue;
                            }
                            $attendance = $attendances->firstWhere('date', $checkDay->toDateString());
                            if ($attendance) {
                                if (in_array($attendance->status, ['leave', 'sick_leave', 'present', 'late', 'early_leave'])) {
                                    $hasPaidPresenceNearby = true;
                                    break;
                                }
                            }
                        }
                    }
                    
                    $allUnpaidBefore = true;
                    for ($i = 1; $i <= 3; $i++) {
                        $checkDay = $current->copy()->subDays($i);
                        if (!$checkDay->between($effectiveStartDate, $calculationEndDate)) {
                            continue;
                        }
                        $attendance = $attendances->firstWhere('date', $checkDay->toDateString());
                        $isUnpaidOrAbsent = false;
                        if ($attendance) {
                            if (in_array($attendance->status, ['unpaid_leave', 'absent'])) {
                                $isUnpaidOrAbsent = true;
                            }
                        } else {
                            $isUnpaidOrAbsent = true;
                        }
                        if (!$isUnpaidOrAbsent) {
                            $allUnpaidBefore = false;
                            break;
                        }
                    }
                    
                    $allUnpaidAfter = true;
                    for ($i = 1; $i <= 3; $i++) {
                        $checkDay = $current->copy()->addDays($i);
                        if (!$checkDay->between($effectiveStartDate, $calculationEndDate)) {
                            continue;
                        }
                        $attendance = $attendances->firstWhere('date', $checkDay->toDateString());
                        $isUnpaidOrAbsent = false;
                        if ($attendance) {
                            if (in_array($attendance->status, ['unpaid_leave', 'absent'])) {
                                $isUnpaidOrAbsent = true;
                            }
                        } else {
                            $isUnpaidOrAbsent = true;
                        }
                        if (!$isUnpaidOrAbsent) {
                            $allUnpaidAfter = false;
                            break;
                        }
                    }
                    
                    $isCurrentBeforeHire = $hireDate && $current->lt($hireDate);
                    
                    if ($isCurrentBeforeHire) {
                        $absenceDays++;
                    } elseif ($hasPaidPresenceNearby) {
                        $workingDays++;
                        if ($isWeeklyHoliday) {
                            $weeklyHolidayIncluded[] = $current->toDateString();
                        }
                    } elseif ($allUnpaidBefore && $allUnpaidAfter) {
                        // لا تحتسب العطلة
                    } else {
                        $workingDays++;
                        if ($isWeeklyHoliday) {
                            $weeklyHolidayIncluded[] = $current->toDateString();
                        }
                    }
                } else {
                    $attendanceOnDate = $attendances->firstWhere('date', $current->toDateString());
                    if ($attendanceOnDate && $attendanceOnDate->status === 'absent') {
                        $absenceDays++;
                    }
                }
            }
            
            if ($current->isSameDay($calculationEndDate) && $compensationDays > 0) {
                $daysFromStart = $effectiveStartDate->diffInDays($startDate, true);
                $joinedEarly = $daysFromStart <= 6;
                $lastDayOfMonth = $monthEndDate->format('Y-m-d');
                $lastPresenceDay = $lastPresenceDate ? $lastPresenceDate->format('Y-m-d') : null;
                $stayedUntilEnd = ($lastPresenceDay && $lastPresenceDay >= $lastDayOfMonth);
                if ($joinedEarly && $stayedUntilEnd) {
                    $workingDays += $compensationDays;
                }
            }
            
            if ($actualDaysInMonth == 31 && $current->isSameDay($calculationEndDate)) {
                $workingDays = min($workingDays, 30);
            }
            
            $current->addDay();
        }
        
        if ($workingDays === 0) {
            continue;
        }
        
        // =============================================
        // ✅ حساب الخصومات والمكافآت والعلاوات
        // =============================================
        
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
        // حساب العلاوات - ✅ يدعم العلاوات المتكررة شهرياً
$employeeAllowances = $employee->allowances()
    ->where('date', '<=', $calculationEndDate)                          // بدأت قبل أو خلال الشهر
    ->where(function($q) use ($effectiveStartDate) {
        $q->whereNull('end_date')                                        // مستمرة (مفيش إيقاف)
          ->orWhere('end_date', '>=', $effectiveStartDate);              // أو لسه ما اتوقفتش
    })
    ->get();
$totalAllowances = $employeeAllowances->sum('amount');
$allowancesDetails = $employeeAllowances->map(function ($allowance) {
    return [
        'name' => $allowance->type,
        'amount' => $allowance->amount,
        'applied_date' => Carbon::parse($allowance->date)->format('Y-m-d'),
        'end_date' => $allowance->end_date ? Carbon::parse($allowance->end_date)->format('Y-m-d') : null,
        'is_recurring' => is_null($allowance->end_date),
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
        
        // حساب خصم التأمين - ✅ يدعم العلاوات المتكررة
$insuranceDeduction = 0;
if ($employee->insured === 'yes') {
    $insurableAllowances = $employee->allowances()
        ->where('date', '<=', $calculationEndDate)
        ->where(function($q) use ($effectiveStartDate) {
            $q->whereNull('end_date')
              ->orWhere('end_date', '>=', $effectiveStartDate);
        })
        ->where('is_insurable', true)
        ->sum('amount');
    $totalInsurable = $originalBaseSalary + $insurableAllowances;
    if ($employee->insurance_type === 'percentage') {
        $insuranceDeduction = ($employee->insurance_value / 100) * $totalInsurable;
    } elseif ($employee->insurance_type === 'fixed') {
        $insuranceDeduction = $employee->insurance_value;
    }
}
        
        // حساب بدل الإعاشة الكلي
        $mealData = $this->calculateMealAllowance(
            $employee->id, 
            $effectiveStartDate, 
            $calculationEndDate, 
            $attendances
        );
        
        $mealAllowance = $mealData['allowance'];
        $mealAmountPerDay = $mealData['amount_per_day'];
        $actualAttendanceDaysForMeal = $mealData['actual_days'];
        $mealSeparateFromNet = ($payrollCurrency === 'USD');
        
        // حساب الخصومات العامة
        $generalDeductions = $this->calculateGeneralDeductions(
            $employee->id,
            $employee->project_id,
            $employee->department_id,
            $month,
            $originalBaseSalary,
            $originalBaseSalary
        );
        
        // =============================================
        // ✅ حساب الراتب النهائي (فترة واحدة)
        // =============================================
        
        // حساب الراتب الأساسي
        $proratedBaseSalary = round($dailyRate * min($workingDays + $absenceDays, 30), 2);
        
        $netSalary = $proratedBaseSalary 
            + $totalAllowances 
            + $totalBonuses 
            + ($mealSeparateFromNet ? 0 : $mealAllowance)
            - $totalPenalties 
            - $totalAdvances 
            - $insuranceDeduction;
        $netSalary = max(0, $netSalary);
        $netSalary = max(0, $netSalary - $generalDeductions['total']);
        
        // ✅ تحديد المشروع النهائي
        $projectName = $lastProjectName;
        
        $payrollRecord = [
            'employee_id' => $employee->id,
            'employee_name' => $employee->name,
            'job_number' => $employee->job_number,
            'working_days' => $workingDays,
            'absence_days' => $absenceDays,
            'unpaid_leave_count' => $unpaidLeaveCount,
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
            'meal_allowance' => $mealAllowance,
            'meal_allowance_in_lyd' => $mealAllowance,
            'meal_currency' => 'LYD',
            'meal_separate_from_net' => $mealSeparateFromNet,
            'meal_amount_per_day' => $mealAmountPerDay,
            'actual_attendance_days_for_meal' => $actualAttendanceDaysForMeal,
            'general_deductions' => $generalDeductions['total'],
            'general_deductions_details' => $generalDeductions['list'],
            'net_salary' => $netSalary,
            'currency' => $payrollCurrency,
            'is_active' => $employee->is_active,
            'last_attendance_date' => $lastAttendanceDate,
            'actual_working_days' => $workingDays,
            'department_name' => $employee->department ? $employee->department->name : 'بدون قسم',
            'department_id' => $employee->department_id,
            'project_name' => $projectName,
            'hire_date' => $employee->hire_date,
            'leave_details' => $allLeaveDetails,
            'shift_hours' => $employee->shift ? $employee->shift->hours : null,
            'excluded_from_payroll' => in_array($employee->id, $excludedEmployeeIds),
            'calculation_method' => 'v2',
            'calculation_range' => [
                'start' => $effectiveStartDate->format('Y-m-d'),
                'end' => $calculationEndDate->format('Y-m-d')
            ],
            'is_transferred' => false,
            'transfer_details' => null,
            'period_number' => null,
            'total_periods' => 1,
        ];
        $payrollData[] = $payrollRecord;
    }
    
    // 🔤 ترتيب نهائي
    usort($payrollData, function ($a, $b) {
        $deptA = trim($a['department_name'] ?? '');
        $deptB = trim($b['department_name'] ?? '');
        
        $target = 'القوة التشغيلية و العمالة';
        
        if ($deptA === $target && $deptB !== $target) return -1;
        if ($deptB === $target && $deptA !== $target) return 1;
        if ($deptA === $target && $deptB === $target) return strcmp($a['employee_name'], $b['employee_name']);
        
        $deptCmp = strcmp($deptA, $deptB);
        return $deptCmp !== 0 ? $deptCmp : strcmp($a['employee_name'], $b['employee_name']);
    });
    
    return $payrollData;
}
    /**
     * بناء تفاصيل النقل بين المشاريع
     */
    private function buildTransferDetails($periods)
    {
        if (count($periods) < 2) {
            return [];
        }
        
        $details = [];
        for ($i = 0; $i < count($periods) - 1; $i++) {
            $current = $periods[$i];
            $next = $periods[$i + 1];
            
            $details[] = [
                'from_project' => $current['project_name'],
                'to_project' => $next['project_name'],
                'transfer_date' => $next['start_date']->format('d/m/Y'),
                'days_in_from' => $this->calculateDaysInPeriod($current['start_date'], $current['end_date']),
                'days_in_to' => $this->calculateDaysInPeriod($next['start_date'], $next['end_date']),
                'period_number' => $i + 1,
                'total_periods' => count($periods),
            ];
        }
        
        return $details;
    }
    
    /**
     * حساب عدد الأيام في فترة محددة
     */
    private function calculateDaysInPeriod($startDate, $endDate)
    {
        return $startDate->diffInDays($endDate, true) + 1;
    }
    
  /**
 * حساب أيام الإجازات - نسخة مبسطة
 */
private function calculateLeaveDaysV2($employeeId, $startDate, $endDate)
{
    $annualLeaveDays = [];
    $deductibleLeaveDays = [];
    $sickLeaveDays = [];
    $unpaidLeaveDays = [];

    // ✅ جلب جميع الإجازات المعتمدة التي تتداخل مع الفترة
    $leaveRequests = LeaveRequest::where('employee_id', $employeeId)
        ->where('status', 'approved')
        ->where('start_date', '<=', $endDate)
        ->where('end_date', '>=', $startDate)
        ->get();

    foreach ($leaveRequests as $request) {
        // ✅ حساب التداخل الفعلي
        $leaveStart = Carbon::parse($request->start_date);
        $leaveEnd = Carbon::parse($request->end_date);
        
        $effectiveStart = $leaveStart->gt($startDate) ? $leaveStart : $startDate;
        $effectiveEnd = $leaveEnd->lt($endDate) ? $leaveEnd : $endDate;
        
        $current = $effectiveStart->copy();
        $leaveType = $request->type;

        while ($current->lte($effectiveEnd)) {
            $dateString = $current->toDateString();
            
            if ($leaveType === 'annual') {
                if (!in_array($dateString, $annualLeaveDays)) {
                    $annualLeaveDays[] = $dateString;
                }
            } elseif ($leaveType === 'sick') {
                if (!in_array($dateString, $sickLeaveDays)) {
                    $sickLeaveDays[] = $dateString;
                }
            } elseif ($leaveType === 'unpaid') {
                if (!in_array($dateString, $unpaidLeaveDays)) {
                    $unpaidLeaveDays[] = $dateString;
                }
            } elseif (in_array($leaveType, ['official', 'other'])) {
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
        'sick_leave_days' => array_unique($sickLeaveDays),
        'unpaid_leave_days' => array_unique($unpaidLeaveDays),
    ];
}
    /**
     * حساب سعر الصرف
     */
    public function getExchangeRate($projectId, $month)
    {
        $projectRate = \App\Models\ProjectExchangeRate::where('project_id', $projectId)
            ->where('month', $month)
            ->first();
        
        if ($projectRate) {
            return (float) $projectRate->exchange_rate;
        }
        
        $defaultRate = Setting::where('key', 'default_exchange_rate')->first();
        return $defaultRate ? (float) $defaultRate->value : 1.00;
    }

    /**
     * حساب بدل الإعاشة للموظف
     */
    private function calculateMealAllowance($employeeId, $startDate, $endDate, $attendances)
    {
        $employee = Employee::find($employeeId);
        
        if (!$employee || !$employee->has_meal) {
            return ['allowance' => 0, 'amount_per_day' => 0, 'actual_days' => 0];
        }
        
        $mealSetting = MealSetting::where('project_id', $employee->project_id)
            ->where('currency', 'LYD')
            ->first();
        
        if (!$mealSetting || $mealSetting->meal_amount <= 0) {
            return ['allowance' => 0, 'amount_per_day' => 0, 'actual_days' => 0];
        }
        
        $mealAmount = (float) $mealSetting->meal_amount;
        $actualAttendanceDays = 0;
        
        foreach ($attendances as $attendance) {
            $attDate = Carbon::parse($attendance->date);
            if (!$attDate->between($startDate, $endDate)) {
                continue;
            }
            
            $hasActualStatus = in_array($attendance->status, ['present', 'late', 'early_leave', 'on_mission']);
            
            if ($attendance->status === 'on_mission') {
                $actualAttendanceDays++;
            } else {
                $hasBiometric = !empty($attendance->check_in) || !empty($attendance->check_out);
                if ($hasActualStatus && $hasBiometric) {
                    $actualAttendanceDays++;
                }
            }
        }
        
        $mealAllowance = round($mealAmount * $actualAttendanceDays, 2);
        
        return [
            'allowance' => $mealAllowance,
            'amount_per_day' => $mealAmount,
            'actual_days' => $actualAttendanceDays
        ];
    }

    /**
     * الحصول على أيام الحضور الفعلية للموظف
     */
    public function getActualAttendanceDays($employeeId, $startDate, $endDate)
    {
        $attendances = Attendance::where('employee_id', $employeeId)
            ->whereBetween('date', [$startDate, $endDate])
            ->whereIn('status', ['present', 'late', 'early_leave', 'on_mission'])
            ->where(function($q) {
                $q->whereNotNull('check_in')
                  ->orWhereNotNull('check_out')
                  ->orWhere('status', 'on_mission');
            })
            ->get();
        
        return $attendances->count();
    }

    /**
     * حساب الخصومات العامة المطبقة على الموظف
     */
    private function calculateGeneralDeductions($employeeId, $projectId, $departmentId, $month, $baseSalary, $netSalaryBeforeDeduction = null)
    {
        $totalDeduction = 0;
        $deductionsList = [];
        
        $deductions = \App\Models\GeneralDeduction::where('month', $month)
            ->where('is_active', true)
            ->get();
        
        $salaryForCalculation = $netSalaryBeforeDeduction ?? $baseSalary;
        
        foreach ($deductions as $deduction) {
            $apply = false;
            
            switch ($deduction->target_type) {
                case 'all':
                    $apply = true;
                    break;
                case 'project':
                    $apply = ($projectId == $deduction->target_id);
                    break;
                case 'department':
                    $apply = ($departmentId == $deduction->target_id);
                    break;
                case 'employee':
                    $apply = ($employeeId == $deduction->target_id);
                    break;
            }
            
            if ($apply) {
                $deductionAmount = 0;
                if ($deduction->deduction_type === 'percentage') {
                    $deductionAmount = $salaryForCalculation * ($deduction->deduction_value / 100);
                } else {
                    $deductionAmount = $deduction->deduction_value;
                }
                
                $totalDeduction += $deductionAmount;
                $deductionsList[] = [
                    'name' => $deduction->name,
                    'type' => $deduction->deduction_type === 'percentage' ? 'نسبة مئوية' : 'قيمة ثابتة',
                    'value' => $deduction->deduction_value,
                    'amount' => round($deductionAmount, 2),
                    'reason' => $deduction->reason,
                ];
            }
        }
        
        return [
            'total' => round($totalDeduction, 2),
            'list' => $deductionsList
        ];
    }

    /**
     * حساب السلف في فترة محددة
     */
    private function calculateAdvancesForPeriod($employee, $startDate, $endDate)
    {
        $employeeAdvances = $employee->advances()
            ->where('start_date', '<=', $endDate)
            ->with('deferrals')
            ->get();
        
        $totalAdvances = 0;
        $advancesDetails = [];
        
        foreach ($employeeAdvances as $advance) {
            $advanceStart = Carbon::parse($advance->start_date);
            $advanceEnd = $advanceStart->copy()->addMonths($advance->installments_count + $advance->deferred_months)->subDay();
            
            // التحقق من تداخل الفترة
            if ($advanceStart->lessThanOrEqualTo($endDate) && $advanceEnd->greaterThanOrEqualTo($startDate)) {
                $isDeferred = $advance->deferrals->contains(function ($deferral) use ($startDate) {
                    $deferralMonth = Carbon::parse($deferral->deferred_month);
                    $startMonth = Carbon::parse($startDate);
                    return $deferralMonth->isSameMonth($startMonth);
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
        
        return [
            'total' => $totalAdvances,
            'details' => $advancesDetails
        ];
    }

    /**
     * راتب الموظف الساري لشهر الاحتساب فقط.
     * تغيير بتاريخ بعد نهاية الشهر (مثل 5/12 أثناء احتساب 11) لا يُطبَّق.
     */
    private function resolveSalaryForMonth(Employee $employee, $futureChanges): array
    {
        $amount = (float) $employee->base_salary;
        $currency = $employee->currency ?: 'LYD';

        foreach ($futureChanges as $change) {
            $restored = $this->restoreSalaryFromHistory($change);
            if ($restored['amount'] !== null) {
                $amount = $restored['amount'];
            }
            if (!empty($restored['currency'])) {
                $currency = $restored['currency'];
            }
        }

        return [
            'amount' => $amount,
            'currency' => $currency,
        ];
    }

    private function restoreSalaryFromHistory($change): array
    {
        $oldData = $change->old_data;
        if (is_string($oldData)) {
            $decoded = json_decode($oldData, true);
            if (is_string($decoded)) {
                $decoded = json_decode($decoded, true);
            }
            $oldData = is_array($decoded) ? $decoded : [];
        }
        if (!is_array($oldData)) {
            $oldData = [];
        }

        $amount = null;
        $currency = null;

        if (array_key_exists('base_salary', $oldData) && $oldData['base_salary'] !== null && $oldData['base_salary'] !== '') {
            $amount = (float) $oldData['base_salary'];
        }
        if (!empty($oldData['currency'])) {
            $currency = $oldData['currency'];
        }

        if ($amount === null || $currency === null) {
            $parsed = $this->parseHistorySalaryValue($change->old_value);
            if ($amount === null && $parsed['amount'] !== null) {
                $amount = $parsed['amount'];
            }
            if ($currency === null && !empty($parsed['currency'])) {
                $currency = $parsed['currency'];
            }
        }

        return [
            'amount' => $amount,
            'currency' => $currency,
        ];
    }

    private function parseHistorySalaryValue($value): array
    {
        if ($value === null || $value === '') {
            return ['amount' => null, 'currency' => null];
        }

        $text = (string) $value;
        $currency = null;
        if (stripos($text, 'USD') !== false) {
            $currency = 'USD';
        } elseif (stripos($text, 'LYD') !== false) {
            $currency = 'LYD';
        }

        $numberString = preg_replace('/[^0-9.]/', '', str_replace(',', '', $text));
        if ($numberString === '' || $numberString === null) {
            return ['amount' => null, 'currency' => $currency];
        }

        return [
            'amount' => (float) $numberString,
            'currency' => $currency,
        ];
    }
}