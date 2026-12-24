<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\EmployeePenalty;
use App\Models\EmployeeBonus;
use App\Models\LeaveRequest;
use App\Models\Holiday;
use App\Models\Penalty;
use App\Models\Setting;
use App\Models\FingerprintLog;
use App\Models\Shift;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;

class AttendanceTypesController extends Controller
{
    
 
 
public function regularIndex(Request $request)
{
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    $date = $request->query('date', now()->subDay()->format('Y-m-d'));
    $parsedDate = Carbon::parse($date);
    $selectedProject = $request->query('project');
    $selectedDepartment = $request->query('department');

    $projects = Project::whereIn('id', $projectIds)->get();

    $departments = collect();
    $allRegularEmployees = collect();

   if ($selectedProject && in_array($selectedProject, $projectIds)) {
    // جلب الأقسام التي لها موظفون في المشروع المحدد
    $departments = \App\Models\Department::whereHas('employees', function ($q) use ($selectedProject) {
        $q->where('project_id', $selectedProject);
    })->get();

    $query = Employee::with('shift')
        ->where('employee_type', '!=', 'vip')
        ->where('is_active', true)
        ->where('project_id', $selectedProject);

    if ($selectedDepartment) {
        $query->where('department_id', $selectedDepartment);
    }

    $allRegularEmployees = $query->get();
}

    // التحقق من الشروط (مثل الإجازة، التعيين، الحضور)
    $excludedByInactive = 0;
    $excludedByLeave = 0;
    $excludedByHireDate = 0;
    $excludedByHasAttendance = 0;

    $eligibleEmployees = $allRegularEmployees->filter(function ($employee) use ($date, $parsedDate, &$excludedByInactive, &$excludedByLeave, &$excludedByHireDate, &$excludedByHasAttendance) {
        if (!$employee->is_active) {
            $excludedByInactive++;
            return false;
        }

        if (Carbon::parse($employee->hire_date)->gt($date)) {
            $excludedByHireDate++;
            return false;
        }

        $hasAttendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $date)
            ->exists();

        if ($hasAttendance) {
            $excludedByHasAttendance++;
            return false;
        }

        $hasLeave = $employee->leaveRequests()
            ->where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->where('status', 'approved')
            ->exists();

        if ($hasLeave) {
            $excludedByLeave++;
            return false;
        }

        return true;
    });

    $isHoliday = $this->isHoliday($parsedDate);
    $holidayDetails = null;
    if ($isHoliday) {
        $weeklyHoliday = Setting::where('key', 'weekly_holiday')->first()->value ?? 'Friday';
        if ($parsedDate->isDayOfWeek(strtolower($weeklyHoliday))) {
            $holidayDetails = [
                'type' => 'إجازة أسبوعية',
                'name' => $weeklyHoliday,
            ];
        } else {
            $holiday = Holiday::where('date', $parsedDate->toDateString())->first();
            $holidayDetails = [
                'type' => 'إجازة رسمية',
                'name' => $holiday->name ?? 'إجازة رسمية',
            ];
        }
    }

    return view('attendance.regular', compact(
        'eligibleEmployees',
        'date',
        'isHoliday',
        'holidayDetails',
        'excludedByInactive',
        'excludedByLeave',
        'excludedByHireDate',
        'excludedByHasAttendance',
        'projects',
        'selectedProject',
        'selectedDepartment',
        'departments'
    ));
}

public function regularStore(Request $request)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        $validated = $request->validate([
            'date' => 'required|date',
            'employees_data' => 'required|array',
            'employees_data.*.id' => 'exists:employees,id',
            'employees_data.*.status' => 'required|in:present,absent',
        ]);

        $date = Carbon::parse($validated['date']);
        $employeesData = $validated['employees_data'];

        $countPresent = 0;
        $countAbsent = 0;
        $errors = [];

        foreach ($employeesData as $item) {
            $employee = Employee::with('shift')
                ->whereIn('project_id', $projectIds)
                ->where('employee_type', '!=', 'vip')
                ->find($item['id']);

            if (!$employee) {
                $errors[] = "الموظف غير موجود أو ليس ضمن مشاريعك.";
                continue;
            }

            $hireDate = Carbon::parse($employee->hire_date);
            if ($date->lt($hireDate)) {
                $errors[] = "لا يمكن تسجيل حضور {$employee->name} لأن التاريخ قبل تاريخ التعيين.";
                continue;
            }

            $hasLeave = $employee->leaveRequests()
                ->where('start_date', '<=', $date)
                ->where('end_date', '>=', $date)
                ->where('status', 'approved')
                ->exists();

            if ($hasLeave) {
                $errors[] = "لا يمكن تسجيل {$employee->name} لأنه في إجازة معتمدة.";
                continue;
            }

            $exists = Attendance::where('employee_id', $employee->id)
                ->whereDate('date', $date)
                ->exists();

            if ($exists) {
                $errors[] = "يوجد سجل حضور سابق لـ {$employee->name}.";
                continue;
            }

            $shift = $employee->shift;
            if (!$shift && $item['status'] === 'present') {
                $errors[] = "لا يمكن تسجيل حضور {$employee->name} لأنه لا يملك شيفت.";
                continue;
            }

            $attendanceData = [
                'employee_id' => $employee->id,
                'date' => $date->toDateString(),
                'check_in' => null,
                'check_out' => null,
                'status' => $item['status'],
                'late_minutes' => 0,
                'absence_minutes' => 0,
                'overtime_minutes' => 0,
                'notes' => null,
            ];

            if ($item['status'] === 'present') {
                $attendanceData['check_in'] = $shift->start_time;
                $attendanceData['check_out'] = $shift->end_time;
                $attendanceData['notes'] = 'حضور جماعي تلقائي';
                $countPresent++;
            } elseif ($item['status'] === 'absent') {
                $attendanceData['check_in'] = null;
                $attendanceData['check_out'] = null;
                $attendanceData['absence_minutes'] = 0; // نفس طريقة دالة store
                $attendanceData['notes'] = 'غياب جماعي تلقائي';
                $countAbsent++;
            }

            $attendance = Attendance::create($attendanceData);

            // تطبيق الجزاءات والمكافآت
            $this->applyBonusesAndPenalties($attendance, $employee, $shift, $date);
        }

        return response()->json([
            'success' => true,
            'count_present' => $countPresent,
            'count_absent' => $countAbsent,
            'errors' => $errors,
            'message' => "تم تسجيل $countPresent حضور و $countAbsent غياب بنجاح."
        ]);
    }

// In AttendanceController.php (add these new methods)

public function checkInOnlyIndex(Request $request)
{
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    $date = $request->query('date', now()->subDay()->format('Y-m-d'));
    $parsedDate = Carbon::parse($date);
    $selectedProject = $request->query('project');
    $selectedDepartment = $request->query('department');

    $projects = Project::whereIn('id', $projectIds)->get();

    $departments = collect();
    $allRegularEmployees = collect();

    if ($selectedProject && in_array($selectedProject, $projectIds)) {
        // جلب الأقسام التي لها موظفون في المشروع المحدد
        $departments = \App\Models\Department::whereHas('employees', function ($q) use ($selectedProject) {
            $q->where('project_id', $selectedProject);
        })->get();

        $query = Employee::with(['shift', 'attendances' => function ($q) use ($date) {
            $q->whereDate('date', $date);
        }])
            ->where('employee_type', '!=', 'vip')
            ->where('is_active', true)
            ->where('project_id', $selectedProject)
            ->whereHas('attendances', function ($q) use ($date) {
                $q->whereDate('date', $date)
                  ->whereNotNull('check_in')
                  ->whereNull('check_out');
            });

        if ($selectedDepartment) {
            $query->where('department_id', $selectedDepartment);
        }

        $allRegularEmployees = $query->get();

        // ===== DEBUG START =====
        \Log::info('====== DEBUG CHECK_IN_ONLY ======');
        \Log::info('Project IDs for user: ' . json_encode($projectIds));
        \Log::info('Selected Project: ' . $selectedProject);
        \Log::info('Selected Department: ' . $selectedDepartment);
        \Log::info('Date: ' . $date);
        \Log::info('All employees count: ' . $allRegularEmployees->count());

        // تسجيل تفاصيل كل موظف
        foreach ($allRegularEmployees as $employee) {
            $attendance = $employee->attendances->firstWhere('date', $date);
            \Log::info('Employee: ' . $employee->name . 
                       ' | ID: ' . $employee->id .
                       ' | Project: ' . $employee->project_id .
                       ' | Department: ' . $employee->department_id .
                       ' | is_active: ' . $employee->is_active .
                       ' | hire_date: ' . $employee->hire_date .
                       ' | Attendance: ' . ($attendance ? 'exists' : 'null') .
                       ' | Check-in: ' . ($attendance->check_in ?? 'null') .
                       ' | Check-out: ' . ($attendance->check_out ?? 'null'));
        }
        // ===== DEBUG END =====

        // Attach today_attendance to each employee
        $allRegularEmployees->each(function ($employee) use ($date) {
            $employee->today_attendance = $employee->attendances->firstWhere('date', $date);
        });
    }

    // التحقق من الشروط (مثل الإجازة، التعيين)
    $excludedByInactive = 0;
    $excludedByLeave = 0;
    $excludedByHireDate = 0;
    $excludedByCompleteAttendance = 0;

    $eligibleEmployees = $allRegularEmployees->filter(function ($employee) use ($date, $parsedDate, &$excludedByInactive, &$excludedByLeave, &$excludedByHireDate, &$excludedByCompleteAttendance) {
        
        \Log::info('Checking employee: ' . $employee->name);
        
        if (!$employee->is_active) {
            \Log::info('EXCLUDED - Inactive: ' . $employee->name);
            $excludedByInactive++;
            return false;
        }

        if (Carbon::parse($employee->hire_date)->gt($date)) {
            \Log::info('EXCLUDED - Hire date: ' . $employee->name . ' - Hire: ' . $employee->hire_date . ' - Date: ' . $date);
            $excludedByHireDate++;
            return false;
        }

        $attendance = $employee->today_attendance;
        if (!$attendance || is_null($attendance->check_in) || !is_null($attendance->check_out)) {
            \Log::info('EXCLUDED - Attendance issue: ' . $employee->name . 
                       ' - Attendance: ' . ($attendance ? 'exists' : 'null') .
                       ' - Check-in: ' . ($attendance->check_in ?? 'null') .
                       ' - Check-out: ' . ($attendance->check_out ?? 'null'));
            $excludedByCompleteAttendance++;
            return false;
        }

        $hasLeave = $employee->leaveRequests()
            ->where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->where('status', 'approved')
            ->exists();

        if ($hasLeave) {
            \Log::info('EXCLUDED - On leave: ' . $employee->name);
            $excludedByLeave++;
            return false;
        }

        \Log::info('INCLUDED - Eligible: ' . $employee->name);
        return true;
    });

    // ===== DEBUG FINAL RESULTS =====
    \Log::info('Eligible employees count: ' . $eligibleEmployees->count());
    \Log::info('Excluded by inactive: ' . $excludedByInactive);
    \Log::info('Excluded by hire date: ' . $excludedByHireDate);
    \Log::info('Excluded by attendance: ' . $excludedByCompleteAttendance);
    \Log::info('Excluded by leave: ' . $excludedByLeave);
    \Log::info('====== END DEBUG ======');

    $isHoliday = $this->isHoliday($parsedDate);
    $holidayDetails = null;
    if ($isHoliday) {
        $weeklyHoliday = Setting::where('key', 'weekly_holiday')->first()->value ?? 'Friday';
        if ($parsedDate->isDayOfWeek(strtolower($weeklyHoliday))) {
            $holidayDetails = [
                'type' => 'إجازة أسبوعية',
                'name' => $weeklyHoliday,
            ];
        } else {
            $holiday = Holiday::where('date', $parsedDate->toDateString())->first();
            $holidayDetails = [
                'type' => 'إجازة رسمية',
                'name' => $holiday->name ?? 'إجازة رسمية',
            ];
        }
    }

    return view('attendance.check_in_only', compact(
        'eligibleEmployees',
        'date',
        'isHoliday',
        'holidayDetails',
        'excludedByInactive',
        'excludedByLeave',
        'excludedByHireDate',
        'excludedByCompleteAttendance',
        'projects',
        'selectedProject',
        'selectedDepartment',
        'departments'
    ));
}

public function checkInOnlyStore(Request $request)
{
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    $validated = $request->validate([
        'date' => 'required|date',
        'employees_data' => 'required|array',
        'employees_data.*.id' => 'exists:employees,id',
        'employees_data.*.status' => 'required|in:present,absent',
    ]);

    $date = Carbon::parse($validated['date']);
    $employeesData = $validated['employees_data'];

    $countPresent = 0;
    $countAbsent = 0;
    $errors = [];

    foreach ($employeesData as $item) {
        $employee = Employee::with('shift')
            ->whereIn('project_id', $projectIds)
            ->where('employee_type', '!=', 'vip')
            ->find($item['id']);

        if (!$employee) {
            $errors[] = "الموظف غير موجود أو ليس ضمن مشاريعك.";
            continue;
        }

        $hireDate = Carbon::parse($employee->hire_date);
        if ($date->lt($hireDate)) {
            $errors[] = "لا يمكن تسجيل حضور {$employee->name} لأن التاريخ قبل تاريخ التعيين.";
            continue;
        }

        $hasLeave = $employee->leaveRequests()
            ->where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->where('status', 'approved')
            ->exists();

        if ($hasLeave) {
            $errors[] = "لا يمكن تسجيل {$employee->name} لأنه في إجازة معتمدة.";
            continue;
        }

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $date)
            ->first();

        if (!$attendance || is_null($attendance->check_in) || !is_null($attendance->check_out)) {
            $errors[] = "لا يوجد سجل حضور بدون انصراف لـ {$employee->name}.";
            continue;
        }

        $shift = $employee->shift;
        if (!$shift && $item['status'] === 'present') {
            $errors[] = "لا يمكن تسجيل انصراف {$employee->name} لأنه لا يملك شيفت.";
            continue;
        }

        if ($item['status'] === 'present') {
            $attendance->check_out = $shift->end_time;
            $attendance->status = 'present';
            $attendance->late_minutes = 0; // Recalculate if needed
            $attendance->absence_minutes = 0;
            $attendance->overtime_minutes = 0;
            $attendance->notes = 'انصراف جماعي تلقائي';
            $countPresent++;
        } elseif ($item['status'] === 'absent') {
            $attendance->check_in = null;
            $attendance->check_out = null;
            $attendance->status = 'absent';
            $attendance->late_minutes = 0;
            $attendance->absence_minutes = 0; // نفس طريقة دالة store
            $attendance->overtime_minutes = 0;
            $attendance->notes = 'غياب جماعي تلقائي';
            $countAbsent++;
        }

        $attendance->save();

        // تطبيق الجزاءات والمكافآت
        $this->applyBonusesAndPenalties($attendance, $employee, $shift, $date);
    }

    return response()->json([
        'success' => true,
        'count_present' => $countPresent,
        'count_absent' => $countAbsent,
        'errors' => $errors,
        'message' => "تم تسجيل $countPresent انصراف و $countAbsent غياب بنجاح."
    ]);
}

public function checkOutOnlyIndex(Request $request)
{
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    $date = $request->query('date', now()->subDay()->format('Y-m-d'));
    $parsedDate = Carbon::parse($date);
    $selectedProject = $request->query('project');
    $selectedDepartment = $request->query('department');

    $projects = Project::whereIn('id', $projectIds)->get();

    $departments = collect();
    $allRegularEmployees = collect();

    if ($selectedProject && in_array($selectedProject, $projectIds)) {
        // جلب الأقسام التي لها موظفون في المشروع المحدد
        $departments = \App\Models\Department::whereHas('employees', function ($q) use ($selectedProject) {
            $q->where('project_id', $selectedProject);
        })->get();

        $query = Employee::with(['shift', 'attendances' => function ($q) use ($date) {
            $q->whereDate('date', $date);
        }])
            ->where('employee_type', '!=', 'vip')
            ->where('is_active', true)
            ->where('project_id', $selectedProject)
            ->whereHas('attendances', function ($q) use ($date) {
                $q->whereDate('date', $date)
                  ->whereNull('check_in')
                  ->whereNotNull('check_out');
            });

        if ($selectedDepartment) {
            $query->where('department_id', $selectedDepartment);
        }

        $allRegularEmployees = $query->get();

        // Attach today_attendance to each employee
        $allRegularEmployees->each(function ($employee) use ($date) {
            $employee->today_attendance = $employee->attendances->firstWhere('date', $date);
        });
    }

    // التحقق من الشروط (مثل الإجازة، التعيين)
    $excludedByInactive = 0;
    $excludedByLeave = 0;
    $excludedByHireDate = 0;
    $excludedByCompleteAttendance = 0;

    $eligibleEmployees = $allRegularEmployees->filter(function ($employee) use ($date, $parsedDate, &$excludedByInactive, &$excludedByLeave, &$excludedByHireDate, &$excludedByCompleteAttendance) {
        if (!$employee->is_active) {
            $excludedByInactive++;
            return false;
        }

        if (Carbon::parse($employee->hire_date)->gt($date)) {
            $excludedByHireDate++;
            return false;
        }

        $attendance = $employee->today_attendance;
        if (!$attendance || !is_null($attendance->check_in) || is_null($attendance->check_out)) {
            $excludedByCompleteAttendance++;
            return false;
        }

        $hasLeave = $employee->leaveRequests()
            ->where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->where('status', 'approved')
            ->exists();

        if ($hasLeave) {
            $excludedByLeave++;
            return false;
        }

        return true;
    });

    $isHoliday = $this->isHoliday($parsedDate);
    $holidayDetails = null;
    if ($isHoliday) {
        $weeklyHoliday = Setting::where('key', 'weekly_holiday')->first()->value ?? 'Friday';
        if ($parsedDate->isDayOfWeek(strtolower($weeklyHoliday))) {
            $holidayDetails = [
                'type' => 'إجازة أسبوعية',
                'name' => $weeklyHoliday,
            ];
        } else {
            $holiday = Holiday::where('date', $parsedDate->toDateString())->first();
            $holidayDetails = [
                'type' => 'إجازة رسمية',
                'name' => $holiday->name ?? 'إجازة رسمية',
            ];
        }
    }

    return view('attendance.check_out_only', compact(
        'eligibleEmployees',
        'date',
        'isHoliday',
        'holidayDetails',
        'excludedByInactive',
        'excludedByLeave',
        'excludedByHireDate',
        'excludedByCompleteAttendance',
        'projects',
        'selectedProject',
        'selectedDepartment',
        'departments'
    ));
}

public function checkOutOnlyStore(Request $request)
{
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    $validated = $request->validate([
        'date' => 'required|date',
        'employees_data' => 'required|array',
        'employees_data.*.id' => 'exists:employees,id',
        'employees_data.*.status' => 'required|in:present,absent',
    ]);

    $date = Carbon::parse($validated['date']);
    $employeesData = $validated['employees_data'];

    $countPresent = 0;
    $countAbsent = 0;
    $errors = [];

    foreach ($employeesData as $item) {
        $employee = Employee::with('shift')
            ->whereIn('project_id', $projectIds)
            ->where('employee_type', '!=', 'vip')
            ->find($item['id']);

        if (!$employee) {
            $errors[] = "الموظف غير موجود أو ليس ضمن مشاريعك.";
            continue;
        }

        $hireDate = Carbon::parse($employee->hire_date);
        if ($date->lt($hireDate)) {
            $errors[] = "لا يمكن تسجيل حضور {$employee->name} لأن التاريخ قبل تاريخ التعيين.";
            continue;
        }

        $hasLeave = $employee->leaveRequests()
            ->where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->where('status', 'approved')
            ->exists();

        if ($hasLeave) {
            $errors[] = "لا يمكن تسجيل {$employee->name} لأنه في إجازة معتمدة.";
            continue;
        }

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $date)
            ->first();

        if (!$attendance || !is_null($attendance->check_in) || is_null($attendance->check_out)) {
            $errors[] = "لا يوجد سجل انصراف بدون حضور لـ {$employee->name}.";
            continue;
        }

        $shift = $employee->shift;
        if (!$shift && $item['status'] === 'present') {
            $errors[] = "لا يمكن تسجيل حضور {$employee->name} لأنه لا يملك شيفت.";
            continue;
        }

        if ($item['status'] === 'present') {
            $attendance->check_in = $shift->start_time;
            $attendance->status = 'present';
            $attendance->late_minutes = 0; // Recalculate if needed
            $attendance->absence_minutes = 0;
            $attendance->overtime_minutes = 0;
            $attendance->notes = 'حضور جماعي تلقائي';
            $countPresent++;
        } elseif ($item['status'] === 'absent') {
            $attendance->check_in = null;
            $attendance->check_out = null;
            $attendance->status = 'absent';
            $attendance->late_minutes = 0;
            $attendance->absence_minutes = 0; // نفس طريقة دالة store
            $attendance->overtime_minutes = 0;
            $attendance->notes = 'غياب جماعي تلقائي';
            $countAbsent++;
        }

        $attendance->save();

        // تطبيق الجزاءات والمكافآت
        $this->applyBonusesAndPenalties($attendance, $employee, $shift, $date);
    }

    return response()->json([
        'success' => true,
        'count_present' => $countPresent,
        'count_absent' => $countAbsent,
        'errors' => $errors,
        'message' => "تم تسجيل $countPresent حضور و $countAbsent غياب بنجاح."
    ]);
}

 
    
}