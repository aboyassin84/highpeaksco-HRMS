<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Attendance;
use App\Models\Holiday;
use App\Models\Setting;
use App\Models\LeavePass; 
use App\Models\LeaveRequest;
use App\Models\EmployeeHistory;
use App\Models\JobApplication;
use App\Services\ApprovalLockService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    protected $approvalLockService;
    protected $monthLockCache = [];

    public function __construct(ApprovalLockService $approvalLockService)
    {
        $this->approvalLockService = $approvalLockService;
    }

    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        // استرجاع الفلتر من الطلب أو من الميموري
        $filter = request()->get('department_filter', session('dashboard_department_filter', 'all'));
        
        // حفظ اختيار الفلتر في الميموري
        session(['dashboard_department_filter' => $filter]);

        $canViewAlerts = $user->can('التنبيهات');
        $canViewJobApplications = $user->can('طلبات التوظيف');
        $canViewLeavePasses = $user->can('إذن انصراف');
        $canManagePenaltySettings = $user->can('قواعد الجزاءات');
        $emptyStats = $this->emptyDashboardStatistics();

        $viewData = [
            'alerts' => collect([]),
            'checkInOnlyAlerts' => collect([]),
            'checkOutOnlyAlerts' => collect([]),
            'pendingLeavePassesCount' => 0,
            'selectedFilter' => $filter,
            'pendingHiresCount' => 0,
            'pendingHiresByProject' => collect([]),
            'projects' => [],
            'consecutiveAlertCount' => 0,
            'alertStatistics' => $emptyStats,
            'checkInOnlyStatistics' => $emptyStats,
            'checkOutOnlyStatistics' => $emptyStats,
            'currentMonthName' => $this->formatDashboardMonth(Carbon::now()->format('Y-m')),
            'lastMonthName' => $this->formatDashboardMonth(Carbon::now()->subMonthNoOverflow()->format('Y-m')),
            'latePenaltiesEnabled' => true,
            'canViewAlerts' => $canViewAlerts,
            'canViewJobApplications' => $canViewJobApplications,
            'canViewLeavePasses' => $canViewLeavePasses,
            'canManagePenaltySettings' => $canManagePenaltySettings,
        ];
        
        if (empty($projectIds)) {
            return view('dashboard', $viewData);
        }

        if ($canViewJobApplications) {
            $pendingHiresData = $this->getPendingHiresData($projectIds);
            $viewData['pendingHiresCount'] = $pendingHiresData['total'];
            $viewData['pendingHiresByProject'] = $pendingHiresData['by_project'];
        }

        if (!$canViewAlerts) {
            return view('dashboard', $viewData);
        }

        // استرجاع الموظفين المرتبطين بالمشاريع مع قسمهم (مع الفلترة)
        $employeesQuery = Employee::whereIn('project_id', $projectIds)
            ->with(['department'])
            ->select(['id', 'name', 'project_id', 'hire_date', 'is_active', 'department_id', 'photo', 'work_end_date', 'employee_type']);

        // تطبيق الفلتر على الموظفين
        $employees = $this->applyDepartmentFilterToEmployees($employeesQuery, $filter)->get();
        $employeeIds = $employees->pluck('id');

        $pendingLeavePassesCount = 0;
        if ($canViewLeavePasses) {
            $pendingLeavePassesQuery = LeavePass::whereIn('project_id', $projectIds)
                ->whereNull('is_committed');

            if ($filter !== 'all') {
                $pendingLeavePassesQuery = $this->filterLeavePassesByDepartment($pendingLeavePassesQuery, $filter, $employees);
            }

            $pendingLeavePassesCount = $pendingLeavePassesQuery->count();
        }
            
        // نافذة التنبيهات: الشهر السابق والشهر الحالي فقط، ومثبتة كنص حتى لا ينسحب التاريخ إلى مايو
        $currentDate = Carbon::today()->startOfDay();
        $startOfLastMonth = Carbon::today()->subMonthNoOverflow()->startOfMonth();
        $windowStart = $startOfLastMonth->toDateString();
        $windowEnd = $currentDate->toDateString();
        $monthYear = $startOfLastMonth->format('Y-m');

        // استرجاع أيام الإجازات الرسمية
        $holidays = Holiday::whereBetween('date', [$startOfLastMonth, $currentDate])
            ->pluck('date')
            ->map(fn($date) => Carbon::parse($date)->format('Y-m-d'))
            ->toArray();

        // استرجاع يوم الإجازة الأسبوعية
        $weeklyHoliday = Setting::getWeeklyHoliday() ?? 'Friday';

        // استرجاع طلبات الإجازات المعتمدة
        $leaveRequests = LeaveRequest::where('status', 'approved')
            ->whereIn('employee_id', $employeeIds)
            ->where(function ($query) use ($currentDate, $startOfLastMonth) {
                $query->whereBetween('start_date', [$startOfLastMonth, $currentDate])
                    ->orWhereBetween('end_date', [$startOfLastMonth, $currentDate])
                    ->orWhere(function ($q) use ($startOfLastMonth, $currentDate) {
                        $q->where('start_date', '<=', $startOfLastMonth)
                            ->where('end_date', '>=', $currentDate);
                    });
            })
            ->get()
            ->groupBy('employee_id')
            ->map(function ($requests) {
                $leaveDays = [];
                foreach ($requests as $request) {
                    $start = Carbon::parse($request->start_date)->startOfDay();
                    $end = Carbon::parse($request->end_date)->startOfDay();
                    for ($date = $start; $date->lte($end); $date->addDay()) {
                        $leaveDays[] = $date->format('Y-m-d');
                    }
                }
                return collect($leaveDays)->unique()->toArray();
            });

        // استرجاع سجلات الحضور من بداية الشهر السابق
        $attendances = Attendance::whereIn('employee_id', $employeeIds)
            ->whereBetween('date', [$startOfLastMonth, $currentDate])
            ->get(['employee_id', 'date'])
            ->groupBy('employee_id')
            ->map(function ($group) {
                $set = [];
                foreach ($group as $row) {
                    $set[Carbon::parse($row->date)->format('Y-m-d')] = true;
                }
                return $set;
            });

        // استرجاع المشاريع للعرض فقط
        $projects = \App\Models\Project::whereIn('id', $projectIds)
            ->pluck('name', 'id')
            ->toArray();

        // جلب جميع سجلات العودة للعمل دفعة واحدة (تحسين الأداء)
        $returnToWorkRecords = EmployeeHistory::where('change_type', 'work_return')
            ->whereIn('employee_id', $employeeIds)
            ->orderBy('change_date', 'desc')
            ->get()
            ->groupBy('employee_id')
            ->map(function ($records) {
                return $records->first(); // نأخذ آخر عودة (الأحدث)
            });

        // ✅ جلب أيام المهام الخارجية دفعة واحدة
        $onMissionDays = Attendance::where('status', 'on_mission')
            ->whereIn('employee_id', $employeeIds)
            ->whereBetween('date', [$startOfLastMonth, $currentDate])
            ->get(['employee_id', 'date'])
            ->groupBy('employee_id')
            ->map(function ($group) {
                $set = [];
                foreach ($group as $row) {
                    $set[Carbon::parse($row->date)->format('Y-m-d')] = true;
                }
                return $set;
            });

        // إنشاء تنبيهات لأيام الحضور/الانصراف المفقودة (مع استبعاد on_mission)
        $alerts = [];
        foreach ($employees as $employee) {
            // 🔥 تحديد تاريخ البداية: نبحث عن آخر عودة للعمل من جدول التغييرات
            $lastReturn = $returnToWorkRecords->get($employee->id);
            
            if ($lastReturn) {
                $startDate = Carbon::parse($lastReturn->change_date)->startOfDay();
            } else {
                // لم يتم إعادة الموظف للعمل من قبل، نستخدم تاريخ التوظيف
                $startDate = $employee->hire_date && Carbon::parse($employee->hire_date)->isAfter($startOfLastMonth)
                    ? Carbon::parse($employee->hire_date)->startOfDay()
                    : $startOfLastMonth->copy();
            }

            if ($employee->hire_date) {
                $hireDate = Carbon::parse($employee->hire_date)->startOfDay();
                if ($hireDate->greaterThan($startDate)) {
                    $startDate = $hireDate;
                }
            }

            // تاريخ العودة أو التعيين الأقدم لا يسحب التنبيه قبل بداية الشهر السابق
            if ($startDate->toDateString() < $windowStart) {
                $startDate = Carbon::parse($windowStart)->startOfDay();
            }

            $endDate = $currentDate;

            // معالجة الموظف غير النشط
            if (!$employee->is_active) {
                // إذا لم يكن لديه تاريخ انتهاء عمل، نتجاوزه
                if (empty($employee->work_end_date)) {
                    continue;
                }
                
                $workEndDate = Carbon::parse($employee->work_end_date);
                
                // إذا كان تاريخ انتهاء العمل قبل بداية الشهر السابق، نتجاوزه
                if ($workEndDate->lessThan($startOfLastMonth)) {
                    continue;
                }
                
                // تعيين نهاية الفحص إلى تاريخ انتهاء العمل
                $endDate = $workEndDate->copy();
                if ($endDate->greaterThan($currentDate)) {
                    $endDate = $currentDate;
                }
            }

            // 🔥 التحقق من صحة التواريخ: إذا كان تاريخ البداية بعد تاريخ النهاية، نتجاوز هذا الموظف
            if ($endDate->lessThan($startDate)) {
                continue;
            }

            $employeeLeaveDays = array_flip($leaveRequests->get($employee->id, []));
            $employeeOnMissionDays = $onMissionDays->get($employee->id, []);
            $employeeAttendance = $attendances->get($employee->id, []);

            $workDays = [];
            for ($date = $startDate->copy(); $date->lessThanOrEqualTo($endDate); $date->addDay()) {
                $dateString = $date->format('Y-m-d');
                if ($dateString < $windowStart || $dateString > $windowEnd) {
                    continue;
                }
                $dayName = $date->englishDayOfWeek;

                if ($dayName !== $weeklyHoliday && !in_array($dateString, $holidays, true) && !isset($employeeLeaveDays[$dateString])) {
                    $workDays[] = $dateString;
                }
            }

            foreach ($workDays as $workDay) {
                // ✅ التحقق: لا يوجد حضور AND ليس مهمة بالخارج
                $hasAttendance = isset($employeeAttendance[$workDay]);
                $isOnMission = isset($employeeOnMissionDays[$workDay]);
                
                if (!$hasAttendance && !$isOnMission) {
                    $alerts[] = [
                        'project_id' => $employee->project_id ?? 'unknown',
                        'project_name' => $projects[$employee->project_id] ?? 'مشروع غير معروف',
                        'department_name' => $employee->department->name ?? 'غير محدد',
                        'employee_id' => $employee->id,
                        'employee_name' => $employee->name,
                        'employee_photo' => $employee->photo, 
                        'date' => $workDay,
                        'formatted_date' => $this->formatDashboardDay($workDay),
                        'is_active' => $employee->is_active,
                        'work_end_date' => $employee->work_end_date,
                        'employee_type' => $employee->employee_type,
                    ];
                }
            }
        }

        $alerts = array_values(array_filter($alerts, function ($alert) use ($windowStart, $windowEnd) {
            $day = Carbon::parse($alert['date'])->toDateString();

            return $day >= $windowStart && $day <= $windowEnd;
        }));

        // ===== فلترة التنبيهات حسب الأشهر المعتمدة =====
        $filteredAlerts = [];
        $lockedAlertsCount = 0;

        foreach ($alerts as $alert) {
            $projectId = $alert['project_id'];
            $alertMonth = Carbon::parse($alert['date'])->format('Y-m');

            if (!$this->isDashboardMonthLocked($projectId, $alertMonth)) {
                $filteredAlerts[] = $alert;
            } else {
                $lockedAlertsCount++;
            }
        }

        $alerts = $filteredAlerts;
        // =============================================

        // تطبيق الفلتر على التنبيهات بعد إنشائها
        $alerts = collect($alerts);
        if ($filter !== 'all') {
            $alerts = $this->filterAlertsByDepartment($alerts, $filter);
        }
        
        $alerts = $alerts->groupBy('project_id')->map(function ($projectAlerts) {
            return $projectAlerts->groupBy('employee_id');
        });

        // استرجاع تنبيهات الحضور بدون انصراف (مع دعم الموظفين غير النشطين واستبعاد on_mission)
        $checkInOnlyAlerts = $this->getEmployeesWithCheckInOnly($currentDate, $filter, $employees);
        
        // استرجاع تنبيهات الانصراف بدون حضور (مع دعم الموظفين غير النشطين واستبعاد on_mission)
        $checkOutOnlyAlerts = $this->getEmployeesWithCheckOutOnly($currentDate, $filter, $employees);
        
        // === تنبيه الغيابات المتكررة أو المتقطعة (الشهر الحالي) ===
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();

        $absencesQuery = Attendance::with(['employee.department'])
            ->whereIn('employee_id', $employeeIds)
            ->where('status', 'absent')
            ->whereBetween('date', [$startDate, $endDate]);

        $absences = $absencesQuery
            ->orderBy('employee_id')
            ->orderBy('date')
            ->get();

        $absencesByEmployee = $absences->groupBy('employee_id');
        $consecutiveOrExcessiveEmployees = collect();

        foreach ($absencesByEmployee as $employeeId => $employeeAbsences) {
            $dates = $employeeAbsences->pluck('date')->map(fn($d) => Carbon::parse($d)->format('Y-m-d'))->sort()->values();
            $totalAbsences = $dates->count();

            // تحقق من وجود غيابات متتالية ≥ 3
            $hasConsecutive = false;
            for ($i = 0; $i <= $dates->count() - 3; $i++) {
                $d1 = Carbon::parse($dates[$i]);
                $d2 = Carbon::parse($dates[$i + 1]);
                $d3 = Carbon::parse($dates[$i + 2]);
                if ($d2->eq($d1->addDay()) && $d3->eq($d2->addDay())) {
                    $hasConsecutive = true;
                    break;
                }
            }

            // إذا كان لديه غيابات متتالية ≥ 3 أو غيابات كلية > 3
            if ($hasConsecutive || $totalAbsences > 3) {
                $consecutiveOrExcessiveEmployees->push($employeeId);
            }
        }

        $consecutiveAlertCount = $consecutiveOrExcessiveEmployees->count();

        // حساب الإحصائيات لكل قسم
        $alertStatistics = $this->calculateAlertStatistics($alerts);
        $checkInOnlyStatistics = $this->calculateCheckInOnlyStatistics($checkInOnlyAlerts);
        $checkOutOnlyStatistics = $this->calculateCheckOutOnlyStatistics($checkOutOnlyAlerts);

        $viewData['alerts'] = $alerts;
        $viewData['checkInOnlyAlerts'] = $checkInOnlyAlerts;
        $viewData['checkOutOnlyAlerts'] = $checkOutOnlyAlerts;
        $viewData['pendingLeavePassesCount'] = $pendingLeavePassesCount;
        $viewData['projects'] = $projects;
        $viewData['consecutiveAlertCount'] = $consecutiveAlertCount;
        $viewData['alertStatistics'] = $alertStatistics;
        $viewData['checkInOnlyStatistics'] = $checkInOnlyStatistics;
        $viewData['checkOutOnlyStatistics'] = $checkOutOnlyStatistics;
        $viewData['latePenaltiesEnabled'] = Setting::isLatePenaltiesEnabled();

        return view('dashboard', $viewData);
    }

    /**
     * جلب بيانات الموظفين في مرحلة "تم استلام المستندات" (في انتظار التعيين)
     */
    protected function getPendingHiresData($projectIds)
    {
        $pendingApplications = JobApplication::with(['department', 'project', 'shift'])
            ->where('status', 'تم استلام المستندات')
            ->whereIn('project_id', $projectIds)
            ->get();

        $total = $pendingApplications->count();
        
        $byProject = $pendingApplications->groupBy('project_id')->map(function ($items) {
            return [
                'count' => $items->count(),
                'project_name' => $items->first()->project->name ?? 'مشروع غير معروف',
                'applications' => $items->map(function ($app) {
                    return [
                        'id' => $app->id,
                        'full_name' => $app->full_name,
                        'department_name' => $app->department->name ?? 'غير محدد',
                        'hire_date' => $app->hire_date ? Carbon::parse($app->hire_date)->format('d/m/Y') : 'غير محدد',
                        'shift_name' => $app->shift->name ?? 'غير محدد',
                    ];
                })
            ];
        });

        return [
            'total' => $total,
            'by_project' => $byProject
        ];
    }

/**
 * استرجاع الموظفين الذين سجلوا حضورًا بدون انصراف من الشهر السابق
 * مع دعم الموظفين غير النشطين واستبعاد on_mission
 * ✅ مع استبعاد الموظفين المستثنيين (excluded)
 */
protected function getEmployeesWithCheckInOnly(Carbon $currentDate, $filter = 'all', $employees = null)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    if (empty($projectIds)) {
        return collect([]);
    }
    
    // إذا لم يتم تمرير الموظفين، استرجعهم مع استبعاد المستثنيين
    if ($employees === null) {
        $employees = Employee::whereIn('project_id', $projectIds)
            ->where('employee_type', '!=', 'excluded')
            ->with(['department'])
            ->select(['id', 'name', 'project_id', 'department_id', 'is_active', 'hire_date', 'photo', 'work_end_date', 'employee_type'])
            ->get();
    }
    
    // ✅ فلترة الموظفين: استبعاد المستثنيين + تطبيق فلتر القسم
    $filteredEmployees = $employees->filter(function ($employee) use ($filter) {
        // ✅ استبعاد المستثنيين من "حضور بدون انصراف"
        if ($employee->employee_type === 'excluded') {
            return false;
        }
        
        $departmentName = $employee->department->name ?? 'غير محدد';
        
        if ($filter === 'operational_only') {
            return $departmentName === 'القوة التشغيلية و العمالة';
        } elseif ($filter === 'all_except_operational') {
            return $departmentName !== 'القوة التشغيلية و العمالة';
        }
        return true;
    });
    
    if ($filteredEmployees->isEmpty()) {
        return collect([]);
    }
    
    // استرجاع المشاريع للعرض فقط
    $projects = \App\Models\Project::whereIn('id', $projectIds)
        ->pluck('name', 'id')
        ->toArray();

    // استرجاع سجلات الحضور التي تحتوي على check_in ولكن check_out فارغ
    $startOfLastMonth = Carbon::now()->subMonthNoOverflow()->startOfMonth();
    
    $returnToWorkMap = EmployeeHistory::whereIn('employee_id', $filteredEmployees->pluck('id'))
        ->where('change_type', 'work_return')
        ->orderBy('change_date', 'desc')
        ->orderBy('id', 'desc')
        ->get()
        ->groupBy('employee_id')
        ->map(fn ($group) => $group->first()->change_date);

    $checkInOnlyRecords = Attendance::whereNotNull('check_in')
        ->whereNull('check_out')
        ->where('status', '!=', 'on_mission')  // ⬅️ استبعاد مهمة بالخارج
        ->whereBetween('date', [$startOfLastMonth, $currentDate->copy()->subDay()])
        ->whereIn('employee_id', $filteredEmployees->pluck('id'))
        ->with(['employee.department'])
        ->get()
        ->map(function ($record) use ($projects, $filter, $returnToWorkMap) {
            $recordDate = Carbon::parse($record->date)->toDateString();
            $returnDate = $returnToWorkMap->get($record->employee_id);
            if ($returnDate && Carbon::parse($returnDate)->gt($recordDate)) {
                return null;
            }
            if ($record->employee->hire_date && Carbon::parse($record->employee->hire_date)->gt($recordDate)) {
                return null;
            }

            if (Carbon::parse($record->date)->englishDayOfWeek === 'Friday') {
                return null;
            }

            $departmentName = $record->employee->department->name ?? 'غير محدد';
            
            // تطبيق الفلتر على كل سجل
            if ($filter === 'operational_only' && $departmentName !== 'القوة التشغيلية و العمالة') {
                return null;
            }
            if ($filter === 'all_except_operational' && $departmentName === 'القوة التشغيلية و العمالة') {
                return null;
            }
            
            return [
                'employee_id' => $record->employee_id,
                'employee_name' => $record->employee->name,
                'employee_photo' => $record->employee->photo,
                'date' => $record->date,
                'formatted_date' => $this->formatDashboardDay($record->date),
                'check_in' => substr($record->check_in, 0, 5),
                'employee_type' => $record->employee->employee_type,
                'project_id' => $record->employee->project_id ?? 'unknown',
                'project_name' => $projects[$record->employee->project_id] ?? 'مشروع غير معروف',
                'department_name' => $departmentName,
                'is_active' => $record->employee->is_active,
                'work_end_date' => $record->employee->work_end_date,
            ];
        })
        ->filter();

    // ===== فلترة التنبيهات حسب الأشهر المعتمدة =====
    $filteredRecords = [];
    foreach ($checkInOnlyRecords as $record) {
        $projectId = $record['project_id'];
        $recordMonth = Carbon::parse($record['date'])->format('Y-m');

        if (!$this->isDashboardMonthLocked($projectId, $recordMonth)) {
            $filteredRecords[] = $record;
        }
    }
    // =============================================

    // تجميع السجلات حسب project_id ثم employee_id
    return collect($filteredRecords)->groupBy('project_id')->map(function ($projectAlerts) {
        return $projectAlerts->groupBy('employee_id');
    });
}

   /**
 * استرجاع الموظفين الذين سجلوا انصرافًا بدون حضور من الشهر السابق
 * مع دعم الموظفين غير النشطين واستبعاد on_mission
 * ✅ مع استبعاد الموظفين المستثنيين (excluded)
 */
protected function getEmployeesWithCheckOutOnly(Carbon $currentDate, $filter = 'all', $employees = null)
{
    /** @var User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    if (empty($projectIds)) {
        return collect([]);
    }

    // إذا لم يتم تمرير الموظفين، استرجعهم مع استبعاد المستثنيين
    if ($employees === null) {
        $employees = Employee::whereIn('project_id', $projectIds)
            ->where('employee_type', '!=', 'excluded')
            ->with(['department'])
            ->select(['id', 'name', 'project_id', 'department_id', 'is_active', 'photo', 'hire_date', 'work_end_date', 'employee_type'])
            ->get();
    }
    
    // ✅ فلترة الموظفين: استبعاد المستثنيين + تطبيق فلتر القسم
    $filteredEmployees = $employees->filter(function ($employee) use ($filter) {
        // ✅ استبعاد المستثنيين من "انصراف بدون حضور"
        if ($employee->employee_type === 'excluded') {
            return false;
        }
        
        $departmentName = $employee->department->name ?? 'غير محدد';
        
        if ($filter === 'operational_only') {
            return $departmentName === 'القوة التشغيلية و العمالة';
        } elseif ($filter === 'all_except_operational') {
            return $departmentName !== 'القوة التشغيلية و العمالة';
        }
        return true;
    });
    
    if ($filteredEmployees->isEmpty()) {
        return collect([]);
    }
    
    // استرجاع المشاريع للعرض فقط
    $projects = \App\Models\Project::whereIn('id', $projectIds)
        ->pluck('name', 'id')
        ->toArray();

    // استرجاع سجلات الحضور التي تحتوي على check_out ولكن check_in فارغ
    $startOfLastMonth = Carbon::now()->subMonthNoOverflow()->startOfMonth();
    
    $returnToWorkMap = EmployeeHistory::whereIn('employee_id', $filteredEmployees->pluck('id'))
        ->where('change_type', 'work_return')
        ->orderBy('change_date', 'desc')
        ->orderBy('id', 'desc')
        ->get()
        ->groupBy('employee_id')
        ->map(fn ($group) => $group->first()->change_date);

    $checkOutOnlyRecords = Attendance::whereNull('check_in')
        ->whereNotNull('check_out')
        ->where('status', '!=', 'on_mission')  // ⬅️ استبعاد مهمة بالخارج
        ->whereBetween('date', [$startOfLastMonth, $currentDate->copy()->subDay()])
        ->whereIn('employee_id', $filteredEmployees->pluck('id'))
        ->with(['employee.department'])
        ->get()
        ->map(function ($record) use ($projects, $filter, $returnToWorkMap) {
            $recordDate = Carbon::parse($record->date)->toDateString();
            $returnDate = $returnToWorkMap->get($record->employee_id);
            if ($returnDate && Carbon::parse($returnDate)->gt($recordDate)) {
                return null;
            }
            if ($record->employee->hire_date && Carbon::parse($record->employee->hire_date)->gt($recordDate)) {
                return null;
            }

            if (Carbon::parse($record->date)->englishDayOfWeek === 'Friday') {
                return null;
            }

            $departmentName = $record->employee->department->name ?? 'غير محدد';
            
            // تطبيق الفلتر على كل سجل
            if ($filter === 'operational_only' && $departmentName !== 'القوة التشغيلية و العمالة') {
                return null;
            }
            if ($filter === 'all_except_operational' && $departmentName === 'القوة التشغيلية و العمالة') {
                return null;
            }
            
            return [
                'employee_id' => $record->employee_id,
                'employee_name' => $record->employee->name,
                'employee_photo' => $record->employee->photo,
                'date' => $record->date,
                'formatted_date' => $this->formatDashboardDay($record->date),
                'check_out' => substr($record->check_out, 0, 5),
                'employee_type' => $record->employee->employee_type,
                'project_id' => $record->employee->project_id ?? 'unknown',
                'project_name' => $projects[$record->employee->project_id] ?? 'مشروع غير معروف',
                'department_name' => $departmentName,
                'is_active' => $record->employee->is_active,
                'work_end_date' => $record->employee->work_end_date,
            ];
        })
        ->filter();

    // ===== فلترة التنبيهات حسب الأشهر المعتمدة =====
    $filteredRecords = [];
    foreach ($checkOutOnlyRecords as $record) {
        $projectId = $record['project_id'];
        $recordMonth = Carbon::parse($record['date'])->format('Y-m');

        if (!$this->isDashboardMonthLocked($projectId, $recordMonth)) {
            $filteredRecords[] = $record;
        }
    }
    // =============================================

    // تجميع السجلات حسب project_id ثم employee_id
    return collect($filteredRecords)->groupBy('project_id')->map(function ($projectAlerts) {
        return $projectAlerts->groupBy('employee_id');
    });
}
    
    /**
     * حساب إحصائيات التنبيهات لكل قسم
     */
    protected function calculateAlertStatistics(Collection $alerts)
    {
        $currentMonth = Carbon::now()->format('Y-m');
        $lastMonth = Carbon::now()->subMonthNoOverflow()->format('Y-m');
        
        $statistics = $this->emptyDashboardStatistics();
        
        // حساب الإجمالي
        foreach ($alerts as $projectId => $projectAlerts) {
            $projectStats = [
                'current_month' => 0,
                'last_month' => 0,
                'total' => 0,
                'total_records' => 0,
                'inactive_employees' => 0,
            ];
            $inactiveEmployees = [];
            
            foreach ($projectAlerts as $employeeId => $employeeAlerts) {
                $firstAlert = $employeeAlerts->first();
                if (isset($firstAlert['is_active']) && !$firstAlert['is_active']) {
                    $inactiveEmployees[$employeeId] = true;
                }

                foreach ($employeeAlerts as $alert) {
                    $alertMonth = Carbon::parse($alert['date'])->format('Y-m');
                    $statistics['total']['total']++;
                    $statistics['total']['total_records']++;
                    $projectStats['total']++;
                    $projectStats['total_records']++;
                    
                    if ($alertMonth === $currentMonth) {
                        $statistics['total']['current_month']++;
                        $projectStats['current_month']++;
                    } elseif ($alertMonth === $lastMonth) {
                        $statistics['total']['last_month']++;
                        $projectStats['last_month']++;
                    }
                }
            }

            $projectStats['inactive_employees'] = count($inactiveEmployees);
            $statistics['total']['inactive_employees'] += $projectStats['inactive_employees'];
            
            if ($projectStats['total'] > 0) {
                $statistics['by_project'][$projectId] = $projectStats;
            }
        }
        
        return $statistics;
    }

    /**
     * حساب إحصائيات الحضور بدون انصراف
     */
    protected function calculateCheckInOnlyStatistics(Collection $checkInOnlyAlerts)
    {
        return $this->calculateAlertStatistics($checkInOnlyAlerts);
    }

    /**
     * حساب إحصائيات الانصراف بدون حضور
     */
    protected function calculateCheckOutOnlyStatistics(Collection $checkOutOnlyAlerts)
    {
        return $this->calculateAlertStatistics($checkOutOnlyAlerts);
    }
    
    /**
     * تطبيق الفلتر على استعلام الموظفين
     */
    protected function applyDepartmentFilterToEmployees($query, $filter)
    {
        if ($filter === 'all') {
            return $query;
        }
        
        if ($filter === 'operational_only') {
            // القوة التشغيلية و العمالة فقط
            return $query->whereHas('department', function ($q) {
                $q->where('name', 'القوة التشغيلية و العمالة');
            });
        }
        
        if ($filter === 'all_except_operational') {
            // كل الأقسام ماعدا التشغيلية
            return $query->whereHas('department', function ($q) {
                $q->where('name', '!=', 'القوة التشغيلية و العمالة');
            });
        }
        
        return $query;
    }
    
    /**
     * تصفية أذونات الانصراف حسب القسم
     */
    protected function filterLeavePassesByDepartment($query, $filter, $employees)
    {
        // الحصول على موظفي الأقسام المفلترة
        $filteredEmployeeIds = $employees->filter(function ($employee) use ($filter) {
            if ($filter === 'operational_only') {
                return $employee->department && $employee->department->name === 'القوة التشغيلية و العمالة';
            } elseif ($filter === 'all_except_operational') {
                return $employee->department && $employee->department->name !== 'القوة التشغيلية و العمالة';
            }
            return true;
        })->pluck('id')->toArray();
        
        if (empty($filteredEmployeeIds)) {
            return $query->where('id', 0);
        }
        
        // تصفية أذونات الانصراف حسب الموظفين المفلترين
        return $query->whereHas('employee', function ($q) use ($filteredEmployeeIds) {
            $q->whereIn('id', $filteredEmployeeIds);
        });
    }
    
    /**
     * تصفية التنبيهات حسب القسم
     */
    protected function filterAlertsByDepartment($alerts, $filter)
    {
        return $alerts->filter(function ($alert) use ($filter) {
            $departmentName = $alert['department_name'] ?? 'غير محدد';
            
            if ($filter === 'operational_only') {
                return $departmentName === 'القوة التشغيلية و العمالة';
            }
            
            if ($filter === 'all_except_operational') {
                return $departmentName !== 'القوة التشغيلية و العمالة';
            }
            
            return true;
        });
    }

    protected function emptyDashboardStatistics(): array
    {
        return [
            'total' => [
                'current_month' => 0,
                'last_month' => 0,
                'total' => 0,
                'total_records' => 0,
                'inactive_employees' => 0,
            ],
            'by_project' => [],
        ];
    }

    protected function formatDashboardDay($date): string
    {
        $date = Carbon::parse($date)->startOfDay();
        $days = [
            'Saturday' => 'السبت',
            'Sunday' => 'الأحد',
            'Monday' => 'الاثنين',
            'Tuesday' => 'الثلاثاء',
            'Wednesday' => 'الأربعاء',
            'Thursday' => 'الخميس',
            'Friday' => 'الجمعة',
        ];

        return ($days[$date->englishDayOfWeek] ?? '') . '، ' . $date->format('d') . ' ' . $this->formatDashboardMonth($date->format('Y-m'));
    }

    protected function formatDashboardMonth(string $monthYear): string
    {
        $months = [
            '01' => 'يناير', '02' => 'فبراير', '03' => 'مارس',
            '04' => 'أبريل', '05' => 'مايو', '06' => 'يونيو',
            '07' => 'يوليو', '08' => 'أغسطس', '09' => 'سبتمبر',
            '10' => 'أكتوبر', '11' => 'نوفمبر', '12' => 'ديسمبر',
        ];

        $year = substr($monthYear, 0, 4);
        $month = substr($monthYear, 5, 2);

        return ($months[$month] ?? $month) . ' ' . $year;
    }

    protected function isDashboardMonthLocked($projectId, string $month): bool
    {
        $key = $projectId . '|' . $month;
        if (!array_key_exists($key, $this->monthLockCache)) {
            try {
                $this->monthLockCache[$key] = $this->approvalLockService->isLocked($projectId, $month);
            } catch (\Exception $e) {
                Log::error('خطأ في التحقق من قفل الشهر: ' . $e->getMessage());
                $this->monthLockCache[$key] = false;
            }
        }

        return (bool) $this->monthLockCache[$key];
    }
}