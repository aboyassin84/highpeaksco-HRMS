<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Project;
use App\Models\Attendance;
use App\Models\Department;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MissionDaysController extends Controller
{
    /**
     * عرض صفحة تسجيل أيام المهمة بالخارج
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $userProjectIds = $user->projects()->pluck('project_id')->toArray();
        
        if (empty($userProjectIds)) {
            return redirect()->route('home')->with('error', 'غير مصرح لك بالوصول');
        }
        
        // جلب المشاريع المصرح بها
        $projects = Project::whereIn('id', $userProjectIds)->orderBy('name')->get();
        
        // جلب الأقسام
        $departments = Department::orderBy('name')->get();
        
        // المتغيرات المختارة
        $selectedProjectId = $request->query('project_id');
        $selectedEmployeeId = $request->query('employee_id');
        $selectedMonth = $request->query('month', now()->format('Y-m'));
        $selectedDepartmentId = $request->query('department_id');
        
        // جلب الموظفين حسب المشروع المختار
        $employees = collect();
        $employee = null;
        $attendanceDays = [];
        $selectedDays = [];
        $existingMissionDays = [];
        
        if ($selectedProjectId) {
            $employeesQuery = Employee::whereIn('project_id', $userProjectIds)
                ->with(['department', 'project'])
                ->orderBy('name');
            
            if ($selectedProjectId && $selectedProjectId !== 'all') {
                $employeesQuery->where('project_id', $selectedProjectId);
            }
            
            if ($selectedDepartmentId) {
                $employeesQuery->where('department_id', $selectedDepartmentId);
            }
            
            $employees = $employeesQuery->get();
        }
        
        // إذا تم اختيار موظف، جلب أيام الحضور في الشهر
        if ($selectedEmployeeId) {
            $employee = Employee::with(['department', 'project'])->find($selectedEmployeeId);
            
            if ($employee) {
                $startDate = Carbon::parse($selectedMonth . '-01')->startOfMonth();
                $endDate = $startDate->copy()->endOfMonth();
                
                // ✅ جلب جميع أيام الشهر (حتى لو لم يكن هناك حضور)
                $attendances = Attendance::where('employee_id', $selectedEmployeeId)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->whereIn('status', ['present', 'late', 'early_leave', 'on_mission'])
                    ->orderBy('date')
                    ->get();
                
                // جلب أيام المهمة بالخارج المسجلة مسبقاً
                $existingMission = Attendance::where('employee_id', $selectedEmployeeId)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->where('status', 'on_mission')
                    ->pluck('date')
                    ->map(function($date) {
                        return Carbon::parse($date)->format('Y-m-d');
                    })
                    ->toArray();
                
                // إعداد أيام الشهر مع حالة كل يوم
                $currentDate = $startDate->copy();
                while ($currentDate <= $endDate) {
                    $dateString = $currentDate->format('Y-m-d');
                    $dayOfWeek = $currentDate->dayOfWeekIso; // 5 = الجمعة, 6 = السبت
                    
                    // ✅ فقط الجمعة هي العطلة (يوم 5)
                    $isWeekend = ($dayOfWeek == 5);
                    
                    // هل هذا اليوم مسجل كمهمة بالخارج؟
                    $isMission = in_array($dateString, $existingMission);
                    
                    // ✅ هل هذا اليوم مسجل كحضور (أي حالة حضور)؟
                    $isPresent = $attendances->contains(function($att) use ($dateString) {
                        return $att->date == $dateString && in_array($att->status, ['present', 'late', 'early_leave', 'on_mission']);
                    });
                    
                    // ✅ يمكن التحديد إذا: ليس مهمة بالخارج بالفعل (كل الأيام قابلة للتحديد)
                    $canSelect = !$isMission;
                    
                    $attendanceDays[] = [
                        'date' => $dateString,
                        'day' => $currentDate->format('d'),
                        'day_name' => $this->getArabicDayName($currentDate->dayOfWeek),
                        'is_weekend' => $isWeekend,
                        'is_present' => $isPresent,
                        'is_mission' => $isMission,
                        'can_select' => $canSelect,
                    ];
                    
                    $currentDate->addDay();
                }
                
                // جلب الأيام المحددة من الطلب (لإعادة العرض بعد الخطأ)
                $selectedDays = $request->query('selected_days', []);
                if (is_string($selectedDays)) {
                    $selectedDays = json_decode($selectedDays, true);
                }
                if (!is_array($selectedDays)) {
                    $selectedDays = [];
                }
            }
        }
        
        return view('mission-days', compact(
            'projects',
            'departments',
            'employees',
            'employee',
            'selectedProjectId',
            'selectedEmployeeId',
            'selectedMonth',
            'selectedDepartmentId',
            'attendanceDays',
            'selectedDays',
            'existingMissionDays'
        ));
    }
    
    /**
     * حفظ أيام المهمة بالخارج
     */
    /**
 * حفظ أيام المهمة بالخارج
 */
public function store(Request $request)
{
    // ✅ معالجة selected_days قبل التحقق
    $selectedDays = $request->input('selected_days');
    
    // ✅ إذا كانت القيمة نصية، حولها إلى مصفوفة
    if (is_string($selectedDays)) {
        $selectedDays = json_decode($selectedDays, true);
        if (!is_array($selectedDays)) {
            $selectedDays = [$selectedDays];
        }
    }
    
    // ✅ إذا كانت القيمة null أو فارغة أو ليست مصفوفة
    if (empty($selectedDays) || !is_array($selectedDays)) {
        return back()->with('error', 'يرجى اختيار يوم واحد على الأقل');
    }
    
    // ✅ تحديث الـ request بالقيمة المصححة
    $request->merge(['selected_days' => $selectedDays]);
    
    // ✅ التحقق من صحة البيانات
    $request->validate([
        'employee_id' => 'required|exists:employees,id',
        'month' => 'required|regex:/^\d{4}-\d{2}$/',
        'selected_days' => 'required|array|min:1',
        'selected_days.*' => 'date_format:Y-m-d',
        'notes' => 'nullable|string|max:500',
    ]);
    
    $employeeId = $request->employee_id;
    $month = $request->month;
    $selectedDays = $request->selected_days;
    $notes = $request->notes ?? 'مهمة بالخارج';
    
    // التحقق من صلاحية المستخدم
    $user = Auth::user();
    $employee = Employee::findOrFail($employeeId);
    
    if (!in_array($employee->project_id, $user->projects()->pluck('project_id')->toArray())) {
        return back()->with('error', 'غير مصرح لك بالوصول لهذا الموظف');
    }
    
    // التحقق من أن الأيام في الشهر المحدد
    $startDate = Carbon::parse($month . '-01')->startOfMonth();
    $endDate = $startDate->copy()->endOfMonth();
    
    $validDays = [];
    $invalidDays = [];
    
    foreach ($selectedDays as $day) {
        $dayDate = Carbon::parse($day);
        if ($dayDate->between($startDate, $endDate)) {
            $validDays[] = $day;
        } else {
            $invalidDays[] = $day;
        }
    }
    
    if (!empty($invalidDays)) {
        return back()->with('error', 'بعض الأيام المحددة خارج نطاق الشهر المختار');
    }
    
    DB::beginTransaction();
    
    try {
        $savedCount = 0;
        $updatedCount = 0;
        
        foreach ($validDays as $day) {
            $attendance = Attendance::where('employee_id', $employeeId)
                ->where('date', $day)
                ->first();
            
            if ($attendance) {
                $attendance->status = 'on_mission';
                $attendance->notes = $notes;
                $attendance->save();
                $updatedCount++;
            } else {
                Attendance::create([
                    'employee_id' => $employeeId,
                    'date' => $day,
                    'status' => 'on_mission',
                    'notes' => $notes,
                    'check_in' => null,
                    'check_out' => null,
                ]);
                $savedCount++;
            }
        }
        
        DB::commit();
        
        $message = "تم تسجيل " . count($validDays) . " يوم كمهمة بالخارج";
        if ($savedCount > 0) {
            $message .= " (تم إنشاء {$savedCount} سجل جديد";
            if ($updatedCount > 0) {
                $message .= "، وتحديث {$updatedCount} سجل)";
            } else {
                $message .= ")";
            }
        } elseif ($updatedCount > 0) {
            $message .= " (تم تحديث {$updatedCount} سجل)";
        }
        
        return redirect()->route('mission-days.index', [
            'project_id' => $employee->project_id,
            'employee_id' => $employeeId,
            'month' => $month,
            'selected_days' => json_encode($validDays),
        ])->with('success', $message);
        
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error saving mission days: ' . $e->getMessage());
        
        return back()->with('error', 'حدث خطأ أثناء حفظ البيانات: ' . $e->getMessage())
            ->withInput();
    }
}
    
    /**
     * حذف أيام المهمة بالخارج (إعادة إلى الحضور العادي)
     */
    public function destroy(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date_format:Y-m-d',
        ]);
        
        $employeeId = $request->employee_id;
        $date = $request->date;
        
        $attendance = Attendance::where('employee_id', $employeeId)
            ->where('date', $date)
            ->where('status', 'on_mission')
            ->first();
        
        if (!$attendance) {
            return back()->with('error', 'لا يوجد سجل مهمة بالخارج في هذا اليوم');
        }
        
        // ✅ إعادة إلى الحضور العادي
        $attendance->status = 'present';
        $attendance->notes = null;
        $attendance->save();
        
        return back()->with('success', "تم إلغاء مهمة بالخارج ليوم {$date}");
    }
    
    /**
     * الحصول على اسم اليوم بالعربية
     */
    private function getArabicDayName($dayNumber)
    {
        $days = [
            0 => 'الأحد',
            1 => 'الإثنين',
            2 => 'الثلاثاء',
            3 => 'الأربعاء',
            4 => 'الخميس',
            5 => 'الجمعة',
            6 => 'السبت',
        ];
        
        return $days[$dayNumber] ?? '';
    }
}