<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Project;
use App\Models\Attendance;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AttendanceRatingController extends Controller
{
    /**
     * عرض صفحة تقييم الموظفين
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        
        $projects = Project::whereIn('id', $projectIds)->get();
        
        $selectedProjectId = $request->get('project_id', $projectIds[0] ?? null);
        $sortOrder = $request->get('sort', 'best');
        
        // الحصول على نطاق التواريخ من الفلتر
        $startMonth = $request->get('start_month', Carbon::now()->subMonths(5)->format('Y-m'));
        $endMonth = $request->get('end_month', Carbon::now()->format('Y-m'));
        
        $employees = collect();
        
        if ($selectedProjectId && in_array($selectedProjectId, $projectIds)) {
            $employees = $this->getEmployeesRating($selectedProjectId, $sortOrder, null, null, $startMonth, $endMonth);
        }
        
        return view('attendance.rating', compact('projects', 'employees', 'selectedProjectId', 'sortOrder', 'startMonth', 'endMonth'));
    }
    
    /**
     * جلب بيانات تقييم الموظفين لنطاق شهري محدد
     */
    private function getEmployeesRating($projectId, $sortOrder = 'best', $departmentId = null, $employeeId = null, $startMonth = null, $endMonth = null)
    {
        // تعيين التواريخ الافتراضية (آخر 6 أشهر)
        if (!$startMonth) {
            $startDate = Carbon::now()->subMonths(5)->startOfMonth();
        } else {
            $startDate = Carbon::parse($startMonth)->startOfMonth();
        }
        
        if (!$endMonth) {
            $endDate = Carbon::now()->endOfMonth();
        } else {
            $endDate = Carbon::parse($endMonth)->endOfMonth();
        }
        
        // التحقق من الحد الأقصى (10 أشهر)
        $monthsDiff = $startDate->diffInMonths($endDate, true);
        if ($monthsDiff > 10) {
            $startDate = $endDate->copy()->subMonths(10)->startOfMonth();
        }
        
        // بناء استعلام الموظفين مع الفلاتر
        $query = Employee::where('project_id', $projectId)
            ->where('is_active', true);
        
        // فلتر القسم
        if ($departmentId) {
            $query->where('department_id', $departmentId);
        }
        
        // فلتر الموظف
        if ($employeeId) {
            $query->where('id', $employeeId);
        }
        
        $employees = $query->with(['department'])->get();
        
        foreach ($employees as $employee) {
            // جلب سجلات الحضور في النطاق الزمني
            $attendances = Attendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$startDate, $endDate])
                ->get();
            
            // إحصائيات كل شهر على حدة
            $monthlyStats = [];
            $totalAbsences = 0;
            $totalLateDays = 0;
            $totalAttendanceDays = 0;
            $totalPenaltyAmount = 0;
            
            $currentDate = $startDate->copy();
            while ($currentDate->lte($endDate)) {
                $monthKey = $currentDate->format('Y-m');
                $monthName = $currentDate->translatedFormat('F Y');
                
                $monthAttendances = $attendances->filter(function ($att) use ($currentDate) {
                    return Carbon::parse($att->date)->format('Y-m') == $currentDate->format('Y-m');
                });
                
                $workingDays = $this->getWorkingDaysInMonth($currentDate);
                
                $absences = $monthAttendances->where('status', 'absent')->count();
                $lateDays = $monthAttendances->where('late_minutes', '>', 0)->count();
                $presentDays = $monthAttendances->whereIn('status', ['present', 'late', 'early_leave'])->count();
                $leaves = $monthAttendances->whereIn('status', ['leave', 'sick_leave', 'unpaid_leave'])->count();
                
                $commitmentRate = $workingDays > 0 ? round(($presentDays / $workingDays) * 100, 1) : 100;
                
                $penalties = \App\Models\EmployeePenalty::where('employee_id', $employee->id)
                    ->whereYear('applied_date', $currentDate->year)
                    ->whereMonth('applied_date', $currentDate->month)
                    ->sum('amount');
                
                $monthlyStats[] = [
                    'month' => $monthKey,
                    'month_name' => $monthName,
                    'working_days' => $workingDays,
                    'present_days' => $presentDays,
                    'absences' => $absences,
                    'late_days' => $lateDays,
                    'leaves' => $leaves,
                    'commitment_rate' => $commitmentRate,
                    'penalties' => $penalties
                ];
                
                $totalAbsences += $absences;
                $totalLateDays += $lateDays;
                $totalAttendanceDays += $presentDays;
                $totalPenaltyAmount += $penalties;
                
                $currentDate->addMonth();
            }
            
            // حساب نقاط التقييم (نسبة مئوية)
            $totalWorkingDays = $this->getTotalWorkingDays($startDate, $endDate);
            $absenceRate = $totalWorkingDays > 0 ? ($totalAbsences / $totalWorkingDays) * 100 : 0;
            $lateRate = $totalWorkingDays > 0 ? ($totalLateDays / $totalWorkingDays) * 100 : 0;
            
            $ratingScore = 100 - ($absenceRate) - ($lateRate * 0.5);
            $ratingScore = max(0, min(100, round($ratingScore, 1)));
            
            $ratingLevel = $this->getRatingLevel($ratingScore);
            
            $employee->rating_data = [
                'score' => $ratingScore,
                'level' => $ratingLevel,
                'total_absences' => $totalAbsences,
                'total_late_days' => $totalLateDays,
                'total_present_days' => $totalAttendanceDays,
                'total_penalties' => $totalPenaltyAmount,
                'absence_rate' => round($absenceRate, 1),
                'late_rate' => round($lateRate, 1),
                'monthly_stats' => $monthlyStats,
                'date_range' => [
                    'start' => $startDate->format('Y-m'),
                    'end' => $endDate->format('Y-m')
                ]
            ];
        }
        
        // ترتيب الموظفين حسب التقييم
        if ($sortOrder === 'best') {
            $employees = $employees->sortByDesc(function ($emp) {
                return $emp->rating_data['score'];
            })->values();
        } else {
            $employees = $employees->sortBy(function ($emp) {
                return $emp->rating_data['score'];
            })->values();
        }
        
        return $employees;
    }
    
    /**
     * عرض جدول التقييمات (لـ AJAX)
     */
    public function ratingTable(Request $request)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        
        $projectId = $request->get('project_id');
        $departmentId = $request->get('department_id');
        $employeeId = $request->get('employee_id');
        $sortOrder = $request->get('sort', 'best');
        $startMonth = $request->get('start_month');
        $endMonth = $request->get('end_month');
        
        if (!$projectId || !in_array($projectId, $projectIds)) {
            return response()->json(['error' => 'مشروع غير صالح'], 400);
        }
        
        $employees = $this->getEmployeesRating($projectId, $sortOrder, $departmentId, $employeeId, $startMonth, $endMonth);
        
        return view('attendance.rating_table', compact('employees'))->render();
    }
    
    /**
     * جلب تفاصيل موظف محدد
     */
    public function getEmployeeDetails(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id'
        ]);
        
        $employee = Employee::with(['department', 'project'])->findOrFail($request->employee_id);
        
        // الحصول على نطاق التواريخ من الطلب
        $startMonth = $request->get('start_month', Carbon::now()->subMonths(5)->format('Y-m'));
        $endMonth = $request->get('end_month', Carbon::now()->format('Y-m'));
        
        $startDate = Carbon::parse($startMonth)->startOfMonth();
        $endDate = Carbon::parse($endMonth)->endOfMonth();
        
        // التحقق من الحد الأقصى (10 أشهر)
        $monthsDiff = $startDate->diffInMonths($endDate, true);
        if ($monthsDiff > 10) {
            $startDate = $endDate->copy()->subMonths(10)->startOfMonth();
        }
        
        $attendances = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$startDate, $endDate])
            ->get();
        
        $months = [];
        $currentDate = $startDate->copy();
        
        while ($currentDate->lte($endDate)) {
            $monthName = $currentDate->translatedFormat('F Y');
            
            $monthAttendances = $attendances->filter(function ($att) use ($currentDate) {
                return Carbon::parse($att->date)->format('Y-m') == $currentDate->format('Y-m');
            });
            
            $workingDays = $this->getWorkingDaysInMonth($currentDate);
            $presentDays = $monthAttendances->whereIn('status', ['present', 'late', 'early_leave'])->count();
            $absences = $monthAttendances->where('status', 'absent')->count();
            $lateDays = $monthAttendances->where('late_minutes', '>', 0)->count();
            $leaves = $monthAttendances->whereIn('status', ['leave', 'sick_leave', 'unpaid_leave'])->count();
            
            $lateDetails = $monthAttendances->filter(function ($att) {
                return $att->late_minutes > 0;
            })->map(function ($att) {
                return [
                    'date' => Carbon::parse($att->date)->format('d/m/Y'),
                    'late_minutes' => $att->late_minutes,
                    'hours' => floor($att->late_minutes / 60),
                    'minutes' => $att->late_minutes % 60
                ];
            })->values();
            
            $absenceDetails = $monthAttendances->filter(function ($att) {
                return $att->status === 'absent';
            })->map(function ($att) {
                return [
                    'date' => Carbon::parse($att->date)->format('d/m/Y'),
                    'notes' => $att->notes ?? '-'
                ];
            })->values();
            
            $penalties = \App\Models\EmployeePenalty::where('employee_id', $employee->id)
                ->whereYear('applied_date', $currentDate->year)
                ->whereMonth('applied_date', $currentDate->month)
                ->sum('amount');
            
            $months[] = [
                'month_name' => $monthName,
                'working_days' => $workingDays,
                'present_days' => $presentDays,
                'absences' => $absences,
                'late_days' => $lateDays,
                'leaves' => $leaves,
                'penalties' => $penalties,
                'late_details' => $lateDetails,
                'absence_details' => $absenceDetails,
                'commitment_rate' => $workingDays > 0 ? round(($presentDays / $workingDays) * 100, 1) : 100
            ];
            
            $currentDate->addMonth();
        }
        
        // حساب الإجمالي
        $totalWorkingDays = array_sum(array_column($months, 'working_days'));
        $totalPresentDays = array_sum(array_column($months, 'present_days'));
        $totalAbsences = array_sum(array_column($months, 'absences'));
        $totalLateDays = array_sum(array_column($months, 'late_days'));
        $totalPenalties = array_sum(array_column($months, 'penalties'));
        
        $absenceRate = $totalWorkingDays > 0 ? round(($totalAbsences / $totalWorkingDays) * 100, 1) : 0;
        $lateRate = $totalWorkingDays > 0 ? round(($totalLateDays / $totalWorkingDays) * 100, 1) : 0;
        $ratingScore = 100 - ($absenceRate) - ($lateRate * 0.5);
        $ratingScore = max(0, min(100, round($ratingScore, 1)));
        
        return response()->json([
            'success' => true,
            'employee' => [
                'id' => $employee->id,
                'name' => $employee->name,
                'job_number' => $employee->job_number ?? $employee->id,
                'job_title' => $employee->job_title ?? '-',
                'department_name' => $employee->department->name ?? '-',
                'project_name' => $employee->project->name ?? '-',
                'hire_date' => Carbon::parse($employee->hire_date)->format('d/m/Y'),
                'rating_score' => $ratingScore,
                'rating_level' => $this->getRatingLevel($ratingScore),
                'total_working_days' => $totalWorkingDays,
                'total_present_days' => $totalPresentDays,
                'total_absences' => $totalAbsences,
                'total_late_days' => $totalLateDays,
                'total_penalties' => $totalPenalties,
                'absence_rate' => $absenceRate,
                'late_rate' => $lateRate
            ],
            'months' => $months
        ]);
    }
    
    /**
     * جلب أقسام المشروع
     */
    public function getDepartments(Request $request)
    {
        $projectId = $request->get('project_id');
        
        if (!$projectId) {
            return response()->json(['departments' => []]);
        }
        
        $departments = \App\Models\Department::whereHas('employees', function($q) use ($projectId) {
            $q->where('project_id', $projectId)->where('is_active', true);
        })->select('id', 'name')->get();
        
        return response()->json(['departments' => $departments]);
    }
    
    /**
     * جلب موظفي المشروع (مع فلتر القسم)
     */
    public function getEmployees(Request $request)
    {
        $projectId = $request->get('project_id');
        $departmentId = $request->get('department_id');
        
        if (!$projectId) {
            return response()->json(['employees' => []]);
        }
        
        $query = Employee::where('project_id', $projectId)
            ->where('is_active', true);
        
        if ($departmentId) {
            $query->where('department_id', $departmentId);
        }
        
        $employees = $query->select('id', 'name', 'job_number')
            ->orderBy('name')
            ->get();
        
        return response()->json(['employees' => $employees]);
    }
    
    /**
     * حساب أيام العمل الفعلية في الشهر
     */
    private function getWorkingDaysInMonth(Carbon $date)
    {
        $startDate = $date->copy()->startOfMonth();
        $endDate = $date->copy()->endOfMonth();
        
        $weeklyHoliday = Setting::where('key', 'weekly_holiday')->first()->value ?? 'Friday';
        $weeklyHolidayEn = $this->translateDayToEnglish($weeklyHoliday);
        
        $officialHolidays = \App\Models\Holiday::whereBetween('date', [$startDate, $endDate])
            ->pluck('date')
            ->map(fn($d) => Carbon::parse($d)->format('Y-m-d'))
            ->toArray();
        
        $workingDays = 0;
        $currentDate = $startDate->copy();
        
        while ($currentDate->lte($endDate)) {
            $isWeeklyHoliday = $currentDate->isDayOfWeek($weeklyHolidayEn);
            $isOfficialHoliday = in_array($currentDate->format('Y-m-d'), $officialHolidays);
            
            if (!$isWeeklyHoliday && !$isOfficialHoliday) {
                $workingDays++;
            }
            
            $currentDate->addDay();
        }
        
        return $workingDays;
    }
    
    /**
     * حساب إجمالي أيام العمل في فترة معينة
     */
    private function getTotalWorkingDays(Carbon $startDate, Carbon $endDate)
    {
        $total = 0;
        $currentDate = $startDate->copy();
        
        while ($currentDate->lte($endDate)) {
            $total += $this->getWorkingDaysInMonth($currentDate);
            $currentDate->addMonth();
        }
        
        return $total;
    }
    
    /**
     * ترجمة اسم اليوم
     */
    private function translateDayToEnglish($day)
    {
        $days = [
            'Saturday' => 'saturday',
            'Sunday' => 'sunday',
            'Monday' => 'monday',
            'Tuesday' => 'tuesday',
            'Wednesday' => 'wednesday',
            'Thursday' => 'thursday',
            'Friday' => 'friday',
            'السبت' => 'saturday',
            'الأحد' => 'sunday',
            'الاثنين' => 'monday',
            'الثلاثاء' => 'tuesday',
            'الأربعاء' => 'wednesday',
            'الخميس' => 'thursday',
            'الجمعة' => 'friday',
        ];
        
        return $days[$day] ?? 'friday';
    }
    
    /**
     * تحديد مستوى التقييم
     */
    private function getRatingLevel($score)
    {
        if ($score >= 90) return ['text' => 'ممتاز', 'class' => 'success'];
        if ($score >= 75) return ['text' => 'جيد جداً', 'class' => 'primary'];
        if ($score >= 60) return ['text' => 'جيد', 'class' => 'info'];
        return ['text' => 'ضعيف', 'class' => 'danger'];
    }
}