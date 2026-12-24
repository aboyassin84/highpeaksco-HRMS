<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\EmployeeHistory;
use App\Models\EmployeePenalty;
use App\Models\EmployeeBonus;
use App\Models\LeaveRequest;
use App\Models\Holiday;
use App\Models\Penalty;
use App\Models\Setting;
use App\Models\FingerprintLog;
use App\Models\Shift;
use App\Models\Project;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Models\FingerprintSyncEvent;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;

class AttendanceController extends Controller
{
  
    /**
     * عرض قائمة سجلات الحضور مع تصفية حسب الموظف، الشهر، أو التاريخ
     */
public function index(Request $request)
{
    ini_set('memory_limit', '256M');
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $selectedDepartmentFilter = $request->query('department_filter', 'all');
    $isAjax = $request->ajax() || $request->has('draw');

    $query = Attendance::with(['employee.department', 'employee.project', 'bonuses', 'penalties', 'creator', 'updater'])
        ->whereHas('employee', function ($q) use ($projectIds, $request, $selectedDepartmentFilter) {
            $q->whereIn('project_id', $projectIds);

            if ($selectedDepartmentFilter !== 'all') {
                if ($selectedDepartmentFilter === 'operational_only') {
                    $q->whereHas('department', function ($deptQ) {
                        $deptQ->where('name', 'like', '%القوة التشغيلية و العمالة%');
                    });
                } elseif ($selectedDepartmentFilter === 'except_operational') {
                    $q->whereHas('department', function ($deptQ) {
                        $deptQ->where('name', 'not like', '%القوة التشغيلية و العمالة%');
                    });
                } elseif (str_starts_with($selectedDepartmentFilter, 'dept_')) {
                    $selectedDeptId = str_replace('dept_', '', $selectedDepartmentFilter);
                    $q->where('department_id', $selectedDeptId);
                }
            }

            if ($projectId = $request->query('project_id')) {
                $q->where('project_id', $projectId);
            }

            if ($isActive = $request->query('is_active')) {
                if ($isActive === 'active') {
                    $q->where('is_active', true);
                } elseif ($isActive === 'inactive') {
                    $q->where('is_active', false);
                } elseif ($isActive === 'vip') {
                    $q->where('employee_type', 'vip');
                } elseif ($isActive === 'excluded') {
                    $q->where('employee_type', 'excluded');
                }
            }
        });

    if (!$request->query('month') && !$request->query('employee_id') && !$request->query('date')) {
        $query->whereMonth('date', now()->month)->whereYear('date', now()->year);
    }

    if ($employeeId = $request->query('employee_id')) {
        $query->where('employee_id', $employeeId);
    }

    if ($month = $request->query('month')) {
        $query->whereMonth('date', Carbon::parse($month)->month)
            ->whereYear('date', Carbon::parse($month)->year);
    }

    if ($date = $request->query('date')) {
        $query->whereDate('date', $date);
    }

    if ($status = $request->query('status')) {
        $query->where('status', $status);
    }

    if ($search = $request->input('search.value')) {
        $query->where(function ($q) use ($search) {
            $q->where('date', 'like', "%{$search}%")
              ->orWhere('status', 'like', "%{$search}%")
              ->orWhereHas('employee', function ($emp) use ($search) {
                  $emp->where('name', 'like', "%{$search}%")
                      ->orWhere('id', 'like', "%{$search}%")
                      ->orWhere('job_title', 'like', "%{$search}%")
                      ->orWhere('job_number', 'like', "%{$search}%");
              });
        });
    }

    $start = max(0, (int) $request->input('start', 0));
    $perPage = (int) $request->input('length', 40);
    if ($perPage === -1) {
        $perPage = 500;
    }
    if ($perPage < 1) {
        $perPage = 40;
    }
    $page = intdiv($start, $perPage) + 1;

    $attendances = $query->orderBy('date', 'desc')
        ->paginate($perPage, ['*'], 'page', $page);

    if ($isAjax) {
        $total = $attendances->total();
        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => $total,
            'recordsFiltered' => $total,
            'data' => $attendances->items(),
        ]);
    }

    $allEmployees = Employee::whereIn('project_id', $projectIds)
        ->with(['shift:id,start_time,end_time', 'project:id,name'])
        ->get(['id', 'name', 'job_number', 'is_active', 'project_id', 'shift_id']);
    $employees = $allEmployees->where('is_active', true)->values();

    $departments = Department::whereIn('id', function ($deptQuery) use ($projectIds) {
        $deptQuery->select('department_id')
            ->from('employees')
            ->whereIn('project_id', $projectIds)
            ->distinct();
    })->select('id', 'name')->get();

    $orderedProjectIds = array_values(array_filter(array_map('intval', $projectIds)));
    $projects = $orderedProjectIds === []
        ? collect()
        : Project::whereIn('id', $orderedProjectIds)
            ->orderByRaw('FIELD(id, ' . implode(',', $orderedProjectIds) . ')')
            ->get();

    return view('attendance.attendances', compact(
        'employees',
        'allEmployees',
        'projects',
        'departments',
        'selectedDepartmentFilter'
    ));
}

public function getDailyAttendanceCount(Request $request)
{
    $request->validate([
        'project_id' => 'required|exists:projects,id',
        'date' => 'required|date',
        'department_filter' => 'nullable|string',
    ]);

    $baseQuery = Attendance::where('date', $request->date)
        ->whereHas('employee', function($q) use ($request) {
            $q->where('project_id', $request->project_id);

            // تطبيق فلتر الأقسام
            if ($request->filled('department_filter') && $request->department_filter !== 'all') {
                $q->whereHas('department', function($dq) use ($request) {
                    $filter = $request->department_filter;
                    if ($filter === 'operational_only') {
                        $dq->where('name', 'like', '%القوة التشغيلية و العمالة%');
                    } elseif ($filter === 'except_operational') {
                        $dq->where('name', 'not like', '%القوة التشغيلية و العمالة%');
                    } elseif (str_starts_with($filter, 'dept_')) {
                        $deptId = substr($filter, 5);
                        $dq->where('id', $deptId);
                    }
                });
            }
        });

    // استخدام استعلام واحد سريع لجلب كل الإحصائيات
    $statusCounts = (clone $baseQuery)->selectRaw('status, COUNT(*) as count')
        ->groupBy('status')
        ->pluck('count', 'status');

    $total = $baseQuery->count();
    $vip = (clone $baseQuery)->whereHas('employee', fn($q) => $q->where('employee_type', 'vip'))->count();
    $excluded = (clone $baseQuery)->whereHas('employee', fn($q) => $q->where('employee_type', 'excluded'))->count();

    return response()->json([
        'total' => $total,
        'normal' => $total - $vip - $excluded,
        'vip' => $vip,
        'excluded' => $excluded,
        'present' => $statusCounts->get('present', 0),
        'late' => $statusCounts->get('late', 0),
        'absent' => $statusCounts->get('absent', 0),
        'early_leave' => $statusCounts->get('early_leave', 0),
        'leave' => $statusCounts->get('leave', 0),
        'sick_leave' => $statusCounts->get('sick_leave', 0),
        'on_mission' => $statusCounts->get('on_mission', 0),
        'unpaid_leave' => $statusCounts->get('unpaid_leave', 0),
    ]);
}

public function edit($id)
{
    $attendance = Attendance::findOrFail($id);
    return response()->json($attendance);
}


/**
 * عرض صفحة حضور الموظفين VIP
 */
public function vipIndex(Request $request)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    $date = $request->query('date', Carbon::today()->format('Y-m-d'));
    $parsedDate = Carbon::parse($date);

    $selectedProject = $request->query('project', null); // null يعني لا اختيار بعد، لن يظهر موظفين

    $projects = Project::whereIn('id', $projectIds)->get();

    $allVipEmployees = collect();

    if ($selectedProject) {
        if ($selectedProject === 'all') {
            $allVipEmployees = Employee::with(['shift', 'department'])
                ->where('employee_type', 'vip')
                ->whereIn('project_id', $projectIds)
                ->get();
        } else {
            if (in_array($selectedProject, $projectIds)) {
                $allVipEmployees = Employee::with(['shift', 'department'])
                    ->where('employee_type', 'vip')
                    ->where('project_id', $selectedProject)
                    ->get();
            }
        }
    }

    $returnToWorkMap = collect();
    if ($allVipEmployees->isNotEmpty()) {
        $returnToWorkMap = EmployeeHistory::whereIn('employee_id', $allVipEmployees->pluck('id'))
            ->where('change_type', 'work_return')
            ->orderBy('change_date', 'desc')
            ->orderBy('id', 'desc')
            ->get()
            ->groupBy('employee_id')
            ->map(fn ($group) => $group->first()->change_date);
    }

    // حساب عدد المستبعدين
    $excludedByInactive = 0;
    $excludedByLeave = 0;
    $excludedByHireDate = 0;

    $eligibleEmployees = $allVipEmployees->filter(function ($employee) use ($date, $parsedDate, &$excludedByInactive, &$excludedByLeave, &$excludedByHireDate, $returnToWorkMap) {
        // غير النشط يظهر إذا كان ما زال على رأس العمل في التاريخ المختار
        if (!$employee->is_active) {
            $workEnd = $employee->work_end_date
                ? Carbon::parse($employee->work_end_date)->startOfDay()
                : null;
            $selectedDay = Carbon::parse($date)->startOfDay();
            if (!$workEnd || $workEnd->lt($selectedDay)) {
                $excludedByInactive++;
                return false;
            }
        }

        $returnDate = $returnToWorkMap->get($employee->id);
        if ($returnDate && Carbon::parse($returnDate)->gt($date)) {
            return false;
        }

        // التحقق من تاريخ التعيين
        if (Carbon::parse($employee->hire_date)->gt($date)) {
            $excludedByHireDate++;
            return false;
        }

        // التحقق من الحضور
        $hasAttendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $date)
            ->exists();
        if ($hasAttendance) {
            return false; // لا نحسبه كسبب ظهور
        }

        // التحقق من الأجازة
        $hasLeave = $employee->leaveRequests()
            ->where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->where('status', 'approved')
            ->exists();
        if ($hasLeave) {
            $excludedByLeave++;
            return false;
        }

        // إذا اجتاز كل الشروط، يُعتبر مؤهلاً
        return true;
    });

    // --- التحقق من إن كان اليوم أجازة ---
    $isHoliday = $this->isHoliday($parsedDate);
    $holidayDetails = null;
    if ($isHoliday) {
        $weeklyHoliday = Setting::where('key', 'weekly_holiday')->first()->value ?? 'Friday';
        if ($parsedDate->isDayOfWeek(strtolower($weeklyHoliday))) {
            $holidayDetails = [
                'type' => 'أجازة أسبوعية',
                'name' => $weeklyHoliday,
            ];
        } else {
            $holiday = Holiday::where('date', $parsedDate->toDateString())->first();
            $holidayDetails = [
                'type' => 'أجازة رسمية',
                'name' => $holiday->name ?? 'أجازة رسمية',
            ];
        }
    }

    return view('attendance.vip_attendance', compact(
        'eligibleEmployees',
        'date',
        'isHoliday',
        'holidayDetails',
        'excludedByInactive',
        'excludedByLeave',
        'excludedByHireDate',
        'projects',
        'selectedProject'
    ));
}

/**
 * حفظ سجلات حضور الموظفين VIP (يدعم AJAX)
 */
public function vipStore(Request $request)
{
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    $validated = $request->validate(
        [
            'date' => 'required|date|before_or_equal:today',
            'employee_ids' => 'nullable|array',
            'employee_ids.*' => 'exists:employees,id',
        ],
        [
            'date.required' => 'حقل التاريخ مطلوب',
            'date.date' => 'صيغة التاريخ غير صحيحة',
            'date.before_or_equal' => 'لا يُسمح باختيار تاريخ مستقبلي',
        ]
    );

    $date = Carbon::parse($validated['date']);
    $employeeIds = $validated['employee_ids'] ?? [];

    $employees = Employee::with('shift')
        ->whereIn('id', $employeeIds)
        ->where('employee_type', 'vip')
        ->whereIn('project_id', $projectIds)
        ->get();

    $returnToWorkMap = collect();
    if ($employees->isNotEmpty()) {
        $returnToWorkMap = EmployeeHistory::whereIn('employee_id', $employees->pluck('id'))
            ->where('change_type', 'work_return')
            ->orderBy('change_date', 'desc')
            ->orderBy('id', 'desc')
            ->get()
            ->groupBy('employee_id')
            ->map(fn ($group) => $group->first()->change_date);
    }

    $count = 0;
    $errors = [];

    foreach ($employees as $employee) {
        $returnDate = $returnToWorkMap->get($employee->id);
        if ($returnDate && $date->lt(Carbon::parse($returnDate))) {
            $errors[] = "لا يمكن تسجيل حضور {$employee->name} لأن التاريخ قبل تاريخ العودة للعمل.";
            continue;
        }

        // التحقق من تاريخ التعيين
        $hireDate = Carbon::parse($employee->hire_date);
        if ($date->lt($hireDate)) {
            $errors[] = "لا يمكن تسجيل حضور {$employee->name} لأن التاريخ قبل تاريخ التعيين.";
            continue;
        }

        if (!$employee->is_active) {
            $workEnd = $employee->work_end_date
                ? Carbon::parse($employee->work_end_date)->startOfDay()
                : null;
            if (!$workEnd || $date->copy()->startOfDay()->gt($workEnd)) {
                $errors[] = "لا يمكن تسجيل حضور {$employee->name} لأن التاريخ بعد تاريخ انتهاء العمل.";
                continue;
            }
        }

        if (!$employee->shift) {
            $errors[] = "لا يمكن تسجيل حضور {$employee->name} لأنه لا يملك شيفت.";
            continue;
        }

        // تحقق من وجود حضور مسبق
        $exists = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $date)
            ->exists();
        if ($exists) {
            $errors[] = "يوجد سجل حضور سابق لـ {$employee->name}.";
            continue;
        }

        // تحقق من طلب أجازة
        $hasLeave = $employee->leaveRequests()
            ->where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->where('status', 'approved')
            ->exists();
        if ($hasLeave) {
            $errors[] = "لديه طلب أجازة معتمد لـ {$employee->name}.";
            continue;
        }
        
        $shiftForThisDay = $this->getShiftForDate($employee, $date);
        
        // إنشاء الحضور مع جميع المقاييس = 0
        $attendance = Attendance::create([
            'employee_id' => $employee->id,
            'date' => $date->toDateString(),
            'check_in' => $shiftForThisDay->start_time,
            'check_out' => $shiftForThisDay->end_time,
            'status' => 'present',
            'late_minutes' => 0,
            'absence_minutes' => 0,
            'overtime_minutes' => 0,
            'notes' => 'حضور VIP تلقائي',
        ]);
        
        // ✅ تطبيق الدالة للتأكد من عدم وجود جزاءات (ستتخطى لأن employee_type = vip)
        $this->applyBonusesAndPenalties($attendance, $employee, $shiftForThisDay, $date);
        
        $count++;
    }

    if ($request->wantsJson() || $request->ajax()) {
        return response()->json([
            'success' => true,
            'count' => $count,
            'errors' => $errors,
            'message' => $count > 0 
                ? "تم تسجيل حضور $count موظف بنجاح." 
                : "لم يتم تسجيل أي حضور."
        ]);
    }

    return redirect()->route('vip_attendance.index', ['date' => $date])
        ->with('success', "تم تسجيل حضور $count موظف بنجاح.")
        ->with('errors', $errors);
}


public function regularIndex(Request $request)
{
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    $date = $request->query('date', now()->format('Y-m-d'));
    $parsedDate = Carbon::parse($date)->startOfDay();
    if ($parsedDate->gt(Carbon::today())) {
        return redirect()->route('attendance.regular', array_filter([
            'project' => $request->query('project'),
            'department' => $request->query('department'),
            'date' => now()->format('Y-m-d'),
        ]))->with('error', 'لا يُسمح باختيار تاريخ مستقبلي');
    }
    $date = $parsedDate->toDateString();
    $selectedProject = $request->query('project');
    $selectedDepartment = $request->query('department');

    $projects = Project::whereIn('id', $projectIds)->get();

    $departments = collect();
    $allRegularEmployees = collect();
    $attendanceRecords = collect();

    if ($selectedProject && in_array($selectedProject, $projectIds)) {
        $departments = \App\Models\Department::whereHas('employees', function ($q) use ($selectedProject) {
            $q->where('project_id', $selectedProject);
        })->get();

        // ✅ التعديل الأساسي: إضافة شرط ليشمل الموظفين غير النشطين
        $query = Employee::with('shift')
            ->whereIn('employee_type', ['normal', 'excluded'])
            ->where('project_id', $selectedProject)
            ->where(function ($q) use ($date) {
                // الموظفين النشطين
                $q->where('is_active', true)
                  // أو الموظفين غير النشطين الذين لديهم work_end_date بعد أو يساوي التاريخ المختار
                  ->orWhere(function ($subQ) use ($date) {
                      $subQ->where('is_active', false)
                           ->whereNotNull('work_end_date')
                           ->where('work_end_date', '>=', $date);
                  });
            });

        if ($selectedDepartment) {
            $query->where('department_id', $selectedDepartment);
        }

        $allRegularEmployees = $query->get();

        // ✅ ✅ ✅ فلتر جديد: استبعاد الموظفين الذين لم يعودوا للعمل بعد
        $allRegularEmployees = $allRegularEmployees->filter(function ($employee) use ($date) {
            // 1. التحقق من تاريخ العودة للعمل (work_return)
            $lastReturn = \App\Models\EmployeeHistory::where('employee_id', $employee->id)
                ->where('change_type', 'work_return')
                ->orderBy('change_date', 'desc')
                ->first();
            
            $selectedDate = Carbon::parse($date);
            
            // إذا كان هناك عودة للعمل
            if ($lastReturn) {
                $returnDate = Carbon::parse($lastReturn->change_date);
                
                // ✅ إذا كان تاريخ العودة بعد التاريخ المختار → استبعاد الموظف
                if ($returnDate->greaterThan($selectedDate)) {
                    return false;
                }
            }
            
            // 2. التحقق من تاريخ التوظيف (حماية إضافية)
            if ($employee->hire_date) {
                $hireDate = Carbon::parse($employee->hire_date);
                
                // ✅ إذا كان تاريخ التوظيف بعد التاريخ المختار → استبعاد الموظف
                if ($hireDate->greaterThan($selectedDate)) {
                    return false;
                }
            }
            
            // ✅ اجتاز جميع الفحوصات → يبقى في القائمة
            return true;
        });

        // ✅ جلب سجلات الحضور فقط للموظفين المتبقين بعد الفلتر
        $attendanceRecords = Attendance::whereIn('employee_id', $allRegularEmployees->pluck('id'))
            ->whereDate('date', '>=', $date)
            ->whereDate('date', '<=', now())
            ->get()
            ->groupBy('employee_id');
    }

    $excludedByInactive = 0;
    $excludedByLeave = 0;
    $excludedByHireDate = 0;
    $excludedByHasAttendance = 0;
    $excludedByReturnDate = 0; // ⭐ جديد

    $eligibleEmployees = $allRegularEmployees->filter(function ($employee) use ($date, $parsedDate, &$excludedByInactive, &$excludedByLeave, &$excludedByHireDate, &$excludedByHasAttendance, &$excludedByReturnDate, $attendanceRecords) {
        
        // ✅ معالجة الموظف غير النشط - نفس منطق Dashboard
        if (!$employee->is_active) {
            if (empty($employee->work_end_date)) {
                $excludedByInactive++;
                return false;
            }
            
            $workEndDate = Carbon::parse($employee->work_end_date);
            $selectedDate = Carbon::parse($date);
            
            if ($workEndDate->lessThan($selectedDate)) {
                $excludedByInactive++;
                return false;
            }
            
            // ✅ للموظف غير النشط: نتحقق إذا كان عنده حضور مستقبلي بعد التاريخ المختار
            $employeeAttendances = $attendanceRecords[$employee->id] ?? collect();
            $hasFutureAttendance = $employeeAttendances->isNotEmpty() && 
                $employeeAttendances->pluck('date')->filter(function ($attendanceDate) use ($date) {
                    return Carbon::parse($attendanceDate)->gt($date);
                })->isNotEmpty();

            if (!$hasFutureAttendance) {
                // لا يزال يظهر لأن تاريخ انتهاء خدمته يسمح
                // لا نستبعده هنا
            }
        }

        // ✅ التحقق من تاريخ التعيين (تم بالفعل في الفلتر السابق ولكن نكرره للأمان)
        if (Carbon::parse($employee->hire_date)->gt($date)) {
            $excludedByHireDate++;
            return false;
        }

        // ✅ التحقق من وجود سجل حضور في هذا اليوم
        $hasAttendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $date)
            ->exists();

        if ($hasAttendance) {
            $excludedByHasAttendance++;
            return false;
        }

        // ✅ التحقق من وجود أجازة معتمدة
        $hasApprovedLeave = $employee->leaveRequests()
            ->where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->where('status', 'approved')
            ->exists();

        if ($hasApprovedLeave) {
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
                'type' => 'أجازة أسبوعية',
                'name' => $weeklyHoliday,
            ];
        } else {
            $holiday = Holiday::where('date', $parsedDate->toDateString())->first();
            $holidayDetails = [
                'type' => 'أجازة رسمية',
                'name' => $holiday->name ?? 'أجازة رسمية',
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
        'excludedByReturnDate', 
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
        'date' => 'required|date|before_or_equal:today',
        'employees_data' => 'required|array',
        'employees_data.*.id' => 'exists:employees,id',
        'employees_data.*.status' => 'required|in:present,absent,leave,sick_leave,on_mission,unpaid_leave',
    ], [
        'date.before_or_equal' => 'لا يُسمح بتسجيل حضور جماعي في تاريخ مستقبلي',
    ]);

    $date = Carbon::parse($validated['date']);
    $employeesData = $validated['employees_data'];

    // إضافة متغيرات جديدة للعد
    $countPresent = 0;
    $countAbsent = 0;
    $countLeave = 0;
    $countSickLeave = 0;
    $countUnpaidLeave = 0;
    $countOnMission = 0; // ✅ تم إضافة هذا السطر
    $errors = [];

    foreach ($employeesData as $item) {
        $employee = Employee::with('shift')
            ->whereIn('project_id', $projectIds)
            ->whereIn('employee_type', ['normal', 'excluded'])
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

        // ⚠️ التعديل الصحيح: التحقق من الأجازة المعتمدة
        $hasLeave = $employee->leaveRequests()
            ->where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->where('status', 'approved')
            ->exists();

        if ($hasLeave) {
            $errors[] = "لا يمكن تسجيل {$employee->name} لأنه في أجازة معتمدة بالفعل في هذا التاريخ.";
            continue;
        }

        $exists = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $date)
            ->exists();

        if ($exists) {
            $errors[] = "يوجد سجل حضور سابق لـ {$employee->name}.";
            continue;
        }

        // 🔴 احصل على الشيفت الصحيح
        $shiftForThisDay = $this->getShiftForDate($employee, $date);

        if (!$shiftForThisDay) {
            return back()->with('error', 'لم يتم تعيين شيفت لهذا الموظف');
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

        // التعامل مع كل حالة حسب النوع
        if ($item['status'] === 'present') {
            $attendanceData['check_in'] = $shiftForThisDay->start_time;  
            $attendanceData['check_out'] = $shiftForThisDay->end_time; 
            $attendanceData['notes'] = 'حضور جماعي تلقائي';
            $countPresent++;
        } elseif ($item['status'] === 'absent') {
            $attendanceData['check_in'] = null;
            $attendanceData['check_out'] = null;
            $attendanceData['absence_minutes'] = 0;
            $attendanceData['notes'] = 'غياب جماعي تلقائي';
            $countAbsent++;
        } elseif ($item['status'] === 'leave') {
            $attendanceData['check_in'] = null;
            $attendanceData['check_out'] = null;
            $attendanceData['notes'] = 'أجازة بمرتب جماعي تلقائي';
            $countLeave++;
        } elseif ($item['status'] === 'sick_leave') {
            $attendanceData['check_in'] = null;
            $attendanceData['check_out'] = null;
            $attendanceData['notes'] = 'أجازة مرضية جماعية تلقائية';
            $countSickLeave++;
        } elseif ($item['status'] === 'unpaid_leave') {
            $attendanceData['check_in'] = null;
            $attendanceData['check_out'] = null;
            $attendanceData['notes'] = 'أجازة بدون مرتب جماعية تلقائية';
            $countUnpaidLeave++;
        } elseif ($item['status'] === 'on_mission') {
            $attendanceData['check_in'] = null;
            $attendanceData['check_out'] = null;
            $attendanceData['notes'] = 'مهمة بالخارج جماعية تلقائية';
            $countOnMission++;
        }

        $attendance = Attendance::create($attendanceData);

        // تطبيق الجزاءات والمكافآت
        $this->applyBonusesAndPenalties($attendance, $employee, $shiftForThisDay, $date);
    }

    // بناء رسالة النجاح مع جميع الإحصائيات
    $message = "تم التسجيل بنجاح: ";
    $stats = [];
    
    if ($countPresent > 0) $stats[] = "$countPresent حضور";
    if ($countAbsent > 0) $stats[] = "$countAbsent غياب";
    if ($countLeave > 0) $stats[] = "$countLeave أجازة بمرتب";
    if ($countSickLeave > 0) $stats[] = "$countSickLeave أجازة مرضية";
    if ($countUnpaidLeave > 0) $stats[] = "$countUnpaidLeave أجازة بدون مرتب";
    if ($countOnMission > 0) $stats[] = "$countOnMission مهمة بالخارج";

    $message .= implode('، ', $stats);

    return response()->json([
        'success' => true,
        'count_present' => $countPresent,
        'count_absent' => $countAbsent,
        'count_leave' => $countLeave,
        'count_sick_leave' => $countSickLeave,
        'count_unpaid_leave' => $countUnpaidLeave,
        'count_on_mission' => $countOnMission, // ✅ تم إضافة هذا السطر
        'errors' => $errors,
        'message' => $message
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
    $selectedEmployeeId = $request->query('employee_id'); // ← أضف هذا للفلتر

    $projects = Project::whereIn('id', $projectIds)->get();

    $departments = collect();
    $allRegularEmployees = collect();
    

    if ($selectedProject && in_array($selectedProject, $projectIds)) {
        $departments = \App\Models\Department::whereHas('employees', function ($q) use ($selectedProject) {
            $q->where('project_id', $selectedProject);
        })->get();

        $query = Employee::with(['shift', 'attendances' => function ($q) use ($date) {
            $q->whereDate('date', $date);
        }])
            ->where('employee_type', '=', 'normal')
            ->where('project_id', $selectedProject)
            ->whereHas('attendances', function ($q) use ($date) {
                $q->whereDate('date', $date)
                  ->whereNotNull('check_in')
                  ->whereNull('check_out');
            });

        // ← أضف فلتر الموظف
        if ($selectedEmployeeId) {
            $query->where('id', $selectedEmployeeId);
        }

        if ($selectedDepartment) {
            $query->where('department_id', $selectedDepartment);
        }

        $allRegularEmployees = $query->get();

        $allRegularEmployees->each(function ($employee) use ($date) {
            $employee->today_attendance = $employee->attendances->firstWhere('date', $date);
        });
    }

    // التحقق من الشروط
    $excludedByInactive = 0;
    $excludedByLeave = 0;
    $excludedByHireDate = 0;
    $excludedByCompleteAttendance = 0;

    $eligibleEmployees = $allRegularEmployees->filter(function ($employee) use ($date, $parsedDate, &$excludedByInactive, &$excludedByLeave, &$excludedByHireDate, &$excludedByCompleteAttendance) {
        if (Carbon::parse($employee->hire_date)->gt($date)) {
            $excludedByHireDate++;
            return false;
        }

        $attendance = $employee->today_attendance;
        if (!$attendance || is_null($attendance->check_in) || !is_null($attendance->check_out)) {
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
                'type' => 'أجازة أسبوعية',
                'name' => $weeklyHoliday,
            ];
        } else {
            $holiday = Holiday::where('date', $parsedDate->toDateString())->first();
            $holidayDetails = [
                'type' => 'أجازة رسمية',
                'name' => $holiday->name ?? 'أجازة رسمية',
            ];
        }
    }

    // ← جلب قائمة الموظفين للفلتر (أضف هذا القسم)
    $employees = Employee::whereIn('project_id', $projectIds)
        ->where('employee_type', '=', 'normal')
        ->where('is_active', true)
        ->orderBy('name')
        ->get();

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
        'departments',
        'employees' // ← أضف هذا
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
        'employees_data.*.status' => 'required|in:present,absent,early_checkout', // إضافة early_checkout
        'employees_data.*.check_out_time' => [
            'nullable',
            'date_format:H:i',
            function ($attribute, $value, $fail) use ($request) {
                $index = explode('.', $attribute)[1]; // الحصول على الفهرس (مثل 0، 1، ...)
                $status = $request->employees_data[$index]['status'];
                if (in_array($status, ['present', 'early_checkout']) && is_null($value)) {
                    $fail('حقل وقت الانصراف مطلوب عند اختيار انصراف أو انصراف مبكر.');
                }
            },
        ],
    ]);

    $date = Carbon::parse($validated['date']);
    $employeesData = $validated['employees_data'];

    $countPresent = 0;
    $countAbsent = 0;
    $countEarlyCheckout = 0;
    $errors = [];

    foreach ($employeesData as $item) {
        
       
        $employee = Employee::with('shift')
            ->whereIn('project_id', $projectIds)
            ->where('employee_type', '=', 'normal')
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
            $errors[] = "لا يمكن تسجيل {$employee->name} لأنه في أجازة معتمدة.";
            continue;
        }
        
        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $date)
            ->first();
            
            
        // ✅ إذا كان اليوم "مهمة بالخارج"، تخطى
if ($attendance && $attendance->status === 'on_mission') {
    $errors[] = "الموظف {$employee->name} في مهمة بالخارج في هذا اليوم.";
    continue;
}

        

        if (!$attendance || is_null($attendance->check_in) || !is_null($attendance->check_out)) {
            $errors[] = "لا يوجد سجل حضور بدون انصراف لـ {$employee->name}.";
            continue;
        }

        // 🔴 احصل على الشيفت الصحيح
$shiftForThisDay = $this->getShiftForDate($employee, $date);

if (!$shiftForThisDay) {
    return back()->with('error', 'لم يتم تعيين شيفت لهذا الموظف');
}

        // التحقق من أن وقت الانصراف ليس قبل وقت الحضور
        if (in_array($item['status'], ['present', 'early_checkout']) && $item['check_out_time']) {
            $checkInTime = Carbon::createFromFormat('H:i', substr($attendance->check_in, 0, 5));
            $checkOutTime = Carbon::createFromFormat('H:i', $item['check_out_time']);
            if ($checkOutTime->lessThanOrEqualTo($checkInTime)) {
                $checkOutTime->addDay(); // التعامل مع الشيفتات الليلية
            }
            if ($checkOutTime->lessThan($checkInTime)) {
                $errors[] = "وقت الانصراف لـ {$employee->name} لا يمكن أن يكون قبل وقت الحضور.";
                continue;
            }
        }

        if ($item['status'] === 'present') {
            $attendance->check_out = $shiftForThisDay->end_time; 
            $attendance->status = 'present';
            $attendance->notes = 'انصراف جماعي تلقائي';
            $countPresent++;
        } elseif ($item['status'] === 'early_checkout') {
            $attendance->check_out = Carbon::createFromFormat('H:i', $item['check_out_time'])->format('H:i:s');
            $attendance->status = 'early_leave'; // استخدام early_leave لتتوافق مع النظام
            $attendance->notes = 'انصراف مبكر جماعي تلقائي';
            $countEarlyCheckout++;
        } elseif ($item['status'] === 'absent') {
            $attendance->check_in = null;
            $attendance->check_out = null;
            $attendance->status = 'absent';
            $attendance->notes = 'غياب جماعي تلقائي';
            $countAbsent++;
        }

        // حساب مقاييس الحضور
        if (in_array($item['status'], ['present', 'early_checkout'])) {
            $metrics = $this->calculateAttendanceMetrics(
                $attendance->check_in,
                $attendance->check_out,
                $shiftForThisDay->start_time,  // استخدم الشيفت الصحيح
    $shiftForThisDay->end_time,
                $date
            );
            $attendance->status = $metrics['status'];
            $attendance->late_minutes = $metrics['late_minutes'];
            $attendance->absence_minutes = $metrics['absence_minutes'];
            $attendance->overtime_minutes = $metrics['overtime_minutes'];
        } else {
            $attendance->late_minutes = 0;
            $attendance->absence_minutes = 0;
            $attendance->overtime_minutes = 0;
        }

        $attendance->save();

        // تطبيق الجزاءات والمكافآت
        $this->applyBonusesAndPenalties($attendance, $employee, $shiftForThisDay, $date);

        // إعادة تطبيق الجزاءات التراكمية للشهر بأكمله
        $monthYear = $date->format('Y-m');
        $this->reapplyCumulativePenalties($employee->id, $monthYear);
    }

    return response()->json([
        'success' => true,
        'count_present' => $countPresent,
        'count_absent' => $countAbsent,
        'count_early_checkout' => $countEarlyCheckout,
        'errors' => $errors,
        'message' => "تم تسجيل $countPresent انصراف، $countAbsent غياب، و $countEarlyCheckout انصراف مبكر بنجاح."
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
            ->where('employee_type', '=', 'normal')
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

    // التحقق من الشروط (مثل الأجازة، التعيين)
    $excludedByInactive = 0;
    $excludedByLeave = 0;
    $excludedByHireDate = 0;
    $excludedByCompleteAttendance = 0;

    $eligibleEmployees = $allRegularEmployees->filter(function ($employee) use ($date, $parsedDate, &$excludedByInactive, &$excludedByLeave, &$excludedByHireDate, &$excludedByCompleteAttendance) {
        // if (!$employee->is_active) {
        //     $excludedByInactive++;
        //     return false;
        // }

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
                'type' => 'أجازة أسبوعية',
                'name' => $weeklyHoliday,
            ];
        } else {
            $holiday = Holiday::where('date', $parsedDate->toDateString())->first();
            $holidayDetails = [
                'type' => 'أجازة رسمية',
                'name' => $holiday->name ?? 'أجازة رسمية',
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
            'employees_data.*.status' => 'required|in:present,absent,late_check_in',
            'employees_data.*.check_in_time' => [
                'nullable',
                'date_format:H:i',
                function ($attribute, $value, $fail) use ($request) {
                    $index = explode('.', $attribute)[1];
                    $status = $request->employees_data[$index]['status'];
                    if (in_array($status, ['present', 'late_check_in']) && is_null($value)) {
                        $fail('حقل وقت الحضور مطلوب عند اختيار حضور أو حضور متأخر.');
                    }
                },
            ],
        ]);

        $date = Carbon::parse($validated['date']);
        $employeesData = $validated['employees_data'];

        $countPresent = 0;
        $countAbsent = 0;
        $countLateCheckIn = 0;
        $errors = [];

        foreach ($employeesData as $item) {
            

            $employee = Employee::with('shift')
                ->whereIn('project_id', $projectIds)
                ->where('employee_type', '=', 'normal')
                ->find($item['id']);

            if (!$employee) {
                $errors[] = "الموظف غير موجود أو ليس ضمن مشاريعك.";
                continue;
            }
                        // 🔴 احصل على الشيفت الصحيح
$shiftForThisDay = $this->getShiftForDate($employee, $date);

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
                $errors[] = "لا يمكن تسجيل {$employee->name} لأنه في أجازة معتمدة.";
                continue;
            }
 

            $attendance = Attendance::where('employee_id', $employee->id)
                ->whereDate('date', $date)
                ->first();
                
                           // ✅ إذا كان اليوم "مهمة بالخارج"، تخطى
if ($attendance && $attendance->status === 'on_mission') {
    $errors[] = "الموظف {$employee->name} في مهمة بالخارج في هذا اليوم.";
    continue;
}

            if (!$attendance || is_null($attendance->check_out) || !is_null($attendance->check_in)) {
                $errors[] = "لا يوجد سجل انصراف بدون حضور لـ {$employee->name}.";
                continue;
            }



if (!$shiftForThisDay) {
    return back()->with('error', 'لم يتم تعيين شيفت لهذا الموظف');
}

            // التحقق من أن وقت الحضور ليس بعد وقت الانصراف
            if (in_array($item['status'], ['present', 'late_check_in']) && $item['check_in_time']) {
                $checkOutTime = Carbon::createFromFormat('H:i', substr($attendance->check_out, 0, 5));
                $checkInTime = Carbon::createFromFormat('H:i', $item['check_in_time']);
                if ($checkInTime->greaterThanOrEqualTo($checkOutTime)) {
                    $checkOutTime->addDay(); // التعامل مع الشيفتات الليلية
                }
                if ($checkInTime->greaterThan($checkOutTime)) {
                    $errors[] = "وقت الحضور لـ {$employee->name} لا يمكن أن يكون بعد وقت الانصراف.";
                    continue;
                }
            }

            if ($item['status'] === 'present') {
                 $attendance->check_in = $shiftForThisDay->start_time; 
                $attendance->status = 'present';
                $attendance->notes = 'حضور جماعي تلقائي';
                $countPresent++;
            } elseif ($item['status'] === 'late_check_in') {
                $attendance->check_in = Carbon::createFromFormat('H:i', $item['check_in_time'])->format('H:i:s');
                $attendance->status = 'late'; // استخدام late لتتوافق مع النظام
                $attendance->notes = 'حضور متأخر جماعي تلقائي';
                $countLateCheckIn++;
            } elseif ($item['status'] === 'absent') {
                $attendance->check_in = null;
                $attendance->check_out = null;
                $attendance->status = 'absent';
                $attendance->notes = 'غياب جماعي تلقائي';
                $countAbsent++;
            }

            // حساب مقاييس الحضور
            if (in_array($item['status'], ['present', 'late_check_in'])) {
                $metrics = $this->calculateAttendanceMetrics(
    $attendance->check_in,
    $attendance->check_out,
    $shiftForThisDay->start_time,
    $shiftForThisDay->end_time,
    $date
);
                $attendance->status = $metrics['status'];
                $attendance->late_minutes = $metrics['late_minutes'];
                $attendance->absence_minutes = $metrics['absence_minutes'];
                $attendance->overtime_minutes = $metrics['overtime_minutes'];
            } else {
                $attendance->late_minutes = 0;
                $attendance->absence_minutes = 0;
                $attendance->overtime_minutes = 0;
            }

            $attendance->save();

            // تطبيق الجزاءات والمكافآت
            $this->applyBonusesAndPenalties($attendance, $employee, $shiftForThisDay, $date);

            // إعادة تطبيق الجزاءات التراكمية للشهر بأكمله
            $monthYear = $date->format('Y-m');
            $this->reapplyCumulativePenalties($employee->id, $monthYear);
        }

        return response()->json([
            'success' => true,
            'count_present' => $countPresent,
            'count_absent' => $countAbsent,
            'count_late_check_in' => $countLateCheckIn,
            'errors' => $errors,
            'message' => "تم تسجيل $countPresent حضور، $countAbsent غياب، و $countLateCheckIn حضور متأخر بنجاح."
        ]);
    }
    private function missingAttendanceTimeMessage($actionType, $status, $checkIn, $checkOut): ?string
    {
        $blank = fn ($time) => $time === null || $time === '';

        if ($actionType === 'check_in_only' && $blank($checkIn)) {
            return 'تسجيل الحضور فقط يحتاج وقت الحضور.';
        }

        if ($actionType === 'check_out_only' && $blank($checkOut)) {
            return 'تسجيل الانصراف فقط يحتاج وقت الانصراف.';
        }

        if ($actionType === 'check_in_out' && in_array($status, ['present', 'late', 'early_leave'], true) && $blank($checkIn)) {
            return 'وقت الحضور مطلوب.';
        }

        if ($actionType === 'check_in_out' && in_array($status, ['present', 'early_leave'], true) && $blank($checkOut)) {
            return 'وقت الانصراف مطلوب.';
        }

        return null;
    }

    /**
     * إضافة سجل حضور جديد
     */
    public function store(Request $request)
    {
        

        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date|before_or_equal:today',
            'action_type' => 'required|in:check_in_only,check_out_only,check_in_out',
            'status' => 'required_if:action_type,check_in_out|in:present,absent,late,early_leave,leave,sick_leave,on_mission,unpaid_leave',
            'check_in' => [
                'nullable',
                'date_format:H:i',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->action_type === 'check_in_only' || ($request->action_type === 'check_in_out' && in_array($request->status, ['present', 'late', 'early_leave']))) {
                        if (is_null($value)) {
                            $fail('حقل وقت الحضور مطلوب.');
                        }
                    }
                },
            ],
            'check_out' => [
                'nullable',
                'date_format:H:i',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->action_type === 'check_in_out' && in_array($request->status, ['present', 'early_leave'])) {
                        if (is_null($value)) {
                            $fail('حقل وقت الانصراف مطلوب.');
                        }
                    }
                },
            ],
            'notes' => 'nullable|string',
        ]);

        $timeError = $this->missingAttendanceTimeMessage(
            $validated['action_type'],
            $validated['status'] ?? null,
            $validated['check_in'] ?? null,
            $validated['check_out'] ?? null
        );
        if ($timeError) {
            return back()->with('error', $timeError)->withInput();
        }

        $employee = Employee::with('shift')
            ->whereIn('project_id', $projectIds)
            ->findOrFail($validated['employee_id']);

        // التحقق من أن تاريخ الحضور ليس قبل تاريخ التعيين
        $attendanceDate = Carbon::parse($validated['date']);
        $hireDate = Carbon::parse($employee->hire_date);

        if ($attendanceDate->lt($hireDate)) {
            return back()->with('error', 'لا يمكن تسجيل حضور لهذا الموظف في هذا التاريخ لأنه قبل تاريخ تعيينه (تاريخ التعيين: ' . $employee->hire_date . ')');
        }
       // 🔴 احصل على الشيفت الصحيح
$shiftForThisDay = $this->getShiftForDate($employee, $attendanceDate);

if (!$shiftForThisDay) {
    return back()->with('error', 'لم يتم تعيين شيفت لهذا الموظف');
}

        $hasLeave = LeaveRequest::where('employee_id', $validated['employee_id'])
            ->where('start_date', '<=', $validated['date'])
            ->where('end_date', '>=', $validated['date'])
            ->where('status', 'approved')
            ->exists();

        if ($hasLeave) {
            return back()->with('error', 'لا يمكن تسجيل حضور لهذا الموظف في هذا التاريخ لأنه في أجازة مُعتمدة');
        }

        $exists = Attendance::where('employee_id', $validated['employee_id'])
            ->whereDate('date', $validated['date'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'يوجد سجل حضور لهذا الموظف في هذا التاريخ');
        }

        $startTime = substr($shiftForThisDay->start_time, 0, 5);
$endTime = $shiftForThisDay->end_time ? substr($shiftForThisDay->end_time, 0, 5) : null;

        $data = [
            'employee_id' => $validated['employee_id'],
            'date' => $validated['date'],
            'check_in' => $validated['check_in'],
            'check_out' => $validated['action_type'] === 'check_in_only' ? null : $validated['check_out'],
            'status' => $validated['action_type'] === 'check_in_out' ? $validated['status'] : 'present',
            'late_minutes' => 0,
            'absence_minutes' => 0,
            'overtime_minutes' => 0,
            'notes' => $validated['notes'],
        ];

        if ($validated['action_type'] === 'check_in_out' && in_array($data['status'], ['absent', 'leave', 'sick_leave' ,'on_mission', 'unpaid_leave'])) {
            // عند الحالة "غائب" أو "أجازة"، لا حاجة لحساب المقاييس، ويتم تعيين الحقول إلى null
            $data['check_in'] = null;
            $data['check_out'] = null;
        } elseif ($validated['check_in']) {
            // حساب المقاييس فقط إذا كان هناك check_in وحالة ليست "غائب" أو "أجازة"
            $metrics = $this->calculateAttendanceMetrics(
                $validated['check_in'],
                $validated['action_type'] === 'check_in_out' ? $validated['check_out'] : null,
                $startTime,
                $endTime,
                $attendanceDate
            );
            $data['status'] = $metrics['status'];
            $data['late_minutes'] = $metrics['late_minutes'];
            $data['absence_minutes'] = $metrics['absence_minutes'];
            $data['overtime_minutes'] = $metrics['overtime_minutes'];
        }

       

        $attendance = Attendance::create($data);

        if ($validated['action_type'] === 'check_in_out' && $validated['check_out']) {
            $this->applyBonusesAndPenalties($attendance, $employee, $shiftForThisDay, Carbon::parse($validated['date']));
        } elseif (in_array($data['status'], ['absent', 'leave', 'sick_leave', 'unpaid_leave'])) {
            // تطبيق جزاء الغياب مباشرة إذا كانت الحالة "غائب" أو "أجازة"
            $this->applyBonusesAndPenalties($attendance, $employee, $shiftForThisDay, Carbon::parse($validated['date']));
        }

        return redirect()->route('attendances.index')->with('success', 'تم إضافة سجل الحضور بنجاح');
    }
    /**
     * مخصصة لتسجيل check_out فقط
     */
    public function storeCheckOut(Request $request)
    {
        

        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'check_out' => 'required|date_format:H:i',
        ]);

        $employee = Employee::with('shift')
            ->whereIn('project_id', $projectIds)
            ->findOrFail($validated['employee_id']);
        // 🔴 احصل على الشيفت الصحيح
$shiftForThisDay = $this->getShiftForDate($employee, Carbon::parse($validated['date']));

if (!$shiftForThisDay) {
    return back()->with('error', 'لم يتم تعيين شيفت لهذا الموظف');
}

        $attendance = Attendance::where('employee_id', $validated['employee_id'])
            ->whereDate('date', $validated['date'])
            ->whereNotNull('check_in')
            ->whereNull('check_out')
            ->first();

        if (!$attendance) {
            return back()->with('error', 'لا يوجد سجل حضور لهذا الموظف في هذا التاريخ بدون انصراف');
        }

        $startTime = substr($shiftForThisDay->start_time, 0, 5);
        $endTime = $shiftForThisDay->end_time ? substr($shiftForThisDay->end_time, 0, 5) : null;

        try {
            // تنظيف check_in و check_out لضمان تنسيق HH:MM
            $checkIn = substr($attendance->check_in, 0, 5);
            $checkOut = substr($validated['check_out'], 0, 5);

            

            $metrics = $this->calculateAttendanceMetrics(
                $checkIn,
                $checkOut,
                $startTime,
                $endTime,
                Carbon::parse($validated['date'])
            );

            $attendance->update([
                'check_out' => $checkOut,
                'status' => $metrics['status'],
                'late_minutes' => $metrics['late_minutes'],
                'absence_minutes' => $metrics['absence_minutes'],
                'overtime_minutes' => $metrics['overtime_minutes'],
            ]);

            $this->applyBonusesAndPenalties($attendance, $employee, $shiftForThisDay, Carbon::parse($validated['date']));
            return redirect()->route('attendances.index')->with('success', 'تم تسجيل الانصراف بنجاح');
        } catch (\Exception $e) {
           
            return back()->with('error', 'حدث خطأ أثناء تسجيل الانصراف: ' . $e->getMessage());
        }
    }

    // دالة جلب الموظفين بدون تسجيل خروج
    public function getEmployeesWithCheckInOnly(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        $date = $request->query('date');

        if (!$date || !Carbon::hasFormat($date, 'Y-m-d')) {
            return response()->json(['employees' => []], 400);
        }

        $employees = Employee::with(['shift', 'attendances' => function ($query) use ($date) {
            $query->whereDate('date', $date)->whereNotNull('check_in')->whereNull('check_out');
        }])
            ->whereHas('attendances', function ($query) use ($date) {
                $query->whereDate('date', $date)->whereNotNull('check_in')->whereNull('check_out');
            })
            ->whereIn('project_id', $projectIds)
            ->get()
            ->map(function ($employee) {
                $attendance = $employee->attendances->first();
                return [
                    'id' => $employee->id,
                    'name' => $employee->name,
                    'shift' => $employee->shift ? [
                        'start_time' => substr($employee->shift->start_time, 0, 5),
                        'end_time' => substr($employee->shift->end_time, 0, 5)
                    ] : null,
                    'attendance' => $attendance ? [
                        'check_in' => substr($attendance->check_in, 0, 5)
                    ] : null
                ];
            });

        return response()->json(['employees' => $employees]);
    }


    // دالة جلب سجل الحضور
    public function getAttendance(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        $attendance = Attendance::where('employee_id', $request->employee_id)
            ->whereDate('date', $request->date)
            ->whereHas('employee', function ($query) use ($projectIds) {
                $query->whereIn('project_id', $projectIds);
            })
            ->first();

        return response()->json(['attendance' => $attendance]);
    }

/**
 * إعادة تطبيق الجزاءات التراكمية لموظف في شهر معين
 * @param int $employeeId
 * @param string $monthYear تنسيق: 'YYYY-MM'
 */
protected function reapplyCumulativePenalties($employeeId, $monthYear)
{
    $employee = Employee::find($employeeId);
    
    // ✅✅✅ استثناء VIP و Excluded من الجزاءات التراكمية فقط
    $exemptTypes = ['vip', 'excluded'];
    if ($employee && in_array($employee->employee_type, $exemptTypes)) {
        // حذف أي جزاءات تراكمية موجودة لهم (للتأكد من عدم وجود أي جزاءات قديمة)
        EmployeePenalty::where('employee_id', $employeeId)
            ->whereHas('penalty', function ($query) {
                $query->where('rule_type', 'cumulative_late');
            })
            ->delete();
        return; // الخروج من الدالة - لا نطبق جزاءات تراكمية على VIP و Excluded
    }

    $date = Carbon::createFromFormat('Y-m', $monthYear);
    $startDate = $date->startOfMonth()->toDateString();
    $endDate = $date->endOfMonth()->toDateString();

    // جلب الإعدادات
    $enableLatePenalties = Setting::isLatePenaltiesEnabled();
    $penaltyMultiplier = (float) Setting::getPenaltyMultiplier() ?? 1.0;
    $penaltyPolicy = Setting::getPenaltyPolicy() ?? 'keep';
    $lateThreshold = Penalty::whereIn('rule_type', ['single_late', 'cumulative_late'])->min('late_threshold') ?? 5;

    if (!$enableLatePenalties) {
        return;
    }

    // حذف الجزاءات التراكمية الحالية للشهر (لإعادة الحساب)
    EmployeePenalty::where('employee_id', $employeeId)
        ->whereDate('applied_date', '>=', $startDate)
        ->whereDate('applied_date', '<=', $endDate)
        ->whereHas('penalty', function ($query) {
            $query->where('rule_type', 'cumulative_late');
        })
        ->delete();

    // جلب جميع سجلات الحضور في الشهر
    $attendances = Attendance::where('employee_id', $employeeId)
        ->where('status', '!=', 'on_mission')
        ->whereDate('date', '>=', $startDate)
        ->whereDate('date', '<=', $endDate) 
        ->orderBy('date', 'asc')
        ->get();

    // جلب قواعد الجزاءات التراكمية
    $cumulativePenalties = Penalty::where('rule_type', 'cumulative_late')->get();

    if ($cumulativePenalties->isEmpty()) {
        return;
    }

    $employee = Employee::with('shift')->findOrFail($employeeId);

    // معالجة كل سجل حضور بالترتيب
    foreach ($attendances as $attendance) {
        $date = Carbon::parse($attendance->date);
        
        // 1. احصل على الشيفت الصحيح لليوم
        $shiftForThisDay = $this->getShiftForDate($employee, $attendance->date);
        
        // 2. أعد حساب late_minutes بالشيفت الصحيح
        $metrics = $this->calculateAttendanceMetrics(
            $attendance->check_in,
            $attendance->check_out,
            $shiftForThisDay->start_time,
            $shiftForThisDay->end_time,
            $date
        );
        
        // 3. حدث late_minutes في السجل نفسه إذا اختلف
        if ($attendance->late_minutes != $metrics['late_minutes'] || 
            $attendance->overtime_minutes != $metrics['overtime_minutes']) {
            
            $attendance->late_minutes = $metrics['late_minutes'];
            $attendance->overtime_minutes = $metrics['overtime_minutes'];
            $attendance->save();
        }
        
        foreach ($cumulativePenalties as $penalty) {
            // استرجاع آخر جزاء تراكمي سابق
            $latestCumulativePenalty = EmployeePenalty::where('employee_id', $employeeId)
                ->where('penalty_id', $penalty->id)
                ->whereDate('applied_date', '<=', $date)
                ->whereDate('applied_date', '>=', $startDate) 
                ->latest('applied_date')
                ->first();

            // حساب عدد التأخيرات بعد آخر جزاء (أو من بداية الشهر)
            $lateQuery = Attendance::where('employee_id', $employeeId)
                ->where('late_minutes', '>=', $lateThreshold)
                ->whereDate('date', '<=', $date);

            if ($latestCumulativePenalty) {
                $lateQuery->whereDate('date', '>', $latestCumulativePenalty->applied_date);
            } else {
                $lateQuery->whereDate('date', '>=', $startDate);
            }

            $lateCount = $lateQuery->count();

            if ($lateCount >= $penalty->late_count) {
                $amount = $this->calculatePenaltyAmount($penalty, $employee, $penaltyMultiplier);
                EmployeePenalty::create([
                    'employee_id' => $employeeId,
                    'penalty_id' => $penalty->id,
                    'attendance_id' => $attendance->id,
                    'amount' => $amount,
                    'applied_date' => $date,
                    'notes' => "تأخيرات تراكمية: {$lateCount} مرات",
                ]);

                // إذا كانت السياسة delete، احذف الجزاءات الفردية في الفترة
                if ($penaltyPolicy === 'delete') {
                    $singleStartDate = $latestCumulativePenalty ? $latestCumulativePenalty->applied_date : $startDate;
                    EmployeePenalty::where('employee_id', $employeeId)
                        ->whereDate('applied_date', '>=', $singleStartDate)
                        ->whereDate('applied_date', '<=', $date)
                        ->whereHas('penalty', function ($query) {
                            $query->where('rule_type', 'single_late');
                        })
                        ->delete();
                }
            }
        }
    }
}

public function recalculateFullMonthForm(Request $request)
{
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projects = Project::whereIn('id', $projectIds)->get();
    
    $selectedProjectId = $request->get('project_id', $projectIds[0] ?? null);
    $selectedMonth = $request->get('month', now()->format('Y-m'));
    $searchTerm = $request->get('search', '');
    
    $employees = collect();
    $stats = null;
    
    if ($selectedProjectId && $selectedMonth) {
        $startDate = Carbon::parse($selectedMonth)->startOfMonth();
        $endDate = Carbon::parse($selectedMonth)->endOfMonth();
        
        $employeesQuery = Employee::where('project_id', $selectedProjectId)
            ->whereHas('attendances', function($q) use ($startDate, $endDate) {
                $q->whereBetween('date', [$startDate, $endDate])
                  ->where(function($subQuery) {
                      $subQuery->whereNotNull('check_in')
                               ->orWhereNotNull('check_out');
                  });
            })
            ->with(['department']);
        
        // ✅ إضافة البحث بالاسم والرقم الوظيفي
        if (!empty($searchTerm)) {
            $employeesQuery->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('job_number', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('id', 'LIKE', "%{$searchTerm}%");
            });
        }
        
        $employees = $employeesQuery
            ->withCount([
                'attendances as attendance_count' => function($q) use ($startDate, $endDate) {
                    $q->whereBetween('date', [$startDate, $endDate])
                      ->where(function($subQuery) {
                          $subQuery->whereNotNull('check_in')
                                   ->orWhereNotNull('check_out');
                      });
                },
                'attendances as late_count' => function($q) use ($startDate, $endDate) {
                    $q->whereBetween('date', [$startDate, $endDate])
                      ->where('late_minutes', '>', 0);
                },
                'penalties as early_leave_count' => function($q) use ($startDate, $endDate) {
                    $q->whereBetween('applied_date', [$startDate, $endDate])
                      ->where(function($pq) {
                          $pq->where('notes', 'like', '%انصراف مبكر%')
                             ->orWhereHas('penalty', function($pen) {
                                 $pen->where('rule_type', 'early_leave');
                             });
                      });
                },
                'attendances as overtime_days_count' => function($q) use ($startDate, $endDate) {
                    $q->whereBetween('date', [$startDate, $endDate])
                      ->where('overtime_minutes', '>', 0);
                },
                'penalties as penalties_count' => function($q) use ($startDate, $endDate) {
                    $q->whereBetween('applied_date', [$startDate, $endDate]);
                },
                'bonuses as bonuses_count' => function($q) use ($startDate, $endDate) {
                    $q->whereBetween('applied_date', [$startDate, $endDate]);
                }
            ])
            ->orderBy('name')
            ->get();
        
        $stats = [
            'total_employees' => $employees->count(),
            'total_attendance' => $employees->sum('attendance_count'),
            'total_late_days' => $employees->sum('late_count'),
            'total_early_leave_days' => $employees->sum('early_leave_count'),
            'total_overtime_days' => $employees->sum('overtime_days_count'),
            'employees_with_late' => $employees->filter(fn($e) => $e->late_count > 0)->count(),
        ];
    }
    
    return view('attendance.recalculate-month', compact(
        'projects', 
        'selectedProjectId', 
        'selectedMonth',
        'searchTerm',
        'employees', 
        'stats'
    ));
}

/**
 * البحث عن الموظفين لإعادة الحساب (AJAX - بدون ريلود)
 */
public function searchEmployees(Request $request)
{
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    
    $projectId = $request->get('project_id');
    $month = $request->get('month');
    $searchTerm = $request->get('search', '');
    
    $startDate = Carbon::parse($month)->startOfMonth();
    $endDate = Carbon::parse($month)->endOfMonth();
    
    $employeesQuery = Employee::where('project_id', $projectId)
        ->whereHas('attendances', function($q) use ($startDate, $endDate) {
            $q->whereBetween('date', [$startDate, $endDate])
              ->where(function($subQuery) {
                  $subQuery->whereNotNull('check_in')
                           ->orWhereNotNull('check_out');
              });
        })
        ->with(['department']);
    
    // ✅ البحث بالاسم أو الرقم الوظيفي أو المعرف
    if (!empty($searchTerm)) {
        $employeesQuery->where(function($q) use ($searchTerm) {
            $q->where('name', 'LIKE', "%{$searchTerm}%")
              ->orWhere('job_number', 'LIKE', "%{$searchTerm}%")
              ->orWhere('id', 'LIKE', "%{$searchTerm}%");
        });
    }
    
    $employees = $employeesQuery
        ->withCount([
            'attendances as attendance_count' => function($q) use ($startDate, $endDate) {
                $q->whereBetween('date', [$startDate, $endDate])
                  ->where(function($subQuery) {
                      $subQuery->whereNotNull('check_in')
                               ->orWhereNotNull('check_out');
                  });
            },
            'attendances as late_count' => function($q) use ($startDate, $endDate) {
                $q->whereBetween('date', [$startDate, $endDate])
                  ->where('late_minutes', '>', 0);
            },
            'penalties as early_leave_count' => function($q) use ($startDate, $endDate) {
                $q->whereBetween('applied_date', [$startDate, $endDate])
                  ->where(function($pq) {
                      $pq->where('notes', 'like', '%انصراف مبكر%')
                         ->orWhereHas('penalty', function($pen) {
                             $pen->where('rule_type', 'early_leave');
                         });
                  });
            },
            'attendances as overtime_days_count' => function($q) use ($startDate, $endDate) {
                $q->whereBetween('date', [$startDate, $endDate])
                  ->where('overtime_minutes', '>', 0);
            },
            'penalties as penalties_count' => function($q) use ($startDate, $endDate) {
                $q->whereBetween('applied_date', [$startDate, $endDate]);
            },
            'bonuses as bonuses_count' => function($q) use ($startDate, $endDate) {
                $q->whereBetween('applied_date', [$startDate, $endDate]);
            }
        ])
        ->orderBy('name')
        ->get();
    
    // ✅ حساب الإحصائيات
    $stats = [
        'total_employees' => $employees->count(),
        'total_attendance' => $employees->sum('attendance_count'),
        'total_late_days' => $employees->sum('late_count'),
        'total_early_leave_days' => $employees->sum('early_leave_count'),
        'total_overtime_days' => $employees->sum('overtime_days_count'),
        'total_penalties' => $employees->sum('penalties_count'),
    ];
    
    // ✅ تنسيق البيانات لإرسالها كـ JSON
    $formattedEmployees = $employees->map(function($employee) {
        return [
            'id' => $employee->id,
            'name' => $employee->name,
            'job_number' => $employee->job_number ?? $employee->id,
            'department_name' => $employee->department ? $employee->department->name : '-',
            'attendance_count' => $employee->attendance_count,
            'late_count' => $employee->late_count,
            'early_leave_count' => $employee->early_leave_count,
            'overtime_days_count' => $employee->overtime_days_count,
            'penalties_count' => $employee->penalties_count,
        ];
    });
    
    return response()->json([
        'success' => true,
        'data' => [
            'employees' => $formattedEmployees,
            'stats' => $stats,
            'total_count' => $employees->count()
        ]
    ]);
}
/**
 * إعادة احتساب شهر كامل - تعيد حساب أيام الحضور والانصراف فقط
 * مع الحفاظ على جميع المكافآت والحالات الخاصة
 */
public function recalculateFullMonth(Request $request)
{
    $request->validate([
        'project_id' => 'required|exists:projects,id',
        'month' => 'required|date_format:Y-m',
        'employee_ids' => 'required|array',
        'employee_ids.*' => 'exists:employees,id',
    ]);
    
    $projectId = $request->project_id;
    $month = $request->month;
    $employeeIds = $request->employee_ids;
    
    ini_set('max_execution_time', 300);
    ini_set('memory_limit', '512M');
    
    $startTime = microtime(true);
    $results = [];
    
    \DB::beginTransaction();
    
    try {
        foreach ($employeeIds as $index => $employeeId) {
            $employee = Employee::with('shift')->find($employeeId);
            
            if (!$employee) {
                $results[] = [
                    'employee_id' => $employeeId,
                    'name' => 'غير معروف',
                    'status' => 'skipped',
                    'message' => 'الموظف غير موجود'
                ];
                continue;
            }
            
            $startDate = Carbon::parse($month)->startOfMonth();
            $endDate = Carbon::parse($month)->endOfMonth();
            
            // ✅✅✅ الخطوة 1: حفظ جميع المكافآت القديمة (لن نحذفها أبداً)
            $existingBonuses = EmployeeBonus::where('employee_id', $employeeId)
                ->whereBetween('applied_date', [$startDate, $endDate])
                ->get()
                ->keyBy('attendance_id');
            
            // ✅ الخطوة 2: حذف الجزاءات القديمة فقط (المكافآت تبقى كما هي)
            $deletedPenaltiesCount = EmployeePenalty::where('employee_id', $employeeId)
                ->whereBetween('applied_date', [$startDate, $endDate])
                ->delete();
            
            // ✅✅✅ لا نحذف المكافآت أبداً
            
            // ✅ الخطوة 3: جلب جميع سجلات الحضور
            $attendances = Attendance::where('employee_id', $employeeId)
                ->whereBetween('date', [$startDate, $endDate])
                ->get();
            
            $updatedCount = 0;
            $lateDaysCount = 0;
            $earlyLeaveDaysCount = 0;
            $overtimeDaysCount = 0;
            $specialStatuses = [
                'on_mission' => 0,
                'absent' => 0,
                'leave' => 0,
                'sick_leave' => 0,
                'unpaid_leave' => 0,
                'present' => 0,
                'late' => 0,
                'early_leave' => 0,
            ];
            
            foreach ($attendances as $attendance) {
                // ✅✅✅ حفظ الحالة الأصلية قبل أي تعديل
                $originalStatus = $attendance->status;
                $attendanceId = $attendance->id;
                
                // ✅✅✅ الحالات التي لا يتم تعديلها أبداً
                $protectedStatuses = [
                    'on_mission',    // مهمة عمل
                    'absent',        // غياب
                    'leave',         // أجازة بمرتب
                    'sick_leave',    // أجازة مرضية
                    'unpaid_leave',  // أجازة بدون مرتب
                ];
                
                // ============================================================
                // ✅✅✅ الحالة 1: مهمة عمل أو أجازة أو غياب - لا نغير أي شيء
                // ============================================================
                if (in_array($originalStatus, $protectedStatuses)) {
                    // ✅ نحتفظ بالحالة الأصلية كما هي
                    // ✅ لا نغير check_in ولا check_out
                    // ✅ لا نغير أي مقياس (late, absence, overtime)
                    
                    $specialStatuses[$originalStatus]++;
                    $updatedCount++;
                    
                    // ✅ نطبق الجزاءات فقط للحالات التي تستحق (الغياب والإجازة بدون مرتب)
                    if (in_array($originalStatus, ['absent', 'unpaid_leave'], true)) {
                        $shiftForThisDay = $this->getShiftForDate($employee, $attendance->date);
                        if ($shiftForThisDay) {
                            $this->applyPenaltiesOnly(
                                $attendance,
                                $employee,
                                $shiftForThisDay,
                                Carbon::parse($attendance->date)
                            );
                        }
                    }
                    
                    continue; // ✅ نخرج من الحلقة ولا نعدل أي شيء
                }
                
                // ============================================================
                // ✅✅✅ الحالة 2: حضور أو تأخير أو انصراف مبكر - نعيد الحساب
                // ============================================================
                // الحصول على الشيفت الصحيح لهذا اليوم
                $shiftForThisDay = $this->getShiftForDate($employee, $attendance->date);
                
                if (!$shiftForThisDay) {
                    \Log::warning("لا يوجد شيفت للموظف {$employee->name} في تاريخ {$attendance->date}");
                    continue;
                }
                
                // هذه الحالات فقط هي التي نحسبها من الصفر
                $metrics = $this->calculateAttendanceMetrics(
                    $attendance->check_in,
                    $attendance->check_out,
                    $shiftForThisDay->start_time,
                    $shiftForThisDay->end_time,
                    Carbon::parse($attendance->date),
                    $originalStatus
                );
                
                // تحديث السجل بالقيم الجديدة
                $attendance->update([
                    'late_minutes' => $metrics['late_minutes'],
                    'absence_minutes' => $metrics['absence_minutes'],
                    'overtime_minutes' => $metrics['overtime_minutes'],
                    'status' => $metrics['status'],
                ]);
                
                // إحصائيات
                if ($metrics['late_minutes'] > 0) $lateDaysCount++;
                if ($metrics['absence_minutes'] > 0) $earlyLeaveDaysCount++;
                if ($metrics['overtime_minutes'] > 0) $overtimeDaysCount++;
                $specialStatuses[$metrics['status']]++;
                
                // ✅ تطبيق الجزاءات فقط (بدون مكافآت)
                $this->applyPenaltiesOnly(
                    $attendance,
                    $employee,
                    $shiftForThisDay,
                    Carbon::parse($attendance->date)
                );
                
                $updatedCount++;
            }
            
            // ✅ الخطوة 6: إعادة حساب الجزاءات التراكمية (مع احترام الحالات الخاصة)
            $this->reapplyCumulativePenaltiesOnly($employeeId, $month);
            
            // جلب إحصائيات الجزاءات الجديدة
            $newPenaltiesCount = EmployeePenalty::where('employee_id', $employeeId)
                ->whereBetween('applied_date', [$startDate, $endDate])
                ->count();
            
            // جلب عدد المكافآت (ستكون نفس العدد لأننا لم نحذفها)
            $remainingBonusesCount = EmployeeBonus::where('employee_id', $employeeId)
                ->whereBetween('applied_date', [$startDate, $endDate])
                ->count();
            
            $results[] = [
                'employee_id' => $employeeId,
                'name' => $employee->name,
                'status' => 'completed',
                'is_active' => $employee->is_active,
                'attendances_updated' => $updatedCount,
                'late_days_count' => $lateDaysCount,
                'early_leave_days_count' => $earlyLeaveDaysCount,
                'overtime_days_count' => $overtimeDaysCount,
                'old_penalties_deleted' => $deletedPenaltiesCount,
                'new_penalties_total' => $newPenaltiesCount,
                'bonuses_kept' => $remainingBonusesCount,
                'bonuses_unchanged' => true,
                'special_statuses' => $specialStatuses,
                'progress' => round((($index + 1) / count($employeeIds)) * 100)
            ];
        }
        
        \DB::commit();
        
        $duration = round(microtime(true) - $startTime, 2);
        
        return response()->json([
            'success' => true,
            'message' => "✅ تم إعادة احتساب الشهر: تم تحديث الحضور والتأخير والانصراف المبكر فقط | الحالات الخاصة (مهمة عمل، غياب، أجازات) بقيت كما هي | المكافآت بقيت كما هي",
            'results' => $results,
            'duration' => $duration,
            'total_processed' => count($employeeIds)
        ]);
        
    } catch (\Exception $e) {
        \DB::rollBack();
        
        \Log::error('خطأ في إعادة احتساب الشهر الكامل', [
            'project_id' => $projectId,
            'month' => $month,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => '❌ حدث خطأ: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * تطبيق الجزاءات فقط (بدون مكافآت)
 * تستخدم عند إعادة احتساب الشهر للحفاظ على المكافآت
 */
private function applyPenaltiesOnly(Attendance $attendance, Employee $employee, Shift $shiftForThisDay, Carbon $date)
{
    // ✅✅✅ الحالات التي لا نطبق عليها أي جزاءات
    $noPenaltyStatuses = [
        'on_mission',    // مهمة عمل - لا جزاء
        'leave',         // أجازة بمرتب - لا جزاء
        'sick_leave',    // أجازة مرضية - لا جزاء (الخصم يتم في مكان آخر)
    ];
    
    if (in_array($attendance->status, $noPenaltyStatuses)) {
        return; // ✅ لا نطبق أي جزاء
    }

    // ✅ التحقق من نوع الموظف
    $isVip = $employee->employee_type === 'vip';
    $isExcluded = $employee->employee_type === 'excluded';
    $isExempt = $isVip || $isExcluded;

    // جلب الإعدادات
    $enablePenalties = Setting::isPenaltiesEnabled();
    $enableLatePenalties = Setting::isLatePenaltiesEnabled();
    $penaltyMultiplier = (float) (Setting::getPenaltyMultiplier() ?? 1);
    $absenceDeduction = Setting::getAbsenceDeduction();
    $lateThreshold = Penalty::whereIn('rule_type', ['single_late', 'cumulative_late'])->min('late_threshold') ?? 5;
    
    // حساب معدل الراتب
    $salary = $employee->base_salary > 0 ? $employee->base_salary : 3000;
    $dailyRate = $salary / 30;
    $hourlyRate = $dailyRate / $shiftForThisDay->hours;

    // ============================================================
    // ✅ جزاء الغياب - يطبق على الجميع (VIP + Excluded + Normal)
    // ============================================================
    if ($attendance->status === 'absent') {
        $penaltyAmount = round($dailyRate * $absenceDeduction * $penaltyMultiplier, 2);
        if ($penaltyAmount > 0) {
            EmployeePenalty::create([
                'employee_id' => $employee->id,
                'penalty_id' => null,
                'attendance_id' => $attendance->id,
                'amount' => $penaltyAmount,
                'applied_date' => $date,
                'notes' => "غياب بخصم: {$absenceDeduction} يوم",
            ]);
        }
        return; // ✅ بعد جزاء الغياب نخرج (حتى لو VIP)
    }

    // خصم الإجازة بدون مرتب — يطبق على الجميع (VIP + Excluded + Normal)
    if ($attendance->status === 'unpaid_leave') {
        $unpaidLeaveDeduction = Setting::getUnpaidLeaveDeduction() / 100;
        $penaltyAmount = round($dailyRate * $unpaidLeaveDeduction * $penaltyMultiplier, 2);
        if ($penaltyAmount > 0) {
            EmployeePenalty::create([
                'employee_id' => $employee->id,
                'penalty_id' => null,
                'attendance_id' => $attendance->id,
                'amount' => $penaltyAmount,
                'applied_date' => $date,
                'notes' => "أجازة بدون مرتب - خصم 100% من اليوم",
            ]);
        }
        return;
    }

    // ============================================================
    // ✅ إذا كان الموظف VIP أو Excluded، نخرج هنا (لا نطبق باقي الجزاءات)
    // ============================================================
    if ($isExempt) {
        return;
    }

    // ============================================================
    // ✅ باقي الجزاءات للموظفين العاديين فقط
    // ============================================================
    if (!$enablePenalties) {
        return;
    }

    // ✅ جزاء التأخير الفردي (فقط للحضور المتأخر)
    if ($enableLatePenalties && $attendance->status === 'late' && $attendance->late_minutes >= $lateThreshold) {
        $singlePenalties = Penalty::where('rule_type', 'single_late')->get();
        foreach ($singlePenalties as $penalty) {
            if ($attendance->late_minutes >= $penalty->late_threshold) {
                $amount = $this->calculatePenaltyAmount($penalty, $employee, $penaltyMultiplier);
                EmployeePenalty::create([
                    'employee_id' => $employee->id,
                    'penalty_id' => $penalty->id,
                    'attendance_id' => $attendance->id,
                    'amount' => $amount,
                    'applied_date' => $date,
                    'notes' => "تأخير: {$attendance->late_minutes} دقيقة",
                ]);
            }
        }
    }

    // ✅ جزاء الانصراف المبكر (فقط للحالة early_leave)
    if ($attendance->status === 'early_leave' && $attendance->absence_minutes > 0) {
        $absenceHours = $attendance->absence_minutes / 60;
        $roundedAbsenceHours = round($absenceHours, 2);
        $penaltyAmount = round($hourlyRate * $absenceHours * $penaltyMultiplier, 2);
        if ($penaltyAmount > 0) {
            EmployeePenalty::create([
                'employee_id' => $employee->id,
                'penalty_id' => null,
                'attendance_id' => $attendance->id,
                'amount' => $penaltyAmount,
                'applied_date' => $date,
                'notes' => "انصراف مبكر: {$roundedAbsenceHours} ساعة",
            ]);
        }
    }

    // ✅ جزاء الأجازة المرضية (إذا كانت الحالة sick_leave)
    if ($attendance->status === 'sick_leave') {
        $sickLeaveDeduction = Setting::getSickLeaveDeduction() / 100;
        $penaltyAmount = round($dailyRate * $sickLeaveDeduction * $penaltyMultiplier, 2);
        if ($penaltyAmount > 0) {
            EmployeePenalty::create([
                'employee_id' => $employee->id,
                'penalty_id' => null,
                'attendance_id' => $attendance->id,
                'amount' => $penaltyAmount,
                'applied_date' => $date,
                'notes' => "أجازة مرضية - خصم " . Setting::getSickLeaveDeduction() . "% من اليوم",
            ]);
        }
    }
}

/**
 * إعادة تطبيق الجزاءات التراكمية فقط (بدون مكافآت)
 */
protected function reapplyCumulativePenaltiesOnly($employeeId, $monthYear)
{
    $employee = Employee::find($employeeId);
    
    // ✅✅✅ استثناء VIP و Excluded من الجزاءات التراكمية
    $exemptTypes = ['vip', 'excluded'];
    if ($employee && in_array($employee->employee_type, $exemptTypes)) {
        // حذف أي جزاءات تراكمية موجودة لهم
        EmployeePenalty::where('employee_id', $employeeId)
            ->whereHas('penalty', function ($query) {
                $query->where('rule_type', 'cumulative_late');
            })
            ->delete();
        return;
    }

    $date = Carbon::createFromFormat('Y-m', $monthYear);
    $startDate = $date->startOfMonth()->toDateString();
    $endDate = $date->endOfMonth()->toDateString();

    // جلب الإعدادات
    $enableLatePenalties = Setting::isLatePenaltiesEnabled();
    $penaltyMultiplier = (float) Setting::getPenaltyMultiplier() ?? 1.0;
    $penaltyPolicy = Setting::getPenaltyPolicy() ?? 'keep';
    $lateThreshold = Penalty::whereIn('rule_type', ['single_late', 'cumulative_late'])->min('late_threshold') ?? 5;

    if (!$enableLatePenalties) {
        return;
    }

    // حذف الجزاءات التراكمية الحالية للشهر (لإعادة الحساب)
    EmployeePenalty::where('employee_id', $employeeId)
        ->whereDate('applied_date', '>=', $startDate)
        ->whereDate('applied_date', '<=', $endDate)
        ->whereHas('penalty', function ($query) {
            $query->where('rule_type', 'cumulative_late');
        })
        ->delete();

    // جلب جميع سجلات الحضور في الشهر (فقط الحضور والتأخير)
    $attendances = Attendance::where('employee_id', $employeeId)
        ->whereIn('status', ['present', 'late']) // ✅ فقط الحضور والتأخير
        ->whereDate('date', '>=', $startDate)
        ->whereDate('date', '<=', $endDate)
        ->orderBy('date', 'asc')
        ->get();

    // جلب قواعد الجزاءات التراكمية
    $cumulativePenalties = Penalty::where('rule_type', 'cumulative_late')->get();

    if ($cumulativePenalties->isEmpty()) {
        return;
    }

    $employee = Employee::with('shift')->findOrFail($employeeId);

    // معالجة كل سجل حضور بالترتيب
    foreach ($attendances as $attendance) {
        // ✅ فقط نحسب الجزاءات التراكمية للتأخير
        if ($attendance->late_minutes < $lateThreshold) {
            continue; // ليس تأخير كافي للجزاء التراكمي
        }
        
        $date = Carbon::parse($attendance->date);
        
        foreach ($cumulativePenalties as $penalty) {
            // استرجاع آخر جزاء تراكمي سابق
            $latestCumulativePenalty = EmployeePenalty::where('employee_id', $employeeId)
                ->where('penalty_id', $penalty->id)
                ->whereDate('applied_date', '<=', $date)
                ->whereDate('applied_date', '>=', $startDate)
                ->latest('applied_date')
                ->first();

            // حساب عدد التأخيرات بعد آخر جزاء (أو من بداية الشهر)
            $lateQuery = Attendance::where('employee_id', $employeeId)
                ->where('late_minutes', '>=', $lateThreshold)
                ->whereDate('date', '<=', $date);

            if ($latestCumulativePenalty) {
                $lateQuery->whereDate('date', '>', $latestCumulativePenalty->applied_date);
            } else {
                $lateQuery->whereDate('date', '>=', $startDate);
            }

            $lateCount = $lateQuery->count();

            if ($lateCount >= $penalty->late_count) {
                $amount = $this->calculatePenaltyAmount($penalty, $employee, $penaltyMultiplier);
                EmployeePenalty::create([
                    'employee_id' => $employeeId,
                    'penalty_id' => $penalty->id,
                    'attendance_id' => $attendance->id,
                    'amount' => $amount,
                    'applied_date' => $date,
                    'notes' => "تأخيرات تراكمية: {$lateCount} مرات",
                ]);

                // إذا كانت السياسة delete، احذف الجزاءات الفردية في الفترة
                if ($penaltyPolicy === 'delete') {
                    $singleStartDate = $latestCumulativePenalty ? $latestCumulativePenalty->applied_date : $startDate;
                    EmployeePenalty::where('employee_id', $employeeId)
                        ->whereDate('applied_date', '>=', $singleStartDate)
                        ->whereDate('applied_date', '<=', $date)
                        ->whereHas('penalty', function ($query) {
                            $query->where('rule_type', 'single_late');
                        })
                        ->delete();
                }
            }
        }
    }
}

/**
 * التحقق من تقدم العملية (للـ AJAX)
 */
public function getRecalculationProgress(Request $request)
{
    $progress = session('recalculation_progress', ['current' => 0, 'total' => 0, 'status' => 'idle']);
    return response()->json($progress);
}
    /**
     * تعديل سجل حضور موجود
     */
  /**
 * تعديل سجل حضور موجود
 */
public function update(Request $request, Attendance $attendance)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    $validated = $request->validate([
        'employee_id' => 'required|exists:employees,id',
        'date' => 'required|date|before_or_equal:today',
        'status' => 'in:present,absent,late,early_leave,leave,sick_leave,on_mission,unpaid_leave',
        'check_in' => [
            'nullable',
            function ($attribute, $value, $fail) use ($request) {
                $blank = fn ($time) => $time === null || $time === '';
                if ($request->status === 'present' && $blank($value) && $blank($request->check_out)) {
                    $fail('أدخل وقت الحضور أو وقت الانصراف.');
                }
                if (in_array($request->status, ['late', 'early_leave'], true) && $blank($value)) {
                    $fail('حقل وقت الحضور مطلوب.');
                }
            },
        ],
        'check_out' => [
            'nullable',
            function ($attribute, $value, $fail) use ($request) {
                $blank = fn ($time) => $time === null || $time === '';
                if ($request->status === 'early_leave' && $blank($value)) {
                    $fail('حقل وقت الانصراف مطلوب.');
                }
            },
        ],
        'notes' => 'nullable|string',
    ]);

    $blankTime = fn ($time) => $time === null || $time === '';
    $editStatus = $validated['status'] ?? null;
    $editCheckIn = $validated['check_in'] ?? null;
    $editCheckOut = $validated['check_out'] ?? null;
    if ($editStatus === 'present' && $blankTime($editCheckIn) && $blankTime($editCheckOut)) {
        return back()->with('error', 'أدخل وقت الحضور أو وقت الانصراف.')->withInput();
    }
    if (in_array($editStatus, ['late', 'early_leave'], true) && $blankTime($editCheckIn)) {
        return back()->with('error', 'وقت الحضور مطلوب.')->withInput();
    }
    if ($editStatus === 'early_leave' && $blankTime($editCheckOut)) {
        return back()->with('error', 'وقت الانصراف مطلوب.')->withInput();
    }

    $employee = Employee::with('shift')
        ->whereIn('project_id', $projectIds)
        ->findOrFail($validated['employee_id']);

    // ✅ التحقق من أن الموظف VIP أو مستثنى
    $exemptTypes = ['vip', 'excluded'];
    $isExempt = in_array($employee->employee_type, $exemptTypes);
    
// ✅ إذا كان الموظف مستثنى، نسمح له بتغيير الحالة إلى present, on_mission, أو absent
//if ($isExempt && !in_array($validated['status'], ['present', 'on_mission', 'absent'])) {
//    return back()->with('error', 'لا يمكن تغيير حالة الموظف المستثنى (VIP أو Excluded) إلى ' . $validated['status']);
//}

    // التحقق من وجود سجل حضور آخر في نفس التاريخ
    $exists = Attendance::where('employee_id', $validated['employee_id'])
        ->whereDate('date', $validated['date'])
        ->where('id', '!=', $attendance->id)
        ->whereHas('employee', function ($query) use ($projectIds) {
            $query->whereIn('project_id', $projectIds);
        })
        ->exists();

    if ($exists) {
        return redirect()->back()
            ->withErrors(['error' => 'لا يمكن تعديل السجل إلى هذا التاريخ لأنه يحتوي على سجل حضور آخر'])
            ->withInput();
    }

    // التحقق من وجود طلب أجازة مُعتمد
    $hasLeave = LeaveRequest::where('employee_id', $validated['employee_id'])
        ->where('start_date', '<=', $validated['date'])
        ->where('end_date', '>=', $validated['date'])
        ->where('status', 'approved')
        ->exists();

    if ($hasLeave) {
        return redirect()->back()
            ->withErrors(['error' => 'لا يمكن تعديل سجل الحضور إلى هذا التاريخ لأن الموظف في أجازة مُعتمدة'])
            ->withInput();
    }

    // التحقق من أن تاريخ الحضور ليس قبل تاريخ التعيين
    $attendanceDate = Carbon::parse($validated['date']);
    $hireDate = Carbon::parse($employee->hire_date);

    if ($attendanceDate->lt($hireDate)) {
        return back()->with('error', 'لا يمكن تسجيل انصراف لهذا الموظف في هذا التاريخ لأنه قبل تاريخ تعيينه (تاريخ التعيين: ' . $employee->hire_date . ')');
    }
    
    $shiftForThisDay = $this->getShiftForDate($employee, $attendanceDate);

    if (!$shiftForThisDay) {
        return back()->with('error', 'لم يتم تعيين شيفت لهذا الموظف');
    }

    if ($validated['status'] === 'absent') {
        $validated['check_in'] = null;
        $validated['check_out'] = null;
    } else {
        $validated['check_in'] = ($validated['check_in'] ?? '') !== '' ? $validated['check_in'] : null;
        $validated['check_out'] = ($validated['check_out'] ?? '') !== '' ? $validated['check_out'] : null;
    }

    // ✅✅✅ حساب المقاييس مع مراعاة حالة الاستثناء
    if ($isExempt) {
        // للموظفين المستثنيين: نحتفظ بالحالة التي أدخلها المستخدم ولكن نلغي كل المقاييس
        $metrics = [
            'status' => $validated['status'], // نحتفظ بالحالة التي اختارها المستخدم
            'late_minutes' => 0,
            'absence_minutes' => 0,
            'overtime_minutes' => 0,
        ];
    } elseif (in_array($validated['status'], ['absent', 'leave', 'sick_leave', 'unpaid_leave'])) {
        $metrics = [
            'status' => $validated['status'],
            'late_minutes' => 0,
            'absence_minutes' => 0,
            'overtime_minutes' => 0,
        ];
    } elseif ($validated['status'] === 'on_mission') {
        $metrics = [
            'status' => 'on_mission',
            'late_minutes' => 0,
            'absence_minutes' => 0,
            'overtime_minutes' => 0,
        ];
    } else {
        $metrics = $this->calculateAttendanceMetrics(
            $validated['check_in'],
            $validated['check_out'],
            $shiftForThisDay->start_time,
            $shiftForThisDay->end_time,
            $attendanceDate
        );
    }

    // بناء البيانات للتحديث
    $data = [
        'employee_id' => $validated['employee_id'],
        'date' => $validated['date'],
        'check_in' => $validated['check_in'],
        'check_out' => $validated['check_out'],
        'status' => $metrics['status'],
        'late_minutes' => $metrics['late_minutes'],
        'absence_minutes' => $metrics['absence_minutes'],
        'overtime_minutes' => $metrics['overtime_minutes'],
        'notes' => $validated['notes'],
    ];

    $attendance->update($data);

    // ✅ حذف الجزاءات والمكافآت القديمة
    EmployeePenalty::where('attendance_id', $attendance->id)->delete();
    // EmployeeBonus::where('attendance_id', $attendance->id)->delete();

    // ✅ تطبيق الجزاءات والمكافآت الجديدة (ستتخطى الـ VIP تلقائياً)
    $this->applyBonusesAndPenalties(
        $attendance,
        $employee,
        $shiftForThisDay,
        Carbon::parse($validated['date'])
    );
    
    // ✅ إعادة تطبيق الجزاءات التراكمية للشهر (ستتخطى الـ VIP تلقائياً)
    $monthYear = Carbon::parse($validated['date'])->format('Y-m');
    $this->reapplyCumulativePenalties($validated['employee_id'], $monthYear);

    return redirect()->route('attendances.index')->with('success', 'تم تعديل سجل الحضور بنجاح');
}


    /**
     * حذف سجل حضور
     */
    public function destroy(Attendance $attendance)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        // التحقق من أن سجل الحضور ينتمي إلى موظف مرتبط بمشروع المستخدم
        $isValid = Attendance::where('id', $attendance->id)
            ->whereHas('employee', function ($query) use ($projectIds) {
                $query->whereIn('project_id', $projectIds);
            })
            ->exists();

        if (!$isValid) {
            return redirect()->route('attendances.index')->with('error', 'لا يمكن حذف سجل الحضور هذا لأنه غير مرتبط بمشروعك');
        }

        $attendance->delete();
        return redirect()->route('attendances.index')->with('success', 'تم حذف سجل الحضور بنجاح');
    }

/**
 * حساب مقاييس الحضور (التأخير، الغياب، العمل الإضافي)
 */
public function calculateAttendanceMetrics($checkIn, $checkOut, $shiftStart, $shiftEnd, $date = null, $status = null)
{
    $metrics = [
        'status' => 'present',
        'late_minutes' => 0,
        'absence_minutes' => 0,
        'overtime_minutes' => 0,
    ];

    // ✅ إذا كانت الحالة "مهمة بالخارج"، ارجع فوراً
    if ($status === 'on_mission') {
        $metrics['status'] = 'on_mission';
        return $metrics;
    }


    try {
        // تنظيف الأوقات لفورمات HH:MM
        $shiftStart = substr($shiftStart, 0, 5);
        $shiftEnd = $shiftEnd ? substr($shiftEnd, 0, 5) : null;

        // تحويل الأوقات باستخدام Carbon
        $shiftStartTime = Carbon::createFromFormat('H:i', $shiftStart);
        $shiftEndTime = $shiftEnd ? Carbon::createFromFormat('H:i', $shiftEnd) : null;

        // التحقق مما إذا كان اليوم أجازة
        $date = $date ?? Carbon::today();
        $isHoliday = $this->isHoliday($date);

        // التعامل مع الشيفتات الليلية
        if ($shiftEndTime && $shiftEndTime->lessThanOrEqualTo($shiftStartTime)) {
            $shiftEndTime->addDay();
        }

        // حالة عدم وجود تسجيل حضور
        if (!$checkIn) {
            if ($checkOut && $shiftEndTime) {
                $checkOut = substr($checkOut, 0, 5);
                $checkOutTime = Carbon::createFromFormat('H:i', $checkOut);

                // التعامل مع الشيفتات الليلية
                if ($shiftStartTime && $checkOutTime->lessThanOrEqualTo($shiftStartTime)) {
                    $checkOutTime->addDay();
                }

                // إذا كان وقت الانصراف قريبًا من نهاية الوردية أو بعدها (ضمن 30 دقيقة)
                if ($checkOutTime->diffInMinutes($shiftEndTime, true) <= 30 || $checkOutTime->greaterThanOrEqualTo($shiftEndTime)) {
                    $metrics['status'] = 'present';
                    $metrics['absence_minutes'] = 0;
                    // حساب العمل الإضافي إذا كان الانصراف بعد نهاية الوردية
                    if ($checkOutTime->greaterThan($shiftEndTime)) {
                        $overtimeMinutes = $checkOutTime->diffInMinutes($shiftEndTime, true);
                        if ($overtimeMinutes >= 50) {
                            $metrics['overtime_minutes'] = ceil(($overtimeMinutes - 49) / 60) * 60; // تقريب للساعة
                        }
                    }
                } else {
    // ← التعديل الأساسي: منطق الانصراف المبكر العادل مع التقريب التجاري
    $absenceMinutes = $shiftEndTime->diffInMinutes($checkOutTime, true);

    // عتبة التسامح: 15 دقائق
    if ($absenceMinutes <= 15) {
        $metrics['absence_minutes'] = 0;
        $metrics['status'] = 'present';
    } elseif ($absenceMinutes <= 30) {
        $metrics['absence_minutes'] = 30;
        $metrics['status'] = 'early_leave';
    } else {
        // ← التعديل الجديد: التقريب التجاري
        $fullHours = floor($absenceMinutes / 60);      // الساعات الكاملة
        $remainingMinutes = $absenceMinutes % 60;      // الدقائق المتبقية
        
        if ($remainingMinutes >= 30) {
            $metrics['absence_minutes'] = ($fullHours + 1) * 60;  // ساعة إضافية
        } else {
            $metrics['absence_minutes'] = $fullHours * 60;        // تجاهل الدقائق
        }
        $metrics['status'] = 'early_leave';
    }
}
            } else {
                $metrics['status'] = 'absent';
            }
            return $metrics;
        }

        // تنظيف وقت الحضور
        $checkIn = substr($checkIn, 0, 5);
        $checkInTime = Carbon::createFromFormat('H:i', $checkIn);

        // حساب دقائق التأخير
        $lateThreshold = Penalty::whereIn('rule_type', ['single_late', 'cumulative_late'])
            ->min('late_threshold') ?? 5;
        if ($checkInTime->greaterThan($shiftStartTime)) {
            $metrics['late_minutes'] = $checkInTime->diffInMinutes($shiftStartTime, true);
            if ($metrics['late_minutes'] >= $lateThreshold) {
                $metrics['status'] = 'late';
            }
        }

        // حساب دقائق الغياب والعمل الإضافي
        if ($checkOut && $shiftEndTime) {
            $checkOut = substr($checkOut, 0, 5);
            $checkOutTime = Carbon::createFromFormat('H:i', $checkOut);

            // التعامل مع الشيفتات الليلية أو الحالات عبر الأيام
            if ($checkOutTime->lessThanOrEqualTo($checkInTime)) {
                $checkOutTime->addDay();
            }

            if ($isHoliday) {
                // في أيام الأجازة، احسب ساعات العمل كعمل إضافي
                $workedMinutes = $checkInTime->diffInMinutes($checkOutTime, true);
                if ($workedMinutes > 0) {
                    $metrics['overtime_minutes'] = ceil($workedMinutes / 60) * 60; // تقريب للساعة
                }
                $metrics['late_minutes'] = 0; // لا تأخير في أيام الإجازات
                $metrics['absence_minutes'] = 0; // لا غياب في أيام الإجازات
                $metrics['status'] = 'present';
            } else {
                // في الأيام العادية، احسب الغياب أو العمل الإضافي

                if ($checkOutTime->lessThan($shiftEndTime)) {
    $absenceMinutes = $shiftEndTime->diffInMinutes($checkOutTime, true);

    // عتبة التسامح: 15 دقائق
    if ($absenceMinutes <= 15) {
        $metrics['absence_minutes'] = 0;
        // الحفاظ على حالة "late" إذا كان متأخراً
        if ($metrics['status'] !== 'late') {
            $metrics['status'] = 'present';
        }
    } elseif ($absenceMinutes <= 30) {
        $metrics['absence_minutes'] = 30;
        // إذا كان متأخراً وانصرف مبكراً، نبقى على حالة "late"
        if ($metrics['status'] !== 'late') {
            $metrics['status'] = 'early_leave';
        }
    } else {
        // ← التعديل الجديد: التقريب التجاري
        $fullHours = floor($absenceMinutes / 60);      // الساعات الكاملة
        $remainingMinutes = $absenceMinutes % 60;      // الدقائق المتبقية
        
        if ($remainingMinutes >= 30) {
            $metrics['absence_minutes'] = ($fullHours + 1) * 60;  // ساعة إضافية
        } else {
            $metrics['absence_minutes'] = $fullHours * 60;        // تجاهل الدقائق
        }
        // إذا كان متأخراً وانصرف مبكراً، نبقى على حالة "late"
        if ($metrics['status'] !== 'late') {
            $metrics['status'] = 'early_leave';
        }
    }
} elseif ($checkOutTime->greaterThanOrEqualTo($shiftEndTime)) {
                    $overtimeMinutes = $checkOutTime->diffInMinutes($shiftEndTime, true);
                    if ($overtimeMinutes >= 50) {
                        $metrics['overtime_minutes'] = ceil(($overtimeMinutes - 49) / 60) * 60; // تقريب للساعة
                    }
                    if ($metrics['status'] !== 'late') { // التحقق من الحالة
                            $metrics['status'] = 'present';
                        }
                            }
                }
        }

        return $metrics;
    } catch (\Exception $e) {
        
        throw new \Exception('خطأ في حساب مقاييس الحضور: ' . $e->getMessage());
    }
}
    /**
     * تطبيق المكافآت والجزاءات على سجل الحضور
     */
/**
 * تطبيق المكافآت والجزاءات على سجل الحضور
 */
public function applyBonusesAndPenalties(Attendance $attendance, Employee $employee, Shift $shiftForThisDay, Carbon $date)
{
    // ✅ إذا كانت الحالة "مهمة بالخارج"، لا نطبق أي جزاءات أو مكافآت
    if ($attendance->status === 'on_mission') {
        return;
    }

    // ✅ التحقق من نوع الموظف
    $isVip = $employee->employee_type === 'vip';
    $isExcluded = $employee->employee_type === 'excluded';
    $isExempt = $isVip || $isExcluded;

    // جلب الإعدادات
    $enablePenalties = Setting::isPenaltiesEnabled();
    $enableLatePenalties = Setting::isLatePenaltiesEnabled();
    $enableOvertimeBonus = Setting::isOvertimeBonusEnabled();
    $enableHolidayBonus = Setting::isHolidayBonusEnabled();

    // استرجاع penalty_multiplier مع التحقق
    $penaltyMultiplierRaw = Setting::getPenaltyMultiplier();
    $validMultipliers = [0.5, 1, 1.5, 2];
    $penaltyMultiplier = in_array($penaltyMultiplierRaw, $validMultipliers) ? (float)$penaltyMultiplierRaw : 1;

    $overtimeMultiplier = Setting::getOvertimeMultiplier();
    $holidayMultiplier = Setting::getHolidayMultiplier();
    $penaltyPolicy = Setting::getPenaltyPolicy();
    $cumulativePenaltyPeriod = Setting::getCumulativePenaltyPeriod();
    if (!in_array($cumulativePenaltyPeriod, ['weekly', 'monthly', 'yearly'])) {
        $cumulativePenaltyPeriod = 'monthly';
    }
    $absenceDeduction = Setting::getAbsenceDeduction();
    $minHolidayHours = (float) (Setting::where('key', 'min_holiday_hours')->first()->value ?? 1.0);

    // حساب معدل الراتب
    $defaultSalary = 3000;
    $salary = $employee->base_salary > 0 ? $employee->base_salary : $defaultSalary;
    $dailyRate = $salary / 30;
    $hourlyRate = $dailyRate / $shiftForThisDay->hours;

    // استرجاع أقل عتبة تأخير
    $lateThreshold = Penalty::whereIn('rule_type', ['single_late', 'cumulative_late'])
        ->min('late_threshold') ?? 5;

    // التحقق من الإجازات
    $isHoliday = $this->isHoliday($date);

    // حذف الجزاءات/المكافآت السابقة لتجنب التكرار
    EmployeePenalty::where('attendance_id', $attendance->id)->delete();
    // EmployeeBonus::where('attendance_id', $attendance->id)->delete();

    // ============================================================
    // ✅✅✅ التعديل الأساسي: جزاء الغياب يطبق على الجميع (VIP + Excluded + Normal)
    // ============================================================
    
    // جزاء الغياب - يطبق على الجميع بما فيهم VIP و Excluded
    if ($attendance->status === 'absent') {
        $penaltyAmount = round($dailyRate * $absenceDeduction * $penaltyMultiplier, 2);
        if ($penaltyAmount > 0) {
            EmployeePenalty::create([
                'employee_id' => $employee->id,
                'penalty_id' => null,
                'attendance_id' => $attendance->id,
                'amount' => $penaltyAmount,
                'applied_date' => $date,
                'notes' => "غياب بخصم: {$absenceDeduction} يوم",
            ]);
        }
    }

    // خصم الإجازة بدون مرتب — يطبق على الجميع (VIP + Excluded + Normal)
    if ($attendance->status === 'unpaid_leave') {
        $unpaidLeaveDeduction = Setting::getUnpaidLeaveDeduction() / 100;
        $penaltyAmount = round($dailyRate * $unpaidLeaveDeduction * $penaltyMultiplier, 2);
        if ($penaltyAmount > 0) {
            EmployeePenalty::create([
                'employee_id' => $employee->id,
                'penalty_id' => null,
                'attendance_id' => $attendance->id,
                'amount' => $penaltyAmount,
                'applied_date' => $date,
                'notes' => "أجازة بدون مرتب - خصم 100% من اليوم",
            ]);
        }
        return;
    }

    // ============================================================
    // ✅✅✅ باقي الجزاءات تطبق فقط على الموظفين العاديين (normal)
    // ============================================================
    
    // إذا كان الموظف VIP أو Excluded، نخرج بعد الغياب والإجازة بدون مرتب
    if ($isExempt) {
        // ✅ نطبق فقط مكافآت العمل الإضافي للـ VIP (إذا أردت)
        if ($enableOvertimeBonus && $attendance->overtime_minutes > 0) {
            $overtimeHours = $attendance->overtime_minutes / 60;
            $roundedOvertimeHours = round($overtimeHours, 2);
            $bonusAmount = round($hourlyRate * $overtimeMultiplier * $overtimeHours, 2);
            if ($bonusAmount > 0) {
                EmployeeBonus::create([
                    'employee_id' => $employee->id,
                    'bonus_type' => 'overtime',
                    'attendance_id' => $attendance->id,
                    'amount' => $bonusAmount,
                    'applied_date' => $date,
                    'notes' => "عمل إضافي: {$roundedOvertimeHours} ساعة",
                ]);
            }
        }
        return; // ❌ نخرج هنا ولا نطبق باقي الجزاءات (تأخير، انصراف مبكر، تراكمي)
    }

    // ============================================================
    // ✅✅✅ هنا الكود الخاص بالموظفين العاديين فقط (normal)
    // ============================================================

    // إذا كان اليوم أجازة، طبق مكافأة العمل الإضافي
    if ($isHoliday && $attendance->check_in && $attendance->check_out && $enableHolidayBonus) {
        try {
            $workedHours = $attendance->overtime_minutes / 60;
           
            if ($workedHours >= $minHolidayHours) {
                $bonusAmount = round($hourlyRate * $holidayMultiplier * $workedHours, 2);
                if ($bonusAmount > 0) {
                    EmployeeBonus::create([
                        'employee_id' => $employee->id,
                        'bonus_type' => 'holiday',
                        'attendance_id' => $attendance->id,
                        'amount' => $bonusAmount,
                        'applied_date' => $date,
                        'notes' => "عمل في أجازة: {$workedHours} ساعة",
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error('Error applying holiday bonus', ['error' => $e->getMessage()]);
        }
    } elseif (!$isHoliday && $enablePenalties) {
        // جزاءات التأخير الفردي (للموظفين العاديين فقط)
        if ($enableLatePenalties && $attendance->late_minutes >= $lateThreshold) {
            $singlePenalties = Penalty::where('rule_type', 'single_late')->get();
            foreach ($singlePenalties as $penalty) {
                if ($attendance->late_minutes >= $penalty->late_threshold) {
                    $amount = $this->calculatePenaltyAmount($penalty, $employee, $penaltyMultiplier);
                    EmployeePenalty::create([
                        'employee_id' => $employee->id,
                        'penalty_id' => $penalty->id,
                        'attendance_id' => $attendance->id,
                        'amount' => $amount,
                        'applied_date' => $date,
                        'notes' => "تأخير: {$attendance->late_minutes} دقيقة",
                    ]);
                }
            }
        }

        // جزاءات المغادرة المبكرة (للموظفين العاديين فقط)
        if ($attendance->absence_minutes > 0) {
            $absenceHours = $attendance->absence_minutes / 60;
            $roundedAbsenceHours = round($absenceHours, 2);
            $penaltyAmount = round($hourlyRate * $absenceHours * $penaltyMultiplier, 2);
            if ($penaltyAmount > 0) {
                EmployeePenalty::create([
                    'employee_id' => $employee->id,
                    'penalty_id' => null,
                    'attendance_id' => $attendance->id,
                    'amount' => $penaltyAmount,
                    'applied_date' => $date,
                    'notes' => "انصراف مبكر: {$roundedAbsenceHours} ساعة",
                ]);
            }
        }

        // جزاءات التأخير التراكمي (للموظفين العاديين فقط)
        if ($enableLatePenalties && $attendance->late_minutes >= $lateThreshold) {
            $cumulativePenalties = Penalty::where('rule_type', 'cumulative_late')->get();
            foreach ($cumulativePenalties as $penalty) {
                $lateQuery = Attendance::where('employee_id', $employee->id)
                    ->where('late_minutes', '>=', $lateThreshold);
                if ($cumulativePenaltyPeriod === 'weekly') {
                    $lateQuery->whereBetween('date', [
                        $date->copy()->startOfWeek(),
                        $date->copy()->endOfWeek()
                    ]);
                } elseif ($cumulativePenaltyPeriod === 'monthly') {
                    $lateQuery->whereMonth('date', $date->month)
                        ->whereYear('date', $date->year);
                } elseif ($cumulativePenaltyPeriod === 'yearly') {
                    $lateQuery->whereYear('date', $date->year);
                }
                $latestCumulativePenalty = EmployeePenalty::where('employee_id', $employee->id)
                    ->where('penalty_id', $penalty->id)
                    ->whereMonth('applied_date', $date->month)
                    ->whereYear('applied_date', $date->year)
                    ->latest('applied_date')
                    ->first();
                if ($latestCumulativePenalty) {
                    $lateQuery->where('date', '>', $latestCumulativePenalty->applied_date);
                }
                $lateCount = $lateQuery->count();
                if ($lateCount >= $penalty->late_count) {
                    $amount = $this->calculatePenaltyAmount($penalty, $employee, $penaltyMultiplier);
                    EmployeePenalty::create([
                        'employee_id' => $employee->id,
                        'penalty_id' => $penalty->id,
                        'attendance_id' => $attendance->id,
                        'amount' => $amount,
                        'applied_date' => $date,
                        'notes' => "تأخيرات تراكمية: {$lateCount} مرات",
                    ]);
                    if ($penaltyPolicy === 'delete') {
                        EmployeePenalty::where('employee_id', $employee->id)
                            ->whereMonth('applied_date', $date->month)
                            ->whereYear('applied_date', $date->year)
                            ->whereHas('penalty', function ($query) {
                                $query->where('rule_type', 'single_late');
                            })
                            ->delete();
                    }
                }
            }
        }

        // خصم الأجازة المرضية (للموظفين العاديين فقط)
        if ($attendance->status === 'sick_leave') {
            $sickLeaveDeduction = Setting::getSickLeaveDeduction() / 100;
            $penaltyAmount = round($dailyRate * $sickLeaveDeduction * $penaltyMultiplier, 2);
            if ($penaltyAmount > 0) {
                EmployeePenalty::create([
                    'employee_id' => $employee->id,
                    'penalty_id' => null,
                    'attendance_id' => $attendance->id,
                    'amount' => $penaltyAmount,
                    'applied_date' => $date,
                    'notes' => "أجازة مرضية - خصم " . Setting::getSickLeaveDeduction() . "% من اليوم",
                ]);
            }
        }

        // تطبيق مكافآت العمل الإضافي في الأيام العادية (للموظفين العاديين فقط)
        if ($enableOvertimeBonus && $attendance->overtime_minutes > 0) {
            $overtimeHours = $attendance->overtime_minutes / 60;
            $roundedOvertimeHours = round($overtimeHours, 2);
            $bonusAmount = round($hourlyRate * $overtimeMultiplier * $overtimeHours, 2);
            if ($bonusAmount > 0) {
                EmployeeBonus::create([
                    'employee_id' => $employee->id,
                    'bonus_type' => 'overtime',
                    'attendance_id' => $attendance->id,
                    'amount' => $bonusAmount,
                    'applied_date' => $date,
                    'notes' => "عمل إضافي: {$roundedOvertimeHours} ساعة",
                ]);
            }
        }
    }
}

    /**
     * حساب قيمة الجزاء بناءً على نوع القاعدة وبيانات الموظف
     */
    public function calculatePenaltyAmount(Penalty $penalty, Employee $employee, $multiplier)
    {
        $dailyRate = $employee->base_salary / 30;
        if ($penalty->type === 'fixed') {
            return round($penalty->value * $multiplier, 2);
        } elseif ($penalty->type === 'percentage') {
            $percentage = min($penalty->value, 100);
            return round(($dailyRate * ($percentage / 100)) * $multiplier, 2);
        } elseif ($penalty->type === 'day_deduction') {
            return round($dailyRate * $penalty->value * $multiplier, 2);
        }
        return 0;
    }

    /**
     * التحقق مما إذا كان التاريخ أجازة أسبوعية أو رسمية
     */
    public function isHoliday(Carbon $date)
    {
        $weeklyHoliday = Setting::where('key', 'weekly_holiday')->first()->value ?? 'Friday';
        $isWeeklyHoliday = $date->isDayOfWeek(strtolower($weeklyHoliday));
        $isOfficialHoliday = Holiday::where('date', $date->toDateString())->exists();
        return $isWeeklyHoliday || $isOfficialHoliday;
    }

    /**
     * التحقق مما إذا كان هناك سجل حضور لموظف في تاريخ معين
     */
    public function checkAttendanceExists(Request $request)
    {
        $employeeId = $request->query('employee_id');
        $date = $request->query('date');
        $attendanceId = $request->query('attendance_id');
        $actionType = $request->query('action_type');

        // التحقق من وجود أجازة معتمدة (بدون التحقق من المشروع)
        $hasLeave = LeaveRequest::where('employee_id', $employeeId)
            ->where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->where('status', 'approved')
            ->exists();

        if ($hasLeave) {
            return response()->json([
                'exists' => true,
                'can_check_out' => false,
                'message' => 'هذا الموظف لديه أجازة معتمدة في التاريخ المحدد.'
            ]);
        }

        // التحقق من صحة التاريخ والموظف
        if (!$employeeId || !$date || !Carbon::hasFormat($date, 'Y-m-d')) {
            return response()->json([
                'exists' => false,
                'can_check_out' => false,
                'message' => 'بيانات الموظف أو التاريخ غير صالحة.'
            ]);
        }

        $query = Attendance::where('employee_id', $employeeId)
            ->whereDate('date', $date);

        if ($attendanceId) {
            $query->where('id', '!=', $attendanceId);
        }

        $attendance = $query->first();
            
            // ✅ إذا كان السجل السابق "مهمة بالخارج"، نسمح بإضافة سجل جديد
if ($attendance && $attendance->status === 'on_mission') {
    return response()->json([
        'exists' => false,
        'can_check_out' => true,
        'message' => 'يمكن إضافة سجل جديد لأن اليوم كان مهمة بالخارج'
    ]);
}
        if (!$attendance) {
            return response()->json([
                'exists' => false,
                'can_check_out' => false,
                'message' => $actionType === 'check_out_only' ? 'لا يوجد سجل حضور لهذا الموظف في هذا التاريخ.' : ''
            ]);
        }

        if ($actionType === 'check_out_only') {
            if ($attendance->check_in && !$attendance->check_out) {
                return response()->json([
                    'exists' => true,
                    'can_check_out' => true,
                    'message' => ''
                ]);
            } else {
                return response()->json([
                    'exists' => true,
                    'can_check_out' => false,
                    'message' => $attendance->check_out
                        ? 'هذا الموظف لديه سجل انصراف مسجل بالفعل في هذا التاريخ.'
                        : 'سجل الحضور غير صالح لتسجيل الانصراف.'
                ]);
            }
        }

        return response()->json([
            'exists' => true,
            'can_check_out' => false,
            'message' => 'يوجد سجل حضور لهذا الموظف في هذا التاريخ.'
        ]);
    }
    /**
     * جلب عدد التأخيرات لموظف في شهر معين
     */
    public function getLateCount(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        $employeeId = $request->input('employee_id');
        $month = $request->input('month'); // تنسيق: YYYY-MM
        $date = Carbon::createFromFormat('Y-m', $month);

        $lateCount = Attendance::where('employee_id', $employeeId)
            ->where('status', 'late')
            ->whereMonth('date', $date->month)
            ->whereYear('date', $date->year)
            ->whereHas('employee', function ($query) use ($projectIds) {
                $query->whereIn('project_id', $projectIds);
            })
            ->count();

        return response()->json(['late_count' => $lateCount]);
    }

    /**
     * التحقق من الإجازات الرسمية
     */
    public function checkOfficialHoliday(Request $request)
    {
        $date = $request->query('date');
        if (!$date) {
            return response()->json([
                'isHoliday' => false,
                'message' => 'التاريخ مطلوب'
            ], 400);
        }

        $holiday = Holiday::where('date', Carbon::parse($date)->format('Y-m-d'))->first();

        if ($holiday) {
            return response()->json([
                'isHoliday' => true,
                'holidayName' => $holiday->name ?? 'أجازة رسمية'
            ]);
        }

        return response()->json([
            'isHoliday' => false
        ]);
    }
    /**
     * استقبال بيانات البصمة من جهاز البصمة ومعالجتها فورًا في Attendance
     */
    public function receiveFingerprintData(Request $request)
    {

        try {
            // التحويل والتحقق من البيانات
            $transformedData = $this->transformAndValidateData($request);

            // معالجة البيانات المحولة
            $responses = $this->processFingerprintEntries($transformedData);

            return response()->json($responses);
        } catch (\Exception $e) {
            Log::error('Error in receiveFingerprintData', ['error' => $e->getMessage()]);
            return response()->json([
                'error' => 'Internal server error',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * تحويل البيانات الخام والتحقق من صحتها
     */
    protected function transformAndValidateData(Request $request)
    {
        $rawData = $request->input('attendances', []);
        $transformedData = [];

        foreach ($rawData as $entry) {
            try {
                $transformedData[] = [
                    'UserID' => $entry['zk_user_id'],
                    'Timestamp' => Carbon::parse($entry['timestamp'])->setTimezone('+02:00')->format('Y-m-d H:i:s'),
                    'State' => $entry['status'] === 'check_in' ? 1 : 0,
                    'Type' => $entry['status'] === 'check_in' ? 0 : 1,
                    'DeviceIP' => null,
                ];
            } catch (\Exception $e) {
                Log::error('Error transforming data for entry', [
                    'entry' => $entry,
                    'error' => $e->getMessage()
                ]);
                continue;
            }
        }


        $validator = Validator::make($transformedData, [
            '*.UserID' => 'required|exists:employees,id',
            '*.Timestamp' => 'required|date_format:Y-m-d H:i:s',
            '*.State' => 'required|integer',
            '*.Type' => 'required|integer',
            '*.DeviceIP' => 'nullable|ip',
        ]);

        if ($validator->fails()) {
            Log::error('Validation failed for transformed data', [
                'errors' => $validator->errors()->all()
            ]);
            throw new \Exception('Validation failed: ' . implode(', ', $validator->errors()->all()));
        }

        return $transformedData;
    }

    /**
     * معالجة مدخلات البصمة وإنشاء سجلات الحضور
     */
    protected function processFingerprintEntries(array $entries)
    {
        $responses = [];
        
        


        foreach ($entries as $entry) {
            try {
                // تنظيف ومعالجة الطابع الزمني
                $rawTimestamp = trim($entry['Timestamp']);
                $timestamp = $this->parseTimestamp($rawTimestamp);
                $date = $timestamp->toDateString();
                $time = $timestamp->format('H:i');

                // التحقق من الموظف وتاريخ التعيين
                $employee = $this->validateEmployee($entry['UserID'], $timestamp);

                // التحقق من وجود شيفت للموظف
                $shiftForThisDay = $this->validateEmployeeShift($employee, $date);
                // تحديد نوع الإجراء (دخول/خروج)
                $action = $entry['State'] === 1 ? 'check_in' : 'check_out';

                // التحقق من عدم وجود تكرار للتسجيلات
                if ($action === 'check_in') {
                    $this->checkForDuplicateCheckIn($entry['UserID'], $timestamp, $date);
                }

                // تسجيل البيانات في FingerprintLog
                $fingerprintLog = FingerprintLog::create([
                    'employee_id' => $entry['UserID'],
                    'timestamp' => $rawTimestamp,
                    'action' => $action,
                    'device_ip' => $entry['DeviceIP'],
                    'processed' => true,
                ]);

                // معالجة الحضور بناءً على نوع الإجراء
                if ($action === 'check_in') {
                    $this->processCheckIn($employee, $shiftForThisDay, $date, $time);
                } else {
                    $this->processCheckOut($employee, $shiftForThisDay, $date, $time);
                }

                $responses[] = [
                    'employee_id' => $entry['UserID'],
                    'timestamp' => $rawTimestamp,
                    'action' => $action,
                    'message' => 'تم استقبال ومعالجة سجل البصمة بنجاح'
                ];
            } catch (\Exception $e) {
                Log::error('Error processing entry', [
                    'entry' => $entry,
                    'error' => $e->getMessage()
                ]);
                $responses[] = [
                    'employee_id' => $entry['UserID'],
                    'timestamp' => $rawTimestamp,
                    'error' => 'خطأ أثناء معالجة السجل: ' . $e->getMessage()
                ];
            }
        }

        return $responses;
    }

    /**
     * دالة مساعدة لتحليل الطابع الزمني
     */
    protected function parseTimestamp($rawTimestamp)
    {
        try {
            $timestamp = Carbon::createFromFormat('Y-m-d H:i:s', $rawTimestamp);
            if (!$timestamp) {
                throw new \Exception('Invalid timestamp format');
            }
            return $timestamp;
        } catch (\Exception $e) {
            return Carbon::parse($rawTimestamp);
        }
    }

    /**
     * دالة مساعدة للتحقق من الموظف وتاريخ التعيين
     */
    protected function validateEmployee($employeeId, $timestamp)
    {
        $employee = Employee::with('shift')->findOrFail($employeeId);
        $hireDate = Carbon::parse($employee->hire_date);


            // ✅✅✅ إضافة شرط التحقق من النشاط
    if (!$employee->is_active) {
        Log::warning('محاولة تسجيل حضور لموظف غير نشط', [
            'employee_id' => $employeeId,
            'employee_name' => $employee->name,
            'timestamp' => $timestamp
        ]);
        throw new \Exception('لا يمكن تسجيل حضور للموظف غير النشط: ' . $employee->name);
    }
    
    
        if ($timestamp->lt($hireDate)) {
            Log::error('Attempt to register attendance before hire date', [
                'employee_id' => $employeeId,
                'hire_date' => $employee->hire_date,
                'attendance_date' => $timestamp->toDateString()
            ]);
            throw new \Exception('لا يمكن تسجيل حضور لهذا الموظف في هذا التاريخ لأنه قبل تاريخ تعيينه');
        }

        return $employee;
    }

    /**
     * دالة مساعدة للتحقق من وجود شيفت للموظف
     */
   protected function validateEmployeeShift($employee, $date)
{
    $shiftForThisDay = $this->getShiftForDate($employee, $date);
    
    if (!$shiftForThisDay) {
        throw new \Exception('لم يتم تعيين شيفت لهذا الموظف');
    }
    
    return $shiftForThisDay;
}

    /**
     * دالة مساعدة للتحقق من تكرار تسجيلات الدخول
     */
    protected function checkForDuplicateCheckIn($employeeId, $timestamp, $date)
    {
        $previousLog = FingerprintLog::where('employee_id', $employeeId)
            ->whereDate('timestamp', $date)
            ->orderBy('timestamp', 'desc')
            ->first();

        if ($previousLog) {
            $previousTimestamp = Carbon::parse($previousLog->timestamp);
            if ($timestamp->diffInHours($previousTimestamp, true) < 1) {
                
                throw new \Exception('تسجيل دخول مكرر في نفس الساعة، تم تجاهله');
            }
        }
    }

    /**
     * دالة مساعدة لمعالجة تسجيلات الدخول
     */
   protected function processCheckIn($employee, $shiftForThisDay, $date, $time)
{
    // البحث عن سجل موجود لهذا الموظف في هذا اليوم
    $existingAttendance = Attendance::where('employee_id', $employee->id)
        ->whereDate('date', $date)
        ->first();

    // حساب دقائق التأخير مبدئياً
    $checkInTime = Carbon::createFromFormat('H:i', $time);
    $shiftStartTime = Carbon::createFromFormat('H:i', substr($shiftForThisDay->start_time, 0, 5));
    $lateThreshold = Penalty::whereIn('rule_type', ['single_late', 'cumulative_late'])
        ->min('late_threshold') ?? 5;

    $status = 'present';
    $lateMinutes = 0;

    if ($checkInTime > $shiftStartTime) {
        $lateMinutes = $checkInTime->diffInMinutes($shiftStartTime, true);
        if ($lateMinutes >= $lateThreshold) {
            $status = 'late';
        }
    }

    if (!$existingAttendance) {
        // ✅ لا يوجد سجل: إنشاء سجل جديد
        Attendance::create([
            'employee_id' => $employee->id,
            'date' => $date,
            'check_in' => $time,
            'check_out' => null,
            'status' => $status,
            'late_minutes' => $lateMinutes,
            'absence_minutes' => 0,
            'overtime_minutes' => 0,
        ]);
    } else {
        // ✅ يوجد سجل: نحتاج للتحقق من حالته
        if (is_null($existingAttendance->check_in)) {
            // السجل موجود لكن به انصراف فقط (أو فارغ) → نضيف الحضور
            $existingAttendance->update([
                'check_in' => $time,
                'status' => $status,
                'late_minutes' => $lateMinutes,
            ]);

            // إعادة حساب المقاييس بعد إضافة الحضور (لأن وقت الانصراف موجود بالفعل)
            if ($existingAttendance->check_out) {
                $metrics = $this->calculateAttendanceMetrics(
                    $existingAttendance->check_in,
                    $existingAttendance->check_out,
                    substr($shiftForThisDay->start_time, 0, 5),
                    substr($shiftForThisDay->end_time, 0, 5),
                    Carbon::parse($date)
                );

                $existingAttendance->update([
                    'status' => $metrics['status'],
                    'late_minutes' => $metrics['late_minutes'],
                    'absence_minutes' => $metrics['absence_minutes'],
                    'overtime_minutes' => $metrics['overtime_minutes'],
                ]);

                // إعادة تطبيق الجزاءات والمكافآت
                $this->applyBonusesAndPenalties($existingAttendance, $employee, $shiftForThisDay, Carbon::parse($date));
            }
        } else {
            // السجل يحتوي بالفعل على check_in (سواء كان مكتملاً أو مفتوحاً)
            Log::warning('Attendance record already has check_in for this date', [
                'employee_id' => $employee->id,
                'date' => $date,
                'existing_check_in' => $existingAttendance->check_in,
                'existing_check_out' => $existingAttendance->check_out,
            ]);
        }
    }
}

    /**
     * دالة مساعدة لمعالجة تسجيلات الخروج
     */
    protected function processCheckOut($employee, $shiftForThisDay, $date, $time)
    {
        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $date)
            ->whereNotNull('check_in')
            ->whereNull('check_out')
            ->first();

        if ($attendance) {
            $attendance->check_out = $time;
            $metrics = $this->calculateAttendanceMetrics(
                $attendance->check_in,
                $attendance->check_out,
                substr($shiftForThisDay->start_time, 0, 5),  // ✅
    substr($shiftForThisDay->end_time, 0, 5), 
                Carbon::parse($date)
            );

            $attendance->status = $metrics['status'];
            $attendance->late_minutes = $metrics['late_minutes'];
            $attendance->absence_minutes = $metrics['absence_minutes'];
            $attendance->overtime_minutes = $metrics['overtime_minutes'];
            $attendance->save();

            // تطبيق المكافآت والجزاءات
            $this->applyBonusesAndPenalties(
                $attendance,
                $employee,
                $shiftForThisDay,
                Carbon::parse($date)
            );

           
        } else {
            Log::warning('No matching attendance record found for check_out', [
                'employee_id' => $employee->id,
                'date' => $date
            ]);
        }
    }
    
public function consecutiveAbsences(Request $request)
{
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    $selectedMonth = $request->query('month', now()->format('Y-m'));
    $date = Carbon::parse($selectedMonth);
    $startDate = $date->copy()->startOfMonth();
    $endDate = $date->copy()->endOfMonth();

    // جلب جميع الغيابات في الشهر المحدد
    $absences = Attendance::with('employee')
        ->whereIn('employee_id', function ($query) use ($projectIds) {
            $query->select('id')->from('employees')->whereIn('project_id', $projectIds);
        })
        ->where('status', 'absent')
        ->whereBetween('date', [$startDate, $endDate])
        ->orderBy('employee_id')
        ->orderBy('date')
        ->get();

    $absencesByEmployee = $absences->groupBy('employee_id');
    $employeesWithConsecutiveAbsences = collect();
    $employeesWithMoreThan3Absences = collect();

    foreach ($absencesByEmployee as $employeeId => $employeeAbsences) {
        $dates = $employeeAbsences->pluck('date')->map(function ($d) {
            return Carbon::parse($d)->format('Y-m-d');
        })->sort()->values();

        $totalAbsences = $dates->count();

        // ← جمع الموظفين ذوي غيابات > 3 (حتى لو متقطعة)
        if ($totalAbsences > 3) {
            $employeesWithMoreThan3Absences->push($employeeId);
        }

        // حساب أطول سلسلة غيابات متتالية
        $maxConsecutive = 0;
        $currentStreak = 1;

        for ($i = 1; $i < $dates->count(); $i++) {
            $prev = Carbon::parse($dates[$i - 1]);
            $curr = Carbon::parse($dates[$i]);

            if ($curr->eq($prev->copy()->addDay())) {
                $currentStreak++;
            } else {
                $maxConsecutive = max($maxConsecutive, $currentStreak);
                $currentStreak = 1;
            }
        }
        $maxConsecutive = max($maxConsecutive, $currentStreak);

        // فقط من لديهم 3 غيابات متتالية فأكثر
        if ($maxConsecutive >= 3) {
            $employee = $employeeAbsences->first()->employee;
            if ($employee) {
                $employee->total_absences = $totalAbsences;
                $employee->max_consecutive_absences = $maxConsecutive;
                $employeesWithConsecutiveAbsences->push($employee);
            }
        }
    }

    $countConsecutive3OrMore = $employeesWithConsecutiveAbsences->count();
    $countTotalAbsencesMoreThan3 = $employeesWithMoreThan3Absences->count();

    return view('attendance.consecutive_absences', compact(
        'employeesWithConsecutiveAbsences',
        'selectedMonth',
        'countConsecutive3OrMore',
        'countTotalAbsencesMoreThan3'
    ));
}
/**
 * عرض التقرير الشهري
 */
public function monthlyReport(Request $request)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    // جلب المشاريع المتاحة للمستخدم
    $projects = Project::whereIn('id', $projectIds)->get();

    return view('attendance.monthly_report', compact('projects'));
}



/**
 * جلب بيانات التقرير الشهري عبر AJAX
 */
public function monthlyReportData(Request $request)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    $request->validate([
        'project_id' => 'required|exists:projects,id',
        'department_id' => 'nullable|exists:departments,id',
        'month' => 'required|date_format:Y-m'
    ]);

    $projectId = $request->project_id;
    $departmentId = $request->department_id;
    $month = $request->month;

    $date = Carbon::createFromFormat('Y-m', $month);
    $startDate = $date->copy()->startOfMonth();
    $endDate = $date->copy()->endOfMonth();
    $daysInMonth = $date->daysInMonth;

    // الهدف: إظهار الموظف إذا كان:
    // 1. نشط حالياً (is_active = 1)
    // 2. أو غير نشط لكن عنده حضور في الشهر المختار
    $employees = Employee::with([
            'project',
            'department',
            'attendances' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween('date', [$startDate, $endDate]);
            }
        ])
        ->where('project_id', $projectId)
        ->whereIn('project_id', $projectIds)
        ->where(function ($query) use ($startDate, $endDate) {
            $query->where('is_active', true) // الموظفين النشطين حالياً
                  ->orWhereHas('attendances', function ($q) use ($startDate, $endDate) {
                      $q->whereBetween('date', [$startDate, $endDate]);
                  }); // أو لهم حضور في الشهر حتى لو غير نشطين
        })
        ->when($departmentId, function ($q) use ($departmentId) {
            return $q->where('department_id', $departmentId);
        })
        ->get();

    // تحضير البيانات
    $responseData = [];
    $summary = [
        'present' => 0,
        'late' => 0,
        'absent' => 0,
        'early_leave' => 0,
        'leave' => 0,
        'sick_leave' => 0,
        'on_mission' => 0,
        'unpaid_leave' => 0 
    ];

    foreach ($employees as $employee) {
        $employeeData = [
            'id' => $employee->id,
            'name' => $employee->name,
            'job_number' => $employee->job_number ?? $employee->id,
            'project_name' => $employee->project->name ?? '-',
            'department_name' => $employee->department->name ?? '-',
            'attendances' => []
        ];

        foreach ($employee->attendances as $attendance) {
            $dateKey = Carbon::parse($attendance->date)->format('Y-m-d');
            $employeeData['attendances'][$dateKey] = [
                'status' => $attendance->status,
                'check_in' => $attendance->check_in,
                'check_out' => $attendance->check_out,
                'late_minutes' => $attendance->late_minutes,
                'absence_minutes' => $attendance->absence_minutes,
                'overtime_minutes' => $attendance->overtime_minutes,
                'notes' => $attendance->notes
            ];

            if (isset($summary[$attendance->status])) {
                $summary[$attendance->status]++;
            }
        }

        $responseData[] = $employeeData;
    }

    return response()->json([
        'success' => true,
        'total_employees' => $employees->count(),
        'days_in_month' => $daysInMonth,
        'selected_month' => $date->month,
        'selected_year' => $date->year,
        'summary' => $summary,
        'employees' => $responseData
    ]);
}

/**
 * جلب تفاصيل موظف لشهر معين
 */
public function employeeMonthlyDetails($employeeId, Request $request)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();

    $request->validate([
        'month' => 'required|date_format:Y-m'
    ]);

    $month = $request->month;
    $date = Carbon::createFromFormat('Y-m', $month);
    $startDate = $date->copy()->startOfMonth();
    $endDate = $date->copy()->endOfMonth();

    // جلب بيانات الموظف
    $employee = Employee::with(['project', 'department'])
        ->where('id', $employeeId)
        ->whereIn('project_id', $projectIds)
        ->firstOrFail();

    // جلب سجلات الحضور للشهر
    $attendances = Attendance::with(['bonuses', 'penalties'])
        ->where('employee_id', $employeeId)
        ->whereBetween('date', [$startDate, $endDate])
        ->orderBy('date')
        ->get();

    // تفاصيل الأيام
    $details = [];
    $currentDate = $startDate->copy();
    $summary = [
        'present' => 0,
        'late' => 0,
        'absent' => 0,
        'early_leave' => 0,
        'leave' => 0,
        'sick_leave' => 0,
        'on_mission' => 0,
        'unpaid_leave' => 0 
    ];

    while ($currentDate->lte($endDate)) {
        $dateStr = $currentDate->format('Y-m-d');
        $attendance = $attendances->where('date', $dateStr)->first();

        $dayData = [
            'date' => $dateStr,
            'date_formatted' => $currentDate->format('d/m/Y'),
            'day_name' => $currentDate->locale('ar')->dayName,
            'status' => $attendance ? $attendance->status : null,
            'check_in' => $attendance && $attendance->check_in ? substr($attendance->check_in, 0, 5) : null,
            'check_out' => $attendance && $attendance->check_out ? substr($attendance->check_out, 0, 5) : null,
            'late_minutes' => $attendance ? $attendance->late_minutes : 0,
            'notes' => $attendance ? $attendance->notes : null
        ];

        if ($attendance && isset($summary[$attendance->status])) {
            $summary[$attendance->status]++;
        }

        $details[] = $dayData;
        $currentDate->addDay();
    }

    // جلب الخصومات والمكافآت للشهر
    $bonusesPenalties = [];
    $totalBonuses = 0;
    $totalPenalties = 0;

    // المكافآت
    $bonuses = EmployeeBonus::where('employee_id', $employeeId)
        ->whereBetween('applied_date', [$startDate, $endDate])
        ->get();

    foreach ($bonuses as $bonus) {
        $bonusesPenalties[] = [
            'type' => 'bonus',
            'date' => Carbon::parse($bonus->applied_date)->format('d/m/Y'),
            'amount' => $bonus->amount,
            'notes' => $bonus->notes
        ];
        $totalBonuses += $bonus->amount;
    }

    // الخصومات
    $penalties = EmployeePenalty::where('employee_id', $employeeId)
        ->whereBetween('applied_date', [$startDate, $endDate])
        ->get();

    foreach ($penalties as $penalty) {
        $bonusesPenalties[] = [
            'type' => 'penalty',
            'date' => Carbon::parse($penalty->applied_date)->format('d/m/Y'),
            'amount' => $penalty->amount,
            'notes' => $penalty->notes
        ];
        $totalPenalties += $penalty->amount;
    }

    return response()->json([
        'success' => true,
        'employee' => [
            'employee_code' => 'EMP-' . $employee->id,
            'project_name' => $employee->project->name ?? '-',
            'department_name' => $employee->department->name ?? '-',
            'shift_hours' => $employee->shift ? $employee->shift->hours . ' ساعة' : '-'
        ],
        'summary' => $summary,
        'details' => $details,
        'bonuses_penalties' => $bonusesPenalties,
        'total_bonuses' => $totalBonuses,
        'total_penalties' => $totalPenalties,
        'net_amount' => $totalBonuses - $totalPenalties
    ]);
}

// غلق الشهر المعنمد 
public function checkMonthLocked(Request $request)
{
    $projectId = $request->query('project_id');
    $month = $request->query('month'); // مثل 2025-12

    if (!$projectId || !$month) {
        return response()->json(['locked' => false]);
    }

    $locked = app(\App\Services\ApprovalLockService::class)->isLocked($projectId, $month);

    return response()->json(['locked' => $locked]);
}

public function showSingleEmployeeForm(Request $request)
{
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projects = Project::where('is_active', true)
        ->whereIn('id', $projectIds)
        ->orderBy('name')
        ->get();

    $selectedProjectId = $request->get('project_id');
    if ($selectedProjectId && !in_array((int) $selectedProjectId, array_map('intval', $projectIds))) {
        $selectedProjectId = null;
    }
    $selectedDate = $request->get('date', now()->toDateString());

    $employeesWithAttendance = collect();

    if ($selectedProjectId && $request->has('date')) {
        $employeesWithAttendance = Employee::where('project_id', $selectedProjectId)
            ->whereHas('attendances', function ($q) use ($selectedDate) {
                $q->whereDate('date', $selectedDate)
                  ->where(function($q2) {
                      $q2->whereNotNull('check_in')
                         ->orWhereNotNull('check_out');
                  })
                  // ✅ أضف هذا السطر لاستبعاد on_mission
                  ->where('status', '!=', 'on_mission');
            })
            ->with(['attendances' => function ($q) use ($selectedDate) {
                $q->whereDate('date', $selectedDate);
            }, 'department', 'shift'])
            ->orderBy('name')
            ->get();
    }

    $employeesCount = $employeesWithAttendance->count();

    return view(
        'attendance.recalculate-single-day',
        compact('projects', 'employeesWithAttendance', 'employeesCount', 'selectedProjectId', 'selectedDate')
    );
}
public function recalculateSingleDay(Request $request)
{
    $request->validate([
        'employee_ids' => 'required|array',
        'employee_ids.*' => 'exists:employees,id',
        'target_date' => 'required|date',
        'project_id' => 'required|exists:projects,id',
    ]);

    $employeeIds = $request->employee_ids;
    $targetDate = $request->target_date;
    $projectId = $request->project_id;

    // جلب الحضور للموظفين المحددين في التاريخ المحدد
    $attendances = Attendance::with(['employee.shift'])
        ->whereIn('employee_id', $employeeIds)
        ->whereDate('date', $targetDate)
        ->whereHas('employee', function ($q) use ($projectId) {
            $q->where('project_id', $projectId);
        })
        ->get();

    if ($attendances->isEmpty()) {
        return redirect()->route('attendance.recalculate.form', [
            'project_id' => $projectId,
            'date' => $targetDate
        ])->with('error', 'لا يوجد سجلات حضور لهذا التاريخ.');
    }

    foreach ($attendances as $attendance) {
        $employee = $attendance->employee;

        if (!$employee || !$employee->shift) {
            continue;
        }

        // ✅ إذا كانت الحالة on_mission، تخطى ولا تغير شيء
        if ($attendance->status === 'on_mission') {
            continue;
        }
        
        $shiftForThisDay = $this->getShiftForDate($employee, $attendance->date);
        
        $metrics = $this->calculateAttendanceMetrics(
            $attendance->check_in,
            $attendance->check_out,
            $shiftForThisDay->start_time,
            $shiftForThisDay->end_time,
            Carbon::parse($attendance->date)
        );

        $attendance->update([
            'status' => $metrics['status'],
            'late_minutes' => $metrics['late_minutes'],
            'absence_minutes' => $metrics['absence_minutes'],
            'overtime_minutes' => $metrics['overtime_minutes'],
        ]);

        // ✅ حذف الخصومات فقط
        EmployeePenalty::where('attendance_id', $attendance->id)->delete();
        
        // ❌ لا تحذف المكافآت
        // EmployeeBonus::where('attendance_id', $attendance->id)->delete();

        $this->applyBonusesAndPenalties(
            $attendance,
            $employee,
            $shiftForThisDay,
            Carbon::parse($attendance->date)
        );
    }

    return redirect()->route('attendance.recalculate.form', [
        'project_id' => $projectId,
        'date' => $targetDate
    ])->with('success', 'تم إعادة احتساب يوم ' . $targetDate . ' بنجاح لـ ' . $attendances->count() . ' موظف.');
}

/**
 * الحصول على الشيفت الصحيح لموظف في تاريخ محدد
 * @param Employee $employee
 * @param string|Carbon $date
 * @return Shift
 */
public function getShiftForDate($employee, $date)
{
    $dateStr = $date instanceof Carbon ? $date->toDateString() : $date;
    
    // جلب جميع التغييرات
    $allChanges = \App\Models\ShiftHistory::where('employee_id', $employee->id)
        ->orderBy('change_date', 'asc')
        ->get();
    
    \Log::info("======= getShiftForDate =======");
    \Log::info("اليوم: " . $dateStr);
    \Log::info("عدد التغييرات: " . $allChanges->count());
    
    if ($allChanges->isEmpty()) {
        \Log::info("لا يوجد تغييرات - نستخدم الشيفت الحالي");
        return $employee->shift;
    }
    
    // عرض كل التغييرات
    foreach ($allChanges as $index => $change) {
        \Log::info("تغيير " . ($index+1) . ": change_date=" . $change->change_date->format('Y-m-d') . ", from=" . $change->from_shift_id . ", to=" . $change->to_shift_id);
    }
    
    // تحويل تاريخ التغيير لنفس الصيغة (بدون وقت)
    $firstChangeDate = $allChanges->first()->change_date->format('Y-m-d');
    
    // لو التاريخ قبل أول تغيير
    if ($dateStr < $firstChangeDate) {
        \Log::info("قبل أول تغيير - نستخدم from_shift_id: " . $allChanges->first()->from_shift_id);
        return \App\Models\Shift::find($allChanges->first()->from_shift_id);
    }
    
    // دور على التغيير المناسب
    $selectedShiftId = null;
    $selectedChangeDate = null;
    
    foreach ($allChanges as $change) {
        $changeDateStr = $change->change_date->format('Y-m-d');
        
        if ($dateStr >= $changeDateStr) {
            $selectedShiftId = $change->to_shift_id;
            $selectedChangeDate = $changeDateStr;
            \Log::info("تاريخ " . $dateStr . " >= " . $changeDateStr . " → اختيار to_shift_id: " . $change->to_shift_id);
        } else {
            \Log::info("تاريخ " . $dateStr . " < " . $changeDateStr . " → توقف");
            break;
        }
    }
    
    if ($selectedShiftId) {
        \Log::info("الاختيار النهائي: shift_id=" . $selectedShiftId . " (من تغيير تاريخ " . $selectedChangeDate . ")");
        return \App\Models\Shift::find($selectedShiftId);
    }
    
    \Log::info("لم يتم اختيار أي تغيير - نستخدم الشيفت الحالي");
    return $employee->shift;
}  
 

/**
 * عرض الحالات الشاذة في تسجيلات الحضور (نسخة محسنة مع كشف أخطاء AM/PM)
 */
public function anomalies(Request $request)
{
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    
    $selectedProject = $request->query('project_id');
    $selectedMonth = $request->query('month', now()->format('Y-m'));
    
    $projects = Project::whereIn('id', $projectIds)->get();
    $anomalies = collect();
    
    if ($selectedProject && in_array($selectedProject, $projectIds)) {
        $date = Carbon::parse($selectedMonth);
        $startDate = $date->copy()->startOfMonth();
        $endDate = $date->copy()->endOfMonth();
        
        // جلب جميع سجلات الحضور في الشهر المحدد مع الشيفتات
        $attendances = Attendance::with(['employee', 'employee.shift'])
            ->whereHas('employee', function($q) use ($selectedProject) {
                $q->where('project_id', $selectedProject);
            })
            ->whereBetween('date', [$startDate, $endDate])
            ->whereNotNull('check_in')
            ->whereNotNull('check_out')
            ->get();
        
        foreach ($attendances as $attendance) {
            $employee = $attendance->employee;
            
            // تخطي إذا الموظف ماعندوش شيفت
            if (!$employee->shift) continue;
            
            $checkIn = substr($attendance->check_in, 0, 5);
            $checkOut = substr($attendance->check_out, 0, 5);
            
            // تحويل الأوقات إلى كائنات Carbon
            $checkInTime = Carbon::createFromFormat('H:i', $checkIn);
            $checkOutTime = Carbon::createFromFormat('H:i', $checkOut);
            
            // أوقات الشيفت الرسمية
            $shiftStart = substr($employee->shift->start_time, 0, 5);
            $shiftEnd = substr($employee->shift->end_time, 0, 5);
            $shiftStartTime = Carbon::createFromFormat('H:i', $shiftStart);
            $shiftEndTime = Carbon::createFromFormat('H:i', $shiftEnd);
            
            // تحديد نوع الشيفت
            $isNightShift = $shiftEndTime->lessThan($shiftStartTime);
            
            // نسخ للشيفت لاستخدامها في المقارنات
            $shiftStartForCompare = clone $shiftStartTime;
            $shiftEndForCompare = clone $shiftEndTime;
            
            if ($isNightShift) {
                // للشيفت الليلي، نضيف يوم لوقت الانتهاء للمقارنات
                $shiftEndForCompare->addDay();
            }
            
            // حساب المدة الفعلية للعمل
            $checkOutForDuration = clone $checkOutTime;
            if ($checkOutForDuration->lessThan($checkInTime)) {
                $checkOutForDuration->addDay();
            }
            $workDuration = $checkInTime->diffInMinutes($checkOutForDuration, true);
            
            // حساب المدة المتوقعة للشيفت
            $expectedDuration = $shiftStartForCompare->diffInMinutes($shiftEndForCompare, true);
            
            // 🔍 **خوارزمية الكشف الذكي مع مراعاة الشيفتات الليلية وأخطاء AM/PM**
            $isAnomaly = false;
            $confidence = 0;
            $anomalyType = '';
            $notes = [];
            
            // الحالة 1: وقت متطابق (نادراً ما يكون صحيحاً)
            if ($checkIn == $checkOut) {
                $isAnomaly = true;
                $anomalyType = 'equal_times';
                $confidence = 100;
                $notes[] = "⚠️ وقت الحضور = وقت الانصراف";
            }
            
            // 🎯 كشف أخطاء AM/PM (الفرق 12 ساعة)
            // هل وقت الانصراف المسجل أقل من وقت الحضور + 4 ساعات؟
            // (أي أنه انصرف بعد الحضور بفترة قصيرة جداً)
            elseif ($checkOutTime->lessThan($checkInTime->copy()->addHours(4))) {
                
                // اقتراح التصحيح: إضافة 12 ساعة
                $suggestedCheckOut = $checkOutTime->copy()->addHours(12);
                
                // هل الاقتراح يصبح معقولاً؟
                $suggestedDuration = $checkInTime->diffInMinutes($suggestedCheckOut, true);
                
                if ($suggestedDuration >= 6 * 60 && $suggestedDuration <= 10 * 60) {
                    $isAnomaly = true;
                    $anomalyType = 'am_pm_error_pm';
                    $confidence = 95;
                    $notes[] = "⚠️ خطأ محتمل: انصراف صباحاً بدلاً من مساءً (الفرق 12 ساعة)";
                    $notes[] = "💡 اقتراح: " . $suggestedCheckOut->format('H:i') . " (مساءً)";
                }
            }
            
            // 🎯 كشف أخطاء AM/PM المعكوسة (الحضور متأخر 12 ساعة)
            // هل وقت الحضور المسجل متأخر جداً عن بداية الشيفت؟
            elseif ($checkInTime->greaterThan($shiftEndTime->copy()->addHours(2)) && 
                    $checkOutTime->greaterThan($shiftStartTime) && 
                    $checkOutTime->lessThan($shiftEndTime)) {
                
                // اقتراح التصحيح: طرح 12 ساعة من الحضور
                $suggestedCheckIn = $checkInTime->copy()->subHours(12);
                
                if ($suggestedCheckIn->greaterThanOrEqualTo($shiftStartTime->copy()->subHours(2)) && 
                    $suggestedCheckIn->lessThanOrEqualTo($shiftStartTime->copy()->addHours(2))) {
                    
                    $isAnomaly = true;
                    $anomalyType = 'am_pm_error_am';
                    $confidence = 90;
                    $notes[] = "⚠️ خطأ محتمل: حضور مساءً بدلاً من صباحاً (الفرق 12 ساعة)";
                    $notes[] = "💡 اقتراح: " . $suggestedCheckIn->format('H:i') . " (صباحاً)";
                }
            }
            
            // الحالة 2: الفرق بين الحضور والانصراف غير منطقي (أقل من ساعتين)
            elseif ($workDuration < 120) {
                $isAnomaly = true;
                $anomalyType = 'short_duration';
                $confidence = min(100, 50 + (120 - $workDuration) / 2);
                $notes[] = "⏱️ مدة عمل قصيرة جداً (" . round($workDuration/60, 1) . " ساعة)";
            }
            
            // 🎯 كشف المدة الطويلة جداً (أكثر من 14 ساعة) - قد تكون خطأ AM/PM معكوس
            elseif ($workDuration > 14 * 60) {
                $isAnomaly = true;
                $anomalyType = 'very_long_duration';
                $confidence = 80;
                $notes[] = "⚠️ مدة عمل طويلة جداً (" . round($workDuration/60, 1) . " ساعات)";
                
                // هل يمكن أن يكون خطأ AM/PM معكوس؟ (طرح 12 ساعة من الانصراف)
                $suggestedCheckOut = $checkOutTime->copy()->subHours(12);
                if ($suggestedCheckOut->greaterThan($checkInTime)) {
                    $suggestedDuration = $checkInTime->diffInMinutes($suggestedCheckOut, true);
                    if ($suggestedDuration >= 6 * 60 && $suggestedDuration <= 10 * 60) {
                        $notes[] = "💡 اقتراح: " . $suggestedCheckOut->format('H:i') . " (ناقص 12 ساعة)";
                    }
                }
            }
            
            // الحالة 3: الحضور بعد الشيفت أو الانصراف قبل الشيفت (للشيفتات العادية)
            else {
                // للشيفت العادي (نهاري)
                if (!$isNightShift) {
                    // الحضور بعد نهاية الشيفت بأكثر من ساعتين
                    if ($checkInTime->greaterThan($shiftEndForCompare->copy()->addHours(2))) {
                        $isAnomaly = true;
                        $anomalyType = 'late_checkin';
                        $confidence += 40;
                        $notes[] = "⏰ حضور متأخر جداً عن نهاية الشيفت";
                    }
                    
                    // الانصراف قبل بداية الشيفت بأكثر من ساعتين
                    if ($checkOutTime->lessThan($shiftStartForCompare->copy()->subHours(2))) {
                        $isAnomaly = true;
                        $anomalyType = 'early_checkout';
                        $confidence += 40;
                        $notes[] = "🏃 انصراف مبكر جداً عن بداية الشيفت";
                    }
                } 
                // للشيفت الليلي (منطق مختلف)
                else {
                    // نضيف يوم لوقت الانصراف للمقارنة الصحيحة
                    $checkOutForCompare = clone $checkOutTime;
                    if ($checkOutForCompare->lessThan($shiftStartTime)) {
                        $checkOutForCompare->addDay();
                    }
                    
                    $shiftStartForCompareNight = clone $shiftStartTime;
                    $shiftEndForCompareNight = clone $shiftEndTime;
                    
                    // التحقق: هل الحضور في النطاق الطبيعي للشيفت الليلي؟
                    // النطاق الطبيعي: من 4 ساعات قبل الشيفت إلى ساعتين بعد بدايته
                    $earliestAllowedCheckin = $shiftStartForCompareNight->copy()->subHours(4);
                    $latestAllowedCheckin = $shiftStartForCompareNight->copy()->addHours(2);
                    
                    $earliestAllowedCheckout = $shiftEndForCompareNight->copy()->addDay()->subHours(2);
                    $latestAllowedCheckout = $shiftEndForCompareNight->copy()->addDay()->addHours(4);
                    
                    // تحويل checkIn للمقارنة
                    $checkInForCompare = clone $checkInTime;
                    
                    // تحويل checkOut للمقارنة مع إضافة يوم
                    $checkOutForCompare = clone $checkOutTime;
                    if ($checkOutForCompare->lessThan($shiftStartTime)) {
                        $checkOutForCompare->addDay();
                    }
                    
                    // الحضور خارج النطاق الطبيعي
                    if ($checkInForCompare->lessThan($earliestAllowedCheckin) || 
                        $checkInForCompare->greaterThan($latestAllowedCheckin)) {
                        
                        // استثناء: إذا كان الحضور قبل بداية الشيفت بفترة معقولة (مثلاً ساعتين) فهذا طبيعي
                        if ($checkInForCompare->greaterThanOrEqualTo($shiftStartForCompareNight->copy()->subHours(2)) && 
                            $checkInForCompare->lessThanOrEqualTo($shiftStartForCompareNight)) {
                            // هذا طبيعي - حضور قبل الشيفت مباشرة
                        } else {
                            $isAnomaly = true;
                            $anomalyType = 'unusual_checkin';
                            $confidence += 30;
                            $notes[] = "🌙 وقت حضور غير معتاد للشيفت الليلي";
                        }
                    }
                    
                    // الانصراف خارج النطاق الطبيعي
                    if ($checkOutForCompare->lessThan($earliestAllowedCheckout) || 
                        $checkOutForCompare->greaterThan($latestAllowedCheckout)) {
                        
                        // استثناء: إذا كان الانصراف بعد نهاية الشيفت بفترة معقولة
                        if ($checkOutForCompare->greaterThanOrEqualTo($shiftEndForCompareNight->copy()->addDay()) && 
                            $checkOutForCompare->lessThanOrEqualTo($shiftEndForCompareNight->copy()->addDay()->addHours(2))) {
                            // هذا طبيعي - انصراف بعد الشيفت مباشرة
                        } else {
                            $isAnomaly = true;
                            $anomalyType = 'unusual_checkout';
                            $confidence += 30;
                            $notes[] = "🌙 وقت انصراف غير معتاد للشيفت الليلي";
                        }
                    }
                }
                
                // كشف الانعكاس المحتمل - مع مراعاة الشيفت الليلي
                if (!$isNightShift) {
                    // للشيفت النهاري: الانعكاس واضح
                    if ($checkInTime->greaterThan($shiftEndTime) && $checkOutTime->lessThan($shiftStartTime)) {
                        $isAnomaly = true;
                        $anomalyType = 'reversed_times';
                        $confidence = max($confidence, 80);
                        $notes[] = "🔄 احتمال انعكاس الأوقات (حضور بعد الشيفت وانصراف قبله)";
                    }
                } else {
                    // للشيفت الليلي: الانعكاس يعني أن الحضور قريب من نهاية الشيفت والانصراف قريب من بدايته
                    $checkInNearShiftEnd = abs($checkInTime->diffInMinutes($shiftEndTime, true)) < 120;
                    $checkOutNearShiftStart = abs($checkOutTime->diffInMinutes($shiftStartTime, true)) < 120;
                    
                    if ($checkInNearShiftEnd && $checkOutNearShiftStart) {
                        $isAnomaly = true;
                        $anomalyType = 'reversed_times';
                        $confidence = max($confidence, 90);
                        $notes[] = "🔄 احتمال انعكاس الأوقات (حضور قرب نهاية الشيفت وانصراف قرب بدايته)";
                    }
                }
            }
            
            // إذا كان هناك شذوذ، نضيفه للقائمة
            if ($isAnomaly) {
                // حساب الاقتراحات للتصحيح
                $correctedCheckIn = $checkOut;
                $correctedCheckOut = $checkIn;
                
                $correctedCheckInTime = Carbon::createFromFormat('H:i', $correctedCheckIn);
                $correctedCheckOutTime = Carbon::createFromFormat('H:i', $correctedCheckOut);
                
                $correctedCheckOutForDuration = clone $correctedCheckOutTime;
                if ($correctedCheckOutForDuration->lessThan($correctedCheckInTime)) {
                    $correctedCheckOutForDuration->addDay();
                }
                
                $correctedDuration = $correctedCheckInTime->diffInMinutes($correctedCheckOutForDuration, true);
                
                // تحويل نوع الشذوذ لنص مفهوم
                $typeText = [
                    'equal_times' => '⚠️ وقت متطابق',
                    'short_duration' => '⏱️ مدة قصيرة',
                    'very_long_duration' => '⚠️ مدة طويلة',
                    'late_checkin' => '⏰ حضور متأخر',
                    'early_checkout' => '🏃 انصراف مبكر',
                    'unusual_checkin' => '🌙 حضور غير معتاد',
                    'unusual_checkout' => '🌙 انصراف غير معتاد',
                    'reversed_times' => '🔄 وقت معكوس',
                    'am_pm_error_am' => '🕐 خطأ AM/PM (حضور)',
                    'am_pm_error_pm' => '🕐 خطأ AM/PM (انصراف)'
                ][$anomalyType] ?? '❓ حالة غير طبيعية';
                
                $anomalies->push([
                    'type' => $anomalyType,
                    'type_text' => $typeText,
                    'confidence' => $confidence,
                    'employee' => $employee,
                    'date' => $attendance->date,
                    'date_formatted' => Carbon::parse($attendance->date)->format('Y-m-d'),
                    'day_name' => Carbon::parse($attendance->date)->locale('ar')->dayName,
                    'check_in' => $checkIn,
                    'check_out' => $checkOut,
                    'shift_start' => $shiftStart,
                    'shift_end' => $shiftEnd,
                    'shift_type' => $isNightShift ? 'ليلي' : 'نهاري',
                    'work_duration' => round($workDuration / 60, 1),
                    'expected_duration' => round($expectedDuration / 60, 1),
                    'attendance_id' => $attendance->id,
                    'notes' => implode(' | ', $notes)
                ]);
            }
        }
        
        // ترتيب حسب التاريخ
        $anomalies = $anomalies->sortByDesc('date')->values();
    }
    
    return view('attendance.anomalies', compact('projects', 'anomalies', 'selectedProject', 'selectedMonth'));
}

/**
 * توليد ملاحظة توضيحية للحالة الشاذة
 */
private function generateAnomalyNote($attendance, $employee, $checkInTime, $checkOutTime, $shiftStartTime, $shiftEndTime)
{
    $notes = [];
    
    // التحقق من الانعكاس المحتمل
    $checkInToShiftEnd = abs($checkInTime->diffInMinutes($shiftEndTime, true));
    $checkOutToShiftStart = abs($checkOutTime->diffInMinutes($shiftStartTime, true));
    
    if ($checkInToShiftEnd < 60) {
        $notes[] = "وقت الحضور ($checkInTime) قريب من نهاية الشيفت ($shiftEndTime)";
    }
    
    if ($checkOutToShiftStart < 60) {
        $notes[] = "وقت الانصراف ($checkOutTime) قريب من بداية الشيفت ($shiftStartTime)";
    }
    
    // حساب مدة العمل
    $tempCheckOut = clone $checkOutTime;
    if ($tempCheckOut->lessThan($checkInTime)) {
        $tempCheckOut->addDay();
    }
    $duration = $checkInTime->diffInMinutes($tempCheckOut, true);
    
    if ($duration < 120) {
        $notes[] = "مدة عمل غير منطقية (" . round($duration/60,1) . " ساعة)";
    }
    
    return implode(' | ', $notes);
}

/**
 * معالجة الأحداث المعلقة من جدول fingerprint_sync_events
 * مع تسجيل الأخطاء في error_message
 * بنفس منطق FingerPrintLogController بالكامل
 */
public function processPendingSyncEvents(int $limit = 100): array
{
    // جلب الأحداث غير المعالجة (بغض النظر عن action)
    $events = FingerprintSyncEvent::where('processed', false)
        ->orderBy('event_timestamp', 'asc')
        ->limit($limit)
        ->get();

    $processed = 0;
    $failed = 0;
    $total = $events->count();

    if ($total === 0) {
        return ['processed' => 0, 'failed' => 0, 'total' => 0];
    }

    foreach ($events as $event) {
        try {
            // ✅ جلب الموظف والشيفت
            $employee = Employee::with('shift')->find($event->employee_id);
            
            if (!$employee || !$employee->shift) {
                throw new \Exception('الموظف غير موجود أو ليس لديه شيفت');
            }

            $timestamp = $event->event_timestamp ?? Carbon::now();
            $date = $timestamp->toDateString();
            $time = $timestamp->format('H:i');

            // ✅ التحقق من الإجازة
            $hasLeave = LeaveRequest::where('employee_id', $employee->id)
                ->where('start_date', '<=', $date)
                ->where('end_date', '>=', $date)
                ->where('status', 'approved')
                ->exists();

            if ($hasLeave) {
                throw new \Exception('الموظف في إجازة معتمدة');
            }

            // ✅✅✅ التحقق من البصمات المتكررة (نفس النظام القديم)
            $lastFingerprint = FingerprintSyncEvent::where('employee_id', $event->employee_id)
                ->where('event_timestamp', '<=', $timestamp)
->where('id', '!=', $event->id)
                ->where('processed', true)
                ->orderBy('event_timestamp', 'desc')
                ->first();

            if ($lastFingerprint) {
                $lastTimestamp = Carbon::parse($lastFingerprint->event_timestamp);
                if ($timestamp->diffInMinutes($lastTimestamp, true) < 60) {
                    throw new \Exception('بصمة مكررة خلال ساعة، تم تجاهلها');
                }
            }

            // ✅✅✅ التحقق من وجود سجل مغلق في نفس اليوم (لمنع التكرار)
            $closedAttendance = Attendance::where('employee_id', $employee->id)
                ->whereDate('date', $date)
                ->whereNotNull('check_in')
                ->whereNotNull('check_out')
                ->exists();

            if ($closedAttendance) {
                throw new \Exception('يوجد سجل حضور وانصراف كامل لهذا الموظف في هذا التاريخ، لا يمكن إضافة سجل جديد');
            }

            // ✅✅✅ تحديد الإجراء (نفس منطق FingerPrintLogController)
            $shiftStart = Carbon::createFromFormat('H:i', substr($employee->shift->start_time, 0, 5));
            $shiftEnd = $employee->shift->end_time ? Carbon::createFromFormat('H:i', substr($employee->shift->end_time, 0, 5)) : null;
            $currentTime = Carbon::createFromFormat('H:i', $time);

            // حساب مدة الشيفت ونصفها
            $shiftDurationMinutes = $shiftEnd ? $shiftStart->diffInMinutes($shiftEnd, true) : 480;
            $halfShiftDuration = $shiftDurationMinutes / 2;

            // ✅ البحث عن سجل حضور مفتوح (check_in موجود و check_out null)
            $existingAttendance = Attendance::where('employee_id', $employee->id)
                ->whereDate('date', $date)
                ->whereNotNull('check_in')
                ->whereNull('check_out')
                ->first();

            // ✅✅✅ تحديد الإجراء (نفس منطق FingerPrintLogController بالضبط)
            if ($existingAttendance) {
                // ✅ يوجد سجل مفتوح → انصراف
                $action = 'check_out';
            } else {
                // ✅ مفيش سجل مفتوح → نحدد بناءً على الوقت
                if ($currentTime->diffInMinutes($shiftStart, true) <= $halfShiftDuration || !$shiftEnd) {
                    $action = 'check_in';
                } else {
                    $action = 'check_out';
                }
            }

            // ✅✅✅ معالجة حسب الإجراء
            if ($action === 'check_in') {
                // ✅ تسجيل دخول
                $this->processCheckIn($employee, $employee->shift, $date, $time);
            } else {
                // ✅ تسجيل خروج - بنفس منطق النظام القديم
                $attendance = Attendance::where('employee_id', $employee->id)
                    ->whereDate('date', $date)
                    ->whereNull('check_out')
                    ->first();

                if ($attendance && $attendance->check_in) {
                    // ✅ سجل مفتوح → نغلقه
                    $this->processCheckOut($employee, $employee->shift, $date, $time);
                } else {
                    // ✅✅✅ انصراف بدون حضور (نفس النظام القديم)
                    $shiftStartStr = substr($employee->shift->start_time, 0, 5);
                    $shiftEndStr = $employee->shift->end_time ? substr($employee->shift->end_time, 0, 5) : null;
                    
                    $metrics = $this->calculateAttendanceMetrics(
                        null,
                        $time,
                        $shiftStartStr,
                        $shiftEndStr,
                        Carbon::parse($date)
                    );

                    $attendance = Attendance::updateOrCreate(
                        [
                            'employee_id' => $employee->id,
                            'date' => $date
                        ],
                        [
                            'check_in' => null,
                            'check_out' => $time,
                            'status' => $metrics['status'] ?? 'present',
                            'late_minutes' => $metrics['late_minutes'] ?? 0,
                            'absence_minutes' => $metrics['absence_minutes'] ?? 0,
                            'overtime_minutes' => $metrics['overtime_minutes'] ?? 0,
                            'notes' => 'انصراف عبر المزامنة بدون حضور'
                        ]
                    );

                    $this->applyBonusesAndPenalties(
                        $attendance,
                        $employee,
                        $employee->shift,
                        Carbon::parse($date)
                    );
                }
            }

            // ✅ تحديث حالة الحدث (نجاح)
            $event->update([
                'processed' => true,
                'processed_at' => now(),
                'error_message' => null,
            ]);
            $processed++;

        } catch (\Throwable $e) {
            // ✅ تسجيل الخطأ في الجدول الوسيط
            $event->update([
                'processed' => true,
                'processed_at' => now(),
                'error_message' => substr($e->getMessage(), 0, 500),
            ]);
            $failed++;
        }
    }

    return [
        'processed' => $processed,
        'failed' => $failed,
        'total' => $total,
    ];
}

/**
 * عرض تقرير الأداء الشهري (غياب / تأخير / بدون بصمة / تحضير يدوي)
 * يدعم اختيار مشروع + عدة أقسام + عدة أشهر + عملة الراتب + نوع الموظف
 * الترتيب: الأكثر غياباً ← ثم الأكثر يدوي ← ثم الأكثر تأخيراً ← ثم أبجدي
 */
public function performanceReport(Request $request)
{
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    $projects = Project::whereIn('id', $projectIds)->get();

    $selectedProjectId = $request->query('project_id', $projectIds[0] ?? null);

    // استقبال مصفوفة الأقسام
    $selectedDepartments = $request->query('departments', []);
    if (!is_array($selectedDepartments)) {
        $selectedDepartments = $selectedDepartments ? [$selectedDepartments] : [];
    }

    $selectedMonths = $request->query('months', [now()->format('Y-m')]);
    if (!is_array($selectedMonths)) $selectedMonths = [$selectedMonths];

    // فلتر العملة
    $selectedCurrency = $request->query('currency', 'all'); // all | LYD | USD

    // ✅ فلتر نوع الموظف
    $selectedEmployeeType = $request->query('employee_type', 'all'); // all | normal | vip | excluded

    // قائمة الأشهر المتاحة (الشهر الحالي + 11 شهر سابق)
    $availableMonths = [];
    for ($i = 0; $i < 12; $i++) {
        $m = now()->subMonths($i);
        $availableMonths[] = [
            'value' => $m->format('Y-m'),
            'label' => $m->translatedFormat('F Y'),
        ];
    }

    $departments = collect();
    $reportData  = [];

    if ($selectedProjectId && in_array($selectedProjectId, $projectIds) && !empty($selectedMonths)) {

        // كل الأقسام في النظام
        $departments = Department::select('id', 'name')->orderBy('name')->get();

        // الموظفين النشطين فقط
        $employeesQuery = Employee::where('project_id', $selectedProjectId)
            ->where('is_active', true);

        // فلتر الأقسام المتعدد
        if (!empty($selectedDepartments)) {
            $employeesQuery->where(function ($q) use ($selectedDepartments) {
                $hasOperationalOnly   = in_array('operational_only', $selectedDepartments);
                $hasExceptOperational = in_array('except_operational', $selectedDepartments);

                if ($hasOperationalOnly) {
                    $q->orWhereHas('department', function ($dq) {
                        $dq->where('name', 'like', '%القوة التشغيلية و العمالة%');
                    });
                }
                if ($hasExceptOperational) {
                    $q->orWhereHas('department', function ($dq) {
                        $dq->where('name', 'not like', '%القوة التشغيلية و العمالة%');
                    });
                }

                $deptIds = [];
                foreach ($selectedDepartments as $dept) {
                    if (str_starts_with($dept, 'dept_')) {
                        $deptIds[] = (int) str_replace('dept_', '', $dept);
                    }
                }
                if (!empty($deptIds)) {
                    $q->orWhereIn('department_id', $deptIds);
                }
            });
        }

        // فلتر العملة
        if ($selectedCurrency !== 'all') {
            $employeesQuery->where('currency', $selectedCurrency);
        }

        // ✅ فلتر نوع الموظف
        if ($selectedEmployeeType !== 'all') {
            $employeesQuery->where('employee_type', $selectedEmployeeType);
        }

        $employees = $employeesQuery->with('department')->orderBy('name')->get();

        // حدود الأشهر
        $monthRanges = [];
        foreach ($selectedMonths as $m) {
            $d = Carbon::createFromFormat('Y-m', $m);
            $monthRanges[$m] = [
                'start' => $d->copy()->startOfMonth()->toDateString(),
                'end'   => $d->copy()->endOfMonth()->toDateString(),
            ];
        }

        foreach ($employees as $employee) {
            $row = [
                'id'              => $employee->id,
                'name'            => $employee->name,
                'job_number'      => 'EMP-' . $employee->id,
                'department_name' => $employee->department->name ?? '-',
                'currency'        => $employee->currency ?? '-',
                'employee_type'   => $employee->employee_type ?? 'normal', // ✅ نوع الموظف
                'absent_days'     => 0,
                'late_days'       => 0,
                'no_fingerprint'  => 0,
                'manual_count'    => 0,
                'months'          => [],
            ];

            foreach ($monthRanges as $mKey => $range) {
                $attendances = Attendance::where('employee_id', $employee->id)
                    ->whereBetween('date', [$range['start'], $range['end']])
                    ->get();

                $absent   = $attendances->where('status', 'absent')->count();
                $late     = $attendances->where('status', 'late')->count();
                $noFinger = $attendances->filter(function ($att) {
                    return $att->status === 'present'
                        && (is_null($att->check_in) || is_null($att->check_out));
                })->count();

                // ✅ التحضير اليدوي: تم إدخاله بواسطة مستخدم وليس غياباً
                $manual = $attendances->filter(function ($att) {
                    return !is_null($att->created_by)
                        && $att->status !== 'absent';
                })->count();

                $row['months'][$mKey] = [
                    'absent'    => $absent,
                    'late'      => $late,
                    'no_finger' => $noFinger,
                    'manual'    => $manual,
                ];

                $row['absent_days']    += $absent;
                $row['late_days']      += $late;
                $row['no_fingerprint'] += $noFinger;
                $row['manual_count']   += $manual;
            }

            $reportData[] = $row;
        }

        // ✅ الترتيب: غياب ← يدوي ← تأخير ← أبجدي
        usort($reportData, function ($a, $b) {
            // 1) الأكثر غياباً أولاً
            if ($a['absent_days'] !== $b['absent_days']) {
                return $b['absent_days'] <=> $a['absent_days'];
            }

            // 2) عند التساوي: الأكثر تحضيراً يدوياً أولاً
            if ($a['manual_count'] !== $b['manual_count']) {
                return $b['manual_count'] <=> $a['manual_count'];
            }

            // 3) عند التساوي: الأكثر تأخيراً أولاً
            if ($a['late_days'] !== $b['late_days']) {
                return $b['late_days'] <=> $a['late_days'];
            }

            // 4) ترتيب أبجدي للاسم
            return strcmp($a['name'], $b['name']);
        });
    }

    return view('attendance.performance_report', compact(
        'projects',
        'departments',
        'availableMonths',
        'selectedProjectId',
        'selectedDepartments',
        'selectedMonths',
        'selectedCurrency',
        'selectedEmployeeType', // ✅ تمرير المتغير الجديد
        'reportData'
    ));
}
/**
 * تقرير بصمات مكررة من أجهزة مختلفة
 * يظهر الموظفين اللي بصموا أكثر من مرة في نفس اليوم من جهازين مختلفين
 * (يستبعد الموظفين اللي معندهمش تكرار)
 */
public function duplicateDevicesReport(Request $request)
{
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    $projects = Project::whereIn('id', $projectIds)->get();

    $selectedProjectId   = $request->query('project_id', $projectIds[0] ?? null);
    $selectedDepartments = $request->query('departments', []);
    if (!is_array($selectedDepartments)) {
        $selectedDepartments = $selectedDepartments ? [$selectedDepartments] : [];
    }

    $selectedMonths = $request->query('months', [now()->format('Y-m')]);
    if (!is_array($selectedMonths)) $selectedMonths = [$selectedMonths];

    // الأشهر المتاحة (الحالي + 11 شهر سابق)
    $availableMonths = [];
    for ($i = 0; $i < 12; $i++) {
        $m = now()->subMonths($i);
        $availableMonths[] = [
            'value' => $m->format('Y-m'),
            'label' => $m->translatedFormat('F Y'),
        ];
    }

    $departments = Department::select('id', 'name')->orderBy('name')->get();
    $reportData  = [];

    if ($selectedProjectId && in_array($selectedProjectId, $projectIds) && !empty($selectedMonths)) {

        // الموظفين النشطين فقط في المشروع
        $employeesQuery = Employee::where('project_id', $selectedProjectId)
            ->where('is_active', true);

        // فلتر الأقسام المتعدد
        if (!empty($selectedDepartments)) {
            $employeesQuery->where(function ($q) use ($selectedDepartments) {
                $hasOperationalOnly   = in_array('operational_only', $selectedDepartments);
                $hasExceptOperational = in_array('except_operational', $selectedDepartments);

                if ($hasOperationalOnly) {
                    $q->orWhereHas('department', fn($dq) => $dq->where('name', 'like', '%القوة التشغيلية و العمالة%'));
                }
                if ($hasExceptOperational) {
                    $q->orWhereHas('department', fn($dq) => $dq->where('name', 'not like', '%القوة التشغيلية و العمالة%'));
                }

                $deptIds = [];
                foreach ($selectedDepartments as $dept) {
                    if (str_starts_with($dept, 'dept_')) {
                        $deptIds[] = (int) str_replace('dept_', '', $dept);
                    }
                }
                if (!empty($deptIds)) {
                    $q->orWhereIn('department_id', $deptIds);
                }
            });
        }

        $employees   = $employeesQuery->with('department')->orderBy('name')->get();
        $employeeIds = $employees->pluck('id')->toArray();

        // تجهيز حدود الأشهر
        $monthRanges = [];
        foreach ($selectedMonths as $m) {
            $d = Carbon::createFromFormat('Y-m', $m);
            $monthRanges[$m] = [
                'start' => $d->copy()->startOfMonth()->toDateString(),
                'end'   => $d->copy()->endOfMonth()->toDateString(),
            ];
        }

        // جلب كل الأحداث دفعة واحدة
        $allEvents = FingerprintSyncEvent::whereIn('employee_id', $employeeIds)
            ->where(function ($q) use ($monthRanges) {
                foreach ($monthRanges as $range) {
                    $q->orWhereBetween('event_timestamp', [
                        $range['start'] . ' 00:00:00',
                        $range['end'] . ' 23:59:59',
                    ]);
                }
            })
            ->orderBy('event_timestamp')
            ->get();

        // تجميع الأحداث حسب (الموظف + اليوم)
        $grouped = [];
        foreach ($allEvents as $event) {
            if (empty($event->device_ip)) continue;

            $date     = Carbon::parse($event->event_timestamp)->format('Y-m-d');
            $monthKey = Carbon::parse($event->event_timestamp)->format('Y-m');

            $grouped[$event->employee_id][$date][] = [
                'device_ip'     => $event->device_ip,
                'timestamp'     => $event->event_timestamp,
                'action'        => $event->action,
                'processed'     => $event->processed,
                'error_message' => $event->error_message,
                'month'         => $monthKey,
            ];
        }

        // بناء التقرير
        foreach ($employees as $employee) {
            $row = [
                'id'              => $employee->id,
                'name'            => $employee->name,
                'job_number'      => 'EMP-' . $employee->id,
                'department_name' => $employee->department->name ?? '-',
                'total_days'      => 0,
                'total_events'    => 0,
                'months'          => [],
                'details'         => [],
            ];

            foreach ($selectedMonths as $mKey) {
                $row['months'][$mKey] = ['days' => 0, 'events' => 0];
            }

            if (!isset($grouped[$employee->id])) {
                continue; // ✅ لا نضيفه لو مفيش أحداث
            }

            foreach ($grouped[$employee->id] as $date => $events) {
                $devices = array_unique(array_column($events, 'device_ip'));

                // يظهر فقط لو بصم من جهازين مختلفين على الأقل
                if (count($devices) >= 2) {
                    $monthKey = Carbon::parse($date)->format('Y-m');

                    $row['total_days']++;
                    $row['total_events'] += count($events);

                    if (isset($row['months'][$monthKey])) {
                        $row['months'][$monthKey]['days']++;
                        $row['months'][$monthKey]['events'] += count($events);
                    }

                    $row['details'][] = [
                        'date'         => $date,
                        'date_human'   => Carbon::parse($date)->translatedFormat('d F Y'),
                        'day_name'     => Carbon::parse($date)->locale('ar')->dayName,
                        'device_count' => count($devices),
                        'events_count' => count($events),
                        'devices'      => array_values($devices),
                        'events'       => array_map(function ($e) {
                            return [
                                'time'   => Carbon::parse($e['timestamp'])->format('H:i:s'),
                                'device' => $e['device_ip'],
                                'action' => $e['action'] === 'check_in' ? 'دخول' : 'خروج',
                                'status' => $e['processed']
                                    ? ($e['error_message'] ? '❌ مرفوض' : '✅ مقبول')
                                    : '⏳ معلق',
                                'error'  => $e['error_message'] ?? '',
                            ];
                        }, $events),
                    ];
                }
            }

            // ✅ لا نضيفه إلا لو عنده تكرار فعلي
            if ($row['total_days'] > 0) {
                usort($row['details'], fn($a, $b) => strcmp($b['date'], $a['date']));
                $reportData[] = $row;
            }
        }

        // ترتيب حسب عدد الأيام المكررة (تنازلي)
        usort($reportData, fn($a, $b) => $b['total_days'] <=> $a['total_days']);
    }

    return view('attendance.duplicate_devices_report', compact(
        'projects',
        'departments',
        'availableMonths',
        'selectedProjectId',
        'selectedDepartments',
        'selectedMonths',
        'reportData'
    ));
}
}