<?php
// app/Http/Controllers/Reports/LeaveBalancesReportController.php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\Holiday;
use App\Models\DeletedEmployeePenalty;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LeaveBalancesReportController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        
        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
        
        $selectedProjectId = $request->get('project_id');
        $selectedEmployeeId = $request->get('employee_id');
        $selectedPeriod = $request->get('period', 'current');
        
        $employees = collect();
        $selectedEmployee = null;
        $monthlyData = [];
        $totals = [
            'leave' => 0,
            'sick_leave' => 0,
            'unpaid_leave' => 0,
            'holiday' => 0,
            'absent' => 0,
            'deleted_absent' => 0,
            'on_mission' => 0, // ✅ إضافة
        ];
        $recentAbsences = collect();
        $deletedAbsences = collect();
        $onMissionDetails = collect(); // ✅ إضافة
        
        if ($selectedProjectId && in_array($selectedProjectId, $projectIds)) {
            $employees = Employee::where('project_id', $selectedProjectId)
                ->where('is_active', true)
                ->orderBy('name')
                ->get();
        }
        
        if ($selectedEmployeeId) {
            $selectedEmployee = Employee::with('department', 'shift')
                ->where('id', $selectedEmployeeId)
                ->whereIn('project_id', $projectIds)
                ->first();
            
            if ($selectedEmployee) {
                $endDate = Carbon::now();
                
                switch ($selectedPeriod) {
                    case '2024':
                        $startDate = Carbon::create(2024, 1, 1)->startOfYear();
                        $endDate = Carbon::create(2024, 12, 31)->endOfYear();
                        break;
                    case '2025':
                        $startDate = Carbon::create(2025, 1, 1)->startOfYear();
                        $endDate = Carbon::create(2025, 12, 31)->endOfYear();
                        break;
                    case '2026':
                        $startDate = Carbon::create(2026, 1, 1)->startOfYear();
                        $endDate = Carbon::create(2026, 12, 31)->endOfYear();
                        break;
                    case 'current':
                    default:
                        $startDate = Carbon::now()->subMonths(11)->startOfMonth();
                        $endDate = Carbon::now();
                        break;
                }
                
                // جلب جميع سجلات الحضور
                $attendances = Attendance::where('employee_id', $selectedEmployeeId)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->get()
                    ->keyBy(function($item) {
                        return Carbon::parse($item->date)->format('Y-m-d');
                    });
                
                // ✅ جلب أيام المهام الخارجية
                $onMissionDays = Attendance::where('employee_id', $selectedEmployeeId)
                    ->where('status', 'on_mission')
                    ->whereBetween('date', [$startDate, $endDate])
                    ->get()
                    ->keyBy(function($item) {
                        return Carbon::parse($item->date)->format('Y-m-d');
                    });
                
                // جلب الإجازات الرسمية
                $officialHolidays = Holiday::whereBetween('date', [$startDate, $endDate])
                    ->pluck('date')
                    ->map(function($date) {
                        return Carbon::parse($date)->format('Y-m-d');
                    })
                    ->toArray();
                
                // إعدادات الإجازة الأسبوعية
                $weeklyHoliday = Setting::where('key', 'weekly_holiday')->first()->value ?? 'Friday';
                $weeklyHolidayMap = [
                    'Saturday' => 6, 'Sunday' => 0, 'Monday' => 1,
                    'Tuesday' => 2, 'Wednesday' => 3, 'Thursday' => 4, 'Friday' => 5
                ];
                $weeklyHolidayDayOfWeek = $weeklyHolidayMap[$weeklyHoliday] ?? 5;
                
                // جلب الغيابات المحذوفة
                $allDeleted = DeletedEmployeePenalty::where('employee_id', $selectedEmployeeId)
                    ->whereBetween('applied_date', [$startDate, $endDate])
                    ->orderBy('deleted_at', 'desc')
                    ->get();
                
                // تصفية فقط الغيابات
                $deletedAbsences = $allDeleted->filter(function($item) {
                    $notes = $item->notes ?? '';
                    return str_contains($notes, 'غياب') || str_contains($notes, 'غائب');
                });
                
                // تجميع الغيابات المحذوفة حسب الشهر
                $deletedByMonth = [];
                foreach ($deletedAbsences as $deleted) {
                    $monthKey = Carbon::parse($deleted->applied_date)->format('Y-m');
                    $deletedByMonth[$monthKey] = ($deletedByMonth[$monthKey] ?? 0) + 1;
                }
                
                // تجميع المهام الخارجية حسب الشهر
                $onMissionByMonth = [];
                foreach ($onMissionDays as $date => $attendance) {
                    $monthKey = Carbon::parse($date)->format('Y-m');
                    $onMissionByMonth[$monthKey] = ($onMissionByMonth[$monthKey] ?? 0) + 1;
                }
                
                // تجميع البيانات لكل شهر
                $tempMonthlyData = [];
                $currentMonth = $startDate->copy()->startOfMonth();
                while ($currentMonth->lte($endDate)) {
                    $monthKey = $currentMonth->format('Y-m');
                    $monthStart = $currentMonth->copy()->startOfMonth();
                    $monthEnd = $currentMonth->copy()->endOfMonth();
                    
                    $absentDays = 0;
                    $leaveDays = 0;
                    $sickLeaveDays = 0;
                    $unpaidLeaveDays = 0;
                    $holidayWorkDays = 0;
                    $deletedDays = $deletedByMonth[$monthKey] ?? 0;
                    $onMissionCount = $onMissionByMonth[$monthKey] ?? 0;
                    
                    $dayIterator = $monthStart->copy();
                    while ($dayIterator->lte($monthEnd)) {
                        $dateStr = $dayIterator->format('Y-m-d');
                        $isWeeklyHoliday = ($dayIterator->dayOfWeek == $weeklyHolidayDayOfWeek);
                        $isOfficialHoliday = in_array($dateStr, $officialHolidays);
                        
                        if (!$isWeeklyHoliday && !$isOfficialHoliday) {
                            $attendance = $attendances->get($dateStr);
                            
                            if ($attendance) {
                                switch ($attendance->status) {
                                    case 'absent':
                                        $absentDays++;
                                        break;
                                    case 'leave':
                                        $leaveDays++;
                                        break;
                                    case 'sick_leave':
                                        $sickLeaveDays++;
                                        break;
                                    case 'unpaid_leave':
                                        $unpaidLeaveDays++;
                                        break;
                                }
                            }
                        }
                        
                        if ($isOfficialHoliday && !$isWeeklyHoliday) {
                            $attendance = $attendances->get($dateStr);
                            if ($attendance && ($attendance->check_in !== null || $attendance->check_out !== null)) {
                                $holidayWorkDays++;
                            }
                        }
                        
                        $dayIterator->addDay();
                    }
                    
                    $tempMonthlyData[] = [
                        'month_key' => $monthKey,
                        'month_name' => $currentMonth->locale('ar')->translatedFormat('F Y'),
                        'absent' => $absentDays,
                        'leave' => $leaveDays,
                        'sick_leave' => $sickLeaveDays,
                        'unpaid_leave' => $unpaidLeaveDays,
                        'holiday' => $holidayWorkDays,
                        'deleted_absent' => $deletedDays,
                        'on_mission' => $onMissionCount, // ✅ إضافة
                    ];
                    
                    $totals['absent'] += $absentDays;
                    $totals['leave'] += $leaveDays;
                    $totals['sick_leave'] += $sickLeaveDays;
                    $totals['unpaid_leave'] += $unpaidLeaveDays;
                    $totals['holiday'] += $holidayWorkDays;
                    $totals['deleted_absent'] += $deletedDays;
                    $totals['on_mission'] += $onMissionCount; // ✅ إضافة
                    
                    $currentMonth->addMonth();
                }
                
                // ترتيب الشهور من الأحدث إلى الأقدم
                $monthlyData = collect($tempMonthlyData)
                    ->sortByDesc('month_key')
                    ->values()
                    ->toArray();
                
                // جلب أيام الغياب المسجلة حالياً
                $recentAbsences = Attendance::where('employee_id', $selectedEmployeeId)
                    ->where('status', 'absent')
                    ->whereBetween('date', [$startDate, $endDate])
                    ->orderBy('date', 'desc')
                    ->limit(10)
                    ->get();
                
                // ✅ جلب تفاصيل المهام الخارجية
                $onMissionDetails = Attendance::where('employee_id', $selectedEmployeeId)
                    ->where('status', 'on_mission')
                    ->whereBetween('date', [$startDate, $endDate])
                    ->orderBy('date', 'desc')
                    ->get();
            }
        }
        
        return view('reports.employee_leave_balances', compact(
            'projects',
            'employees',
            'selectedProjectId',
            'selectedEmployeeId',
            'selectedEmployee',
            'selectedPeriod',
            'monthlyData',
            'totals',
            'recentAbsences',
            'deletedAbsences',
            'onMissionDetails' // ✅ إضافة
        ));
    }
    
    public function getEmployeesByProject(Request $request)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        
        $projectId = $request->get('project_id');
        
        if (!$projectId || !in_array($projectId, $projectIds)) {
            return response()->json(['success' => false, 'employees' => []]);
        }
        
        $employees = Employee::where('project_id', $projectId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'job_number']);
        
        return response()->json([
            'success' => true,
            'employees' => $employees
        ]);
    }
}