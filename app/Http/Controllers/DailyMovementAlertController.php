<?php

namespace App\Http\Controllers;

use App\Models\DailyMovementAlert;
use App\Models\Employee;
use App\Models\EmployeeHistory;
use App\Models\Project;
use App\Models\Department;
use App\Models\Attendance;
use Carbon\Carbon;
use App\Support\HrmsPermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DailyMovementAlertController extends Controller
{
    /**
     * عرض صفحة الإنشاء مع 3 تبويبات
     */
    public function create(Request $request)
    {
        $this->authorizeDailyAlertAction('create');

        $user = Auth::user();
        $projectIds = $user->accessibleProjectIds();

        $date = $request->query('date', now()->format('Y-m-d'));
        $parsedDate = Carbon::parse($date);
        $selectedProject = $request->query('project');
        $selectedDepartment = $request->query('department');

        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();

        $departments = collect();

        // ===== بيانات التبويب الأول: حضور وانصراف =====
        $fullEmployees = collect();
        $fullAlertRecords = collect();

        // ===== بيانات التبويب الثاني: انصراف فقط =====
        $checkOutEmployees = collect();
        $checkOutAlertRecords = collect();

        // ===== بيانات التبويب الثالث: حضور فقط =====
        $checkInEmployees = collect();
        $checkInAlertRecords = collect();

        if ($selectedProject && in_array((int) $selectedProject, $projectIds, true)) {
            $departments = Department::whereHas('employees', function ($q) use ($selectedProject) {
                $q->where('project_id', $selectedProject);
            })->get();

            // ============================================================
            // التبويب الأول: حضور وانصراف
            // ============================================================
            $fullQuery = Employee::with('shift')
                ->whereIn('employee_type', ['normal', 'excluded'])
                ->where('project_id', $selectedProject)
                ->where(function ($q) use ($date) {
                    $q->where('is_active', true)
                      ->orWhere(function ($subQ) use ($date) {
                          $subQ->where('is_active', false)
                               ->whereNotNull('work_end_date')
                               ->where('work_end_date', '>=', $date);
                      });
                })
                ->whereDoesntHave('attendances', function ($q) use ($date) {
                    $q->whereDate('date', $date);
                });

            if ($selectedDepartment) {
                $fullQuery->where('department_id', $selectedDepartment);
            }

            $fullEmployees = $fullQuery->get();

            $fullAlertRecords = DailyMovementAlert::whereIn('employee_id', $fullEmployees->pluck('id'))
                ->whereDate('alert_date', $date)
                ->where('alert_type', 'full')
                ->get()
                ->groupBy('employee_id');

            // ============================================================
            // التبويب الثاني: انصراف فقط
            // ============================================================
            $checkOutQuery = Employee::with('shift')
                ->where('employee_type', '=', 'normal')
                ->where('project_id', $selectedProject)
                ->where('is_active', true)
                ->whereHas('attendances', function ($q) use ($date) {
                    $q->whereDate('date', $date)
                      ->whereNotNull('check_in')
                      ->whereNull('check_out');
                });

            if ($selectedDepartment) {
                $checkOutQuery->where('department_id', $selectedDepartment);
            }

            $checkOutEmployees = $checkOutQuery->get();

            $checkOutEmployees->each(function ($employee) use ($date) {
                $employee->today_attendance = Attendance::where('employee_id', $employee->id)
                    ->whereDate('date', $date)
                    ->first();
            });

            $checkOutAlertRecords = DailyMovementAlert::whereIn('employee_id', $checkOutEmployees->pluck('id'))
                ->whereDate('alert_date', $date)
                ->where('alert_type', 'check_out')
                ->get()
                ->groupBy('employee_id');

            // ============================================================
            // التبويب الثالث: حضور فقط
            // ============================================================
            $checkInQuery = Employee::with('shift')
                ->where('employee_type', '=', 'normal')
                ->where('project_id', $selectedProject)
                ->where('is_active', true)
                ->whereHas('attendances', function ($q) use ($date) {
                    $q->whereDate('date', $date)
                      ->whereNull('check_in')
                      ->whereNotNull('check_out');
                });

            if ($selectedDepartment) {
                $checkInQuery->where('department_id', $selectedDepartment);
            }

            $checkInEmployees = $checkInQuery->get();

            $checkInEmployees->each(function ($employee) use ($date) {
                $employee->today_attendance = Attendance::where('employee_id', $employee->id)
                    ->whereDate('date', $date)
                    ->first();
            });

            $checkInAlertRecords = DailyMovementAlert::whereIn('employee_id', $checkInEmployees->pluck('id'))
                ->whereDate('alert_date', $date)
                ->where('alert_type', 'check_in')
                ->get()
                ->groupBy('employee_id');
        }

        // ============================================================
        // خريطة تواريخ العودة للعمل
        // ============================================================
        $returnToWorkMap = collect();

        $allEmployeeIds = $fullEmployees->pluck('id')
            ->merge($checkOutEmployees->pluck('id'))
            ->merge($checkInEmployees->pluck('id'))
            ->unique()
            ->values();

        if ($allEmployeeIds->isNotEmpty()) {
            $returnToWorkMap = EmployeeHistory::whereIn('employee_id', $allEmployeeIds)
                ->where('change_type', 'work_return')
                ->orderBy('change_date', 'desc')
                ->orderBy('id', 'desc')
                ->get()
                ->groupBy('employee_id')
                ->map(fn($group) => $group->first()->change_date);
        }

        // ============================================================
        // فلترة المستبعدين لكل تبويب
        // ============================================================

        // التبويب الأول
        $fullExcludedByLeave = 0;
        $fullExcludedByHireDate = 0;
        $fullExcludedByHasAlert = 0;
        $fullExcludedByReturnDate = 0;

        $fullEligibleEmployees = $fullEmployees->filter(function ($employee) use (
            $date,
            &$fullExcludedByLeave,
            &$fullExcludedByHireDate,
            &$fullExcludedByHasAlert,
            &$fullExcludedByReturnDate,
            $fullAlertRecords,
            $returnToWorkMap
        ) {
            $returnDate = $returnToWorkMap->get($employee->id);
            if ($returnDate && Carbon::parse($returnDate)->gt($date)) {
                $fullExcludedByReturnDate++;
                return false;
            }

            if (Carbon::parse($employee->hire_date)->gt($date)) {
                $fullExcludedByHireDate++;
                return false;
            }

            if ($fullAlertRecords->has($employee->id)) {
                $fullExcludedByHasAlert++;
                return false;
            }

            $hasApprovedLeave = $employee->leaveRequests()
                ->where('start_date', '<=', $date)
                ->where('end_date', '>=', $date)
                ->where('status', 'approved')
                ->exists();

            if ($hasApprovedLeave) {
                $fullExcludedByLeave++;
                return false;
            }

            return true;
        });

        // التبويب الثاني
        $checkOutExcludedByLeave = 0;
        $checkOutExcludedByHireDate = 0;
        $checkOutExcludedByHasAlert = 0;
        $checkOutExcludedByReturnDate = 0;

        $checkOutEligibleEmployees = $checkOutEmployees->filter(function ($employee) use (
            $date,
            &$checkOutExcludedByLeave,
            &$checkOutExcludedByHireDate,
            &$checkOutExcludedByHasAlert,
            &$checkOutExcludedByReturnDate,
            $checkOutAlertRecords,
            $returnToWorkMap
        ) {
            $returnDate = $returnToWorkMap->get($employee->id);
            if ($returnDate && Carbon::parse($returnDate)->gt($date)) {
                $checkOutExcludedByReturnDate++;
                return false;
            }

            if (Carbon::parse($employee->hire_date)->gt($date)) {
                $checkOutExcludedByHireDate++;
                return false;
            }

            if ($checkOutAlertRecords->has($employee->id)) {
                $checkOutExcludedByHasAlert++;
                return false;
            }

            $hasApprovedLeave = $employee->leaveRequests()
                ->where('start_date', '<=', $date)
                ->where('end_date', '>=', $date)
                ->where('status', 'approved')
                ->exists();

            if ($hasApprovedLeave) {
                $checkOutExcludedByLeave++;
                return false;
            }

            return true;
        });

        // التبويب الثالث
        $checkInExcludedByLeave = 0;
        $checkInExcludedByHireDate = 0;
        $checkInExcludedByHasAlert = 0;
        $checkInExcludedByReturnDate = 0;

        $checkInEligibleEmployees = $checkInEmployees->filter(function ($employee) use (
            $date,
            &$checkInExcludedByLeave,
            &$checkInExcludedByHireDate,
            &$checkInExcludedByHasAlert,
            &$checkInExcludedByReturnDate,
            $checkInAlertRecords,
            $returnToWorkMap
        ) {
            $returnDate = $returnToWorkMap->get($employee->id);
            if ($returnDate && Carbon::parse($returnDate)->gt($date)) {
                $checkInExcludedByReturnDate++;
                return false;
            }

            if (Carbon::parse($employee->hire_date)->gt($date)) {
                $checkInExcludedByHireDate++;
                return false;
            }

            if ($checkInAlertRecords->has($employee->id)) {
                $checkInExcludedByHasAlert++;
                return false;
            }

            $hasApprovedLeave = $employee->leaveRequests()
                ->where('start_date', '<=', $date)
                ->where('end_date', '>=', $date)
                ->where('status', 'approved')
                ->exists();

            if ($hasApprovedLeave) {
                $checkInExcludedByLeave++;
                return false;
            }

            return true;
        });

        // ===== التحقق من الإجازات =====
        $isHoliday = $this->isHoliday($parsedDate);
        $holidayDetails = null;
        if ($isHoliday) {
            $weeklyHoliday = \App\Models\Setting::where('key', 'weekly_holiday')->first()->value ?? 'Friday';
            if ($parsedDate->isDayOfWeek(strtolower($weeklyHoliday))) {
                $holidayDetails = ['type' => 'أجازة أسبوعية', 'name' => $weeklyHoliday];
            } else {
                $holiday = \App\Models\Holiday::where('date', $parsedDate->toDateString())->first();
                $holidayDetails = ['type' => 'أجازة رسمية', 'name' => $holiday->name ?? 'أجازة رسمية'];
            }
        }

        return view('daily_movement_alerts.create', compact(
            'fullEligibleEmployees',
            'fullExcludedByLeave',
            'fullExcludedByHireDate',
            'fullExcludedByHasAlert',
            'fullExcludedByReturnDate',
            'checkOutEligibleEmployees',
            'checkOutExcludedByLeave',
            'checkOutExcludedByHireDate',
            'checkOutExcludedByHasAlert',
            'checkOutExcludedByReturnDate',
            'checkInEligibleEmployees',
            'checkInExcludedByLeave',
            'checkInExcludedByHireDate',
            'checkInExcludedByHasAlert',
            'checkInExcludedByReturnDate',
            'date',
            'isHoliday',
            'holidayDetails',
            'projects',
            'selectedProject',
            'selectedDepartment',
            'departments'
        ));
    }

    /**
     * تخزين التنبيهات
     */
    public function store(Request $request)
    {
        $this->authorizeDailyAlertAction('create');

        $user = Auth::user();
        $projectIds = $user->accessibleProjectIds();

        $validated = $request->validate([
            'date' => 'required|date',
            'alert_type' => 'required|in:full,check_out,check_in',
            'employees_data' => 'required|array',
            'employees_data.*.id' => 'exists:employees,id',
            'employees_data.*.status' => 'required|string',
            'employees_data.*.check_in' => 'nullable',
            'employees_data.*.check_out' => 'nullable',
            'employees_data.*.notes' => 'nullable|string',
        ]);

        $date = Carbon::parse($validated['date']);
        $alertType = $validated['alert_type'];
        $employeesData = $validated['employees_data'];

        $countSaved = 0;
        $errors = [];

        foreach ($employeesData as $item) {
            $employee = Employee::whereIn('project_id', $projectIds)
                 ->whereIn('employee_type', ['normal', 'excluded'])
                ->find($item['id']);

            if (!$employee) {
                $errors[] = "الموظف غير موجود.";
                continue;
            }

            $lastReturn = EmployeeHistory::where('employee_id', $employee->id)
                ->where('change_type', 'work_return')
                ->orderBy('change_date', 'desc')
                ->orderBy('id', 'desc')
                ->first();

            if ($lastReturn && $date->lt(Carbon::parse($lastReturn->change_date))) {
                $errors[] = "لا يمكن تسجيل تنبيه لـ {$employee->name} لأن التاريخ قبل تاريخ العودة للعمل.";
                continue;
            }

            if ($employee->hire_date && $date->lt(Carbon::parse($employee->hire_date))) {
                $errors[] = "لا يمكن تسجيل تنبيه لـ {$employee->name} لأن التاريخ قبل تاريخ التعيين.";
                continue;
            }

            // ===== التحقق من السبب (إجباري ما عدا الغياب) =====
            $status = $item['status'];
            $notes = isset($item['notes']) ? trim($item['notes']) : '';

            if ($status !== 'absent' && $notes === '') {
                $errors[] = "سبب الإدخال مطلوب لـ {$employee->name}.";
                continue;
            }

            $exists = DailyMovementAlert::where('employee_id', $employee->id)
                ->whereDate('alert_date', $date)
                ->where('alert_type', $alertType)
                ->exists();

            if ($exists) {
                $errors[] = "يوجد تنبيه سابق لـ {$employee->name}.";
                continue;
            }

            $alertData = [
                'employee_id' => $employee->id,
                'project_id' => $employee->project_id,
                'alert_date' => $date->toDateString(),
                'alert_type' => $alertType,
                'status' => 'pending',
                'created_by' => Auth::id(),
            ];

            if ($alertType === 'full') {
                $alertData['full_status'] = $item['status'];
                $alertData['full_check_in'] = $item['check_in'] ?? null;
                $alertData['full_check_out'] = $item['check_out'] ?? null;
                $alertData['full_notes'] = $notes ?: null;
            } elseif ($alertType === 'check_out') {
                $alertData['check_out_status'] = $item['status'];
                $alertData['check_out_time'] = $item['check_out'] ?? null;
                $alertData['check_out_notes'] = $notes ?: null;
            } elseif ($alertType === 'check_in') {
                $alertData['check_in_status'] = $item['status'];
                $alertData['check_in_time'] = $item['check_in'] ?? null;
                $alertData['check_in_notes'] = $notes ?: null;
            }

            DailyMovementAlert::create($alertData);
            $countSaved++;
        }

        $message = "تم تسجيل $countSaved تنبيه بنجاح.";
        if (!empty($errors)) {
            $message .= " الأخطاء: " . implode('، ', $errors);
        }

        return response()->json([
            'success' => true,
            'count' => $countSaved,
            'errors' => $errors,
            'message' => $message
        ]);
    }

    /**
     * عرض قائمة التنبيهات (تقرير مجمع)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $projectIds = $user->accessibleProjectIds();

        $selectedMonth = $request->month ?? date('Y-m');
        $selectedProject = $request->project_id;

        $query = DailyMovementAlert::with(['employee', 'project', 'creator', 'reader'])
            ->whereIn('project_id', $projectIds)
            ->whereYear('alert_date', substr($selectedMonth, 0, 4))
            ->whereMonth('alert_date', substr($selectedMonth, 5, 2));

        $canViewAll = $user->can('مراجعة التنبيهات');

        if (!$canViewAll) {
            $query->where('created_by', Auth::id());
        }

        if ($selectedProject && in_array((int) $selectedProject, $projectIds, true)) {
            $query->where('project_id', (int) $selectedProject);
        }

        if ($request->filter === 'unread') {
            $query->where('status', 'pending');
        }

        if ($request->filter === 'read') {
            $query->where('status', 'read');
        }

        $alerts = $query->orderBy('alert_date', 'desc')
            ->orderBy('project_id')
            ->get()
            ->groupBy(function ($item) {
                return $item->alert_date . '|' . $item->project_id;
            });

        $reports = [];
        foreach ($alerts as $key => $group) {
            $parts = explode('|', $key);
            $date = $parts[0];
            $projectId = $parts[1];

            $project = Project::find($projectId);

            $fullEmployees = $group->where('alert_type', 'full')->pluck('employee_id')->unique()->count();
            $checkOutEmployees = $group->where('alert_type', 'check_out')->pluck('employee_id')->unique()->count();
            $checkInEmployees = $group->where('alert_type', 'check_in')->pluck('employee_id')->unique()->count();

            $allEmployeeIds = $group->pluck('employee_id')->unique();

            $report = [
                'date' => $date,
                'project_id' => $projectId,
                'project_name' => $project ? $project->name : '-',
                'full_count' => $fullEmployees,
                'check_out_count' => $checkOutEmployees,
                'check_in_count' => $checkInEmployees,
                'total_employees' => $allEmployeeIds->count(),
                'status' => $group->where('status', 'pending')->count() > 0 ? 'pending' : 'read',
                'created_by' => $group->first()->created_by,
                'creator' => $group->first()->creator,
                'alerts' => $group,
            ];

            $reports[] = $report;
        }

        $totalReports = count($reports);
        $unreadReports = collect($reports)->where('status', 'pending')->count();

        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();

        $availableMonths = DailyMovementAlert::whereIn('project_id', $projectIds)
            ->selectRaw('DATE_FORMAT(alert_date, "%Y-%m") as month')
            ->distinct()
            ->orderBy('month', 'desc')
            ->pluck('month')
            ->toArray();

        if (!in_array(date('Y-m'), $availableMonths)) {
            array_unshift($availableMonths, date('Y-m'));
        }

        $employees = Employee::whereIn('project_id', $projectIds)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('daily_movement_alerts.index', compact(
            'reports',
            'projects',
            'employees',
            'unreadReports',
            'totalReports',
            'selectedMonth',
            'availableMonths',
            'canViewAll',
            'selectedProject'
        ));
    }

    /**
     * ✅ صفحة عرض وطباعة التنبيهات المحفوظة
     * تدعم وضعين:
     *   - daily: عرض تنبيهات يوم محدد
     *   - employee_history: سجل موظف كامل بكل تواريخه
     */
    public function showSavedAlerts(Request $request)
    {
        $user = Auth::user();
        $projectIds = $user->accessibleProjectIds();

        $date = $request->query('date');
        $projectId = $request->query('project_id');
        $departmentId = $request->query('department_id');
        $employeeId = $request->query('employee_id');
        $mode = $request->query('mode', 'daily');

        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
        $departments = collect();
        $employees = collect();
        $alerts = collect();
        $selectedEmployee = null;
        $employeeHistory = collect();

        // ✅ القيم الافتراضية للتواريخ (أول الشهر الحالي → اليوم)
        $defaultFromDate = $request->query('from_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $defaultToDate = $request->query('to_date', Carbon::now()->format('Y-m-d'));

        if ($projectId && !in_array((int) $projectId, $projectIds, true)) {
            $projectId = null;
        }

        if ($projectId) {
            $departments = Department::whereHas('employees', function ($q) use ($projectId) {
                $q->where('project_id', $projectId);
            })->get();

            $employeesQuery = Employee::where('project_id', $projectId);
            if ($departmentId) {
                $employeesQuery->where('department_id', $departmentId);
            }
            $employees = $employeesQuery->orderBy('name')->get();
        }

        // ============================================================
        // وضع 1: عرض تنبيهات يوم محدد
        // ============================================================
        if ($mode === 'daily' && $date && $projectId && in_array((int) $projectId, $projectIds, true)) {
            $query = DailyMovementAlert::with(['employee.department', 'project'])
                ->whereDate('alert_date', $date)
                ->where('project_id', $projectId);

            if ($departmentId) {
                $query->whereHas('employee', fn($q) => $q->where('department_id', $departmentId));
            }

            $alerts = $query->orderBy('id')->get();
        }

        // ============================================================
        // ✅ وضع 2: سجل موظف كامل (كل تواريخه)
        // ============================================================
        if ($mode === 'employee_history' && $employeeId && $projectId) {
            $selectedEmployee = Employee::with('department', 'project')->find($employeeId);

            if ($selectedEmployee && in_array((int) $selectedEmployee->project_id, $projectIds, true)) {
                $query = DailyMovementAlert::with(['employee.department', 'project'])
                    ->where('employee_id', $employeeId);

                if ($defaultFromDate) {
                    $query->whereDate('alert_date', '>=', $defaultFromDate);
                }
                if ($defaultToDate) {
                    $query->whereDate('alert_date', '<=', $defaultToDate);
                }

                $employeeHistory = $query
                    ->orderBy('alert_date', 'desc')
                    ->orderBy('id', 'desc')
                    ->get();
            }
        }

        return view('daily_movement_alerts.saved_alerts', compact(
            'date',
            'projectId',
            'departmentId',
            'employeeId',
            'mode',
            'projects',
            'departments',
            'employees',
            'alerts',
            'selectedEmployee',
            'employeeHistory',
            'defaultFromDate',
            'defaultToDate'
        ));
    }

    /**
     * طباعة تقرير مجمع لليوم
     */
    public function print(Request $request, $date = null, $projectId = null)
    {
        $this->authorizeDailyAlertAction('print');

        $user = Auth::user();
        $projectIds = $user->accessibleProjectIds();

        if (!$date) {
            $date = $request->query('date', now()->format('Y-m-d'));
        }

        if (!$projectId) {
            $projectId = $request->query('project_id', $projectIds[0] ?? null);
        }

        if (!$projectId || !in_array((int) $projectId, $projectIds, true)) {
            abort(403, 'غير مصرح لك');
        }

        $alerts = DailyMovementAlert::with(['employee', 'project', 'creator', 'reader'])
            ->whereDate('alert_date', $date)
            ->where('project_id', $projectId)
            ->get();

        $canViewAll = $user->can('مراجعة التنبيهات');

        foreach ($alerts as $alert) {
            if ($canViewAll && $alert->created_by != Auth::id()) {
                if ($alert->status === 'pending') {
                    $alert->update([
                        'status' => 'read',
                        'read_by' => Auth::id(),
                        'read_at' => now(),
                    ]);
                }
            }
        }

        $fullAlerts = $alerts->where('alert_type', 'full');
        $checkOutAlerts = $alerts->where('alert_type', 'check_out');
        $checkInAlerts = $alerts->where('alert_type', 'check_in');

        $project = Project::find($projectId);

        return view('daily_movement_alerts.print', compact(
            'alerts',
            'fullAlerts',
            'checkOutAlerts',
            'checkInAlerts',
            'date',
            'project',
            'projectId'
        ));
    }

    /**
     * طباعة تنبيه واحد
     */
    public function printSingle(DailyMovementAlert $alert)
    {
        $this->authorizeDailyAlertAction('print');

        $user = Auth::user();
        $projectIds = $user->accessibleProjectIds();

        if (!in_array((int) $alert->project_id, $projectIds, true)) {
            abort(403, 'غير مصرح لك');
        }

        $canViewAll = $user->can('مراجعة التنبيهات');

        if ($canViewAll && $alert->created_by != Auth::id()) {
            if ($alert->status === 'pending') {
                $alert->update([
                    'status' => 'read',
                    'read_by' => Auth::id(),
                    'read_at' => now(),
                ]);
            }
        }

        $alert->load(['employee', 'project', 'creator', 'reader']);
        return view('daily_movement_alerts.print_single', compact('alert'));
    }

    /**
     * تحديث حالة التنبيه إلى مقروء
     */
    public function markAsRead(DailyMovementAlert $alert)
    {
        $user = Auth::user();
        $projectIds = $user->accessibleProjectIds();

        if (!in_array((int) $alert->project_id, $projectIds, true)) {
            abort(403, 'غير مصرح لك');
        }

        if (!$user->can('مراجعة التنبيهات')) {
            abort(403, 'غير مصرح لك');
        }

        if ($alert->created_by == Auth::id()) {
            return redirect()->route('daily-movement-alerts.index')
                ->with('error', '⚠️ لا يمكنك تغيير حالة التنبيه الذي قمت بإنشائه');
        }

        if ($alert->status === 'pending') {
            $alert->update([
                'status' => 'read',
                'read_by' => Auth::id(),
                'read_at' => now(),
            ]);
        }

        return redirect()->route('daily-movement-alerts.index')
            ->with('success', '✅ تم تحديث حالة التنبيه إلى مقروء');
    }

    /**
     * حذف تنبيه
     */
    public function destroy(DailyMovementAlert $alert)
    {
        $this->authorizeDailyAlertAction('delete');

        if ($alert->status === 'read') {
            return response()->json([
                'success' => false,
                'message' => '⚠️ لا يمكن حذف تنبيه تمت قراءته'
            ], 400);
        }

        if ($alert->created_by != Auth::id() && !Auth::user()->can('مراجعة التنبيهات')) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ غير مصرح لك بحذف هذا التنبيه'
            ], 403);
        }

        $alert->delete();

        return response()->json([
            'success' => true,
            'message' => '✅ تم حذف التنبيه بنجاح'
        ]);
    }

    /**
     * التحقق من الإجازات
     */
    private function isHoliday(Carbon $date)
    {
        $weeklyHoliday = \App\Models\Setting::where('key', 'weekly_holiday')->first()->value ?? 'Friday';
        $isWeeklyHoliday = $date->isDayOfWeek(strtolower($weeklyHoliday));
        $isOfficialHoliday = \App\Models\Holiday::where('date', $date->toDateString())->exists();
        return $isWeeklyHoliday || $isOfficialHoliday;
    }

    private function authorizeDailyAlertAction(string $action): void
    {
        $ability = HrmsPermission::actionPermissionName('تنبيهات الحركة اليومية', $action);
        $user = Auth::user();

        if (!$user || !$user->can($ability)) {
            abort(403, 'غير مصرح لك');
        }
    }
}