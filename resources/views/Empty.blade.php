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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class AttendanceController extends Controller
{
    /**
     * عرض قائمة سجلات الحضور مع تصفية حسب الموظف، الشهر، أو التاريخ
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        $projectIds = is_array($projectIds) ? $projectIds : [];

        $query = Attendance::with(['employee', 'bonuses', 'penalties'])
            ->whereHas('employee', function ($query) use ($projectIds) {
                $query->whereIn('project_id', $projectIds);
            });

        if (!$request->query('month') && !$request->query('employee_id') && !$request->query('date')) {
            $query->whereMonth('date', Carbon::now()->month)
                ->whereYear('date', Carbon::now()->year);
        }
        if ($employeeId = $request->query('employee_id')) {
            $query->where('employee_id', $employeeId);
        }
        if ($month = $request->query('month')) {
            $query->whereMonth('date', Carbon::parse($month)->month)
                ->whereYear('date', Carbon::parse($month)->year);
        }
        if ($date = $request->query('date')) {
            $query->whereDate('date', Carbon::parse($date)->format('Y-m-d'));
        }
        $attendances = $query->orderBy('date', 'desc')->get();
        $employees = Employee::with('shift')->whereIn('project_id', $projectIds)->get();

        return response()
            ->view('attendances', compact('attendances', 'employees'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }



/**
 * عرض صفحة حضور الموظفين VIP
 */
public function vipIndex(Request $request)
{
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    $date = $request->query('date', Carbon::today()->format('Y-m-d'));
    $parsedDate = Carbon::parse($date);

    // جلب الموظفين VIP الذين ليس لديهم سجل حضور أو طلب إجازة في التاريخ المحدد
    $vipEmployees = Employee::with('shift')
        ->where('employee_type', 'vip')
        ->where('is_active', true)
        ->whereIn('project_id', $projectIds)
        ->whereDoesntHave('attendances', function ($query) use ($date) {
            $query->whereDate('date', $date);
        })
        ->whereDoesntHave('leaveRequests', function ($query) use ($date) {
            $query->where('start_date', '<=', $date)
                ->where('end_date', '>=', $date)
                ->where('status', 'approved');
        })
        ->get();

    // التحقق من الإجازات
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

    return view('vip_attendance', compact('vipEmployees', 'date', 'isHoliday', 'holidayDetails'));
}

/**
 * حفظ سجلات حضور الموظفين VIP
 */
public function vipStore(Request $request)
{
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    $validated = $request->validate([
        'date' => 'required|date',
        'employee_ids' => 'nullable|array',
        'employee_ids.*' => 'exists:employees,id',
    ]);

    $date = Carbon::parse($validated['date']);
    $employeeIds = $validated['employee_ids'] ?? [];

    // جلب الموظفين VIP المحددين
    $employees = Employee::with('shift')
        ->whereIn('id', $employeeIds)
        ->where('employee_type', 'vip')
        ->whereIn('project_id', $projectIds)
        ->get();

    foreach ($employees as $employee) {
        if (!$employee->shift) {
            continue; // تخطي إذا لم يكن للموظف شيفت
        }

        // التحقق من عدم وجود سجل حضور مسبق
        $exists = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $date)
            ->exists();

        if ($exists) {
            continue; // تخطي إذا كان هناك سجل حضور
        }

        // التحقق من عدم وجود طلب إجازة
        $hasLeave = $employee->leaveRequests()
            ->where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->where('status', 'approved')
            ->exists();

        if ($hasLeave) {
            continue; // تخطي إذا كان للموظف طلب إجازة
        }

        // إنشاء سجل حضور
        Attendance::create([
            'employee_id' => $employee->id,
            'date' => $date->toDateString(),
            'check_in' => $employee->shift->start_time,
            'check_out' => $employee->shift->end_time,
            'status' => 'present',
            'late_minutes' => 0,
            'absence_minutes' => 0,
            'overtime_minutes' => 0,
            'notes' => 'حضور VIP تلقائي',
        ]);
    }

    return redirect()->route('vip_attendance.index')->with('success', 'تم تسجيل حضور الموظفين VIP بنجاح');
}

/**
 * إضافة سجل حضور جديد
 */
public function store(Request $request)
{
    Log::info('Store Request Data', $request->all());

    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();
    $projectIds = is_array($projectIds) ? $projectIds : [];

    $validated = $request->validate([
        'employee_id' => 'required|exists:employees,id',
        'date' => 'required|date',
        'action_type' => 'required|in:check_in_only,check_in_out',
        'status' => 'required_if:action_type,check_in_out|in:present,absent,late,early_leave,leave',
        'check_in' => 'required_if:action_type,check_in_only,check_in_out|nullable|date_format:H:i',
        'check_out' => 'required_if:action_type,check_in_out|nullable|date_format:H:i|after:check_in',
        'notes' => 'nullable|string',
    ]);

    $employee = Employee::with('shift')
        ->whereIn('project_id', $projectIds)
        ->findOrFail($validated['employee_id']);
    $shift = $employee->shift;

    if (!$shift) {
        return back()->with('error', 'لم يتم تعيين شيفت لهذا الموظف');
    }

    $hasLeave = LeaveRequest::where('employee_id', $validated['employee_id'])
        ->where('start_date', '<=', $validated['date'])
        ->where('end_date', '>=', $validated['date'])
        ->where('status', 'approved')
        ->exists();

    if ($hasLeave) {
        return back()->with('error', 'لا يمكن تسجيل حضور لهذا الموظف في هذا التاريخ لأنه في إجازة مُعتمدة');
    }

    $exists = Attendance::where('employee_id', $validated['employee_id'])
        ->whereDate('date', $validated['date'])
        ->exists();

    if ($exists) {
        return back()->with('error', 'يوجد سجل حضور لهذا الموظف في هذا التاريخ');
    }

    $startTime = substr($shift->start_time, 0, 5);
    $endTime = $shift->end_time ? substr($shift->end_time, 0, 5) : null;

    $data = [
        'employee_id' => $validated['employee_id'],
        'date' => $validated['date'],
        'check_in' => $validated['check_in'],
        'check_out' => $validated['action_type'] === 'check_in_only' ? null : $validated['check_out'],
        'status' => 'present',
        'late_minutes' => 0,
        'absence_minutes' => 0,
        'overtime_minutes' => 0,
        'notes' => $validated['notes'],
    ];

    if ($validated['check_in']) {
        $metrics = $this->calculateAttendanceMetrics(
            $validated['check_in'],
            $validated['action_type'] === 'check_in_out' ? $validated['check_out'] : null,
            $startTime,
            $endTime
        );
        $data['status'] = $metrics['status'];
        $data['late_minutes'] = $metrics['late_minutes'];
        $data['absence_minutes'] = $metrics['absence_minutes'];
        $data['overtime_minutes'] = $metrics['overtime_minutes'];
    }

    Log::info('Processed Data Before Create', $data);

    $attendance = Attendance::create($data);

    if ($validated['action_type'] === 'check_in_out' && $validated['check_out']) {
        $this->applyBonusesAndPenalties($attendance, $employee, $shift, Carbon::parse($validated['date']));
    }

    return redirect()->route('attendances.index')->with('success', 'تم إضافة سجل الحضور بنجاح');
}

// مخصصة لتسجيل check_out فقط
public function storeCheckOut(Request $request)
{
    Log::info('Store Check-Out Request Data', $request->all());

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
    $shift = $employee->shift;

    if (!$shift) {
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

    $startTime = substr($shift->start_time, 0, 5);
    $endTime = $shift->end_time ? substr($shift->end_time, 0, 5) : null;

    try {
        // تنظيف check_in و check_out لضمان تنسيق HH:MM
        $checkIn = substr($attendance->check_in, 0, 5);
        $checkOut = substr($validated['check_out'], 0, 5);

        Log::info('Cleaned time values', [
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'shift_start' => $startTime,
            'shift_end' => $endTime,
        ]);

        $checkInTime = Carbon::createFromFormat('H:i', $checkIn);
        $checkOutTime = Carbon::createFromFormat('H:i', $checkOut);

        if ($checkOutTime->lessThanOrEqualTo($checkInTime)) {
            return back()->with('error', 'وقت الانصراف يجب أن يكون بعد وقت الحضور');
        }

        $metrics = $this->calculateAttendanceMetrics(
            $checkIn,
            $checkOut,
            $startTime,
            $endTime
        );

        $attendance->update([
            'check_out' => $checkOut,
            'status' => $metrics['status'],
            'late_minutes' => $metrics['late_minutes'],
            'absence_minutes' => $metrics['absence_minutes'],
            'overtime_minutes' => $metrics['overtime_minutes'],
        ]);

        $this->applyBonusesAndPenalties($attendance, $employee, $shift, Carbon::parse($validated['date']));
        return redirect()->route('attendances.index')->with('success', 'تم تسجيل الانصراف بنجاح');
    } catch (\Exception $e) {
        Log::error('خطأ في تسجيل الانصراف: ' . $e->getMessage(), [
            'employee_id' => $validated['employee_id'],
            'date' => $validated['date'],
            'check_in' => $attendance->check_in,
            'check_out' => $validated['check_out'],
            'stack_trace' => $e->getTraceAsString(),
        ]);
        return back()->with('error', 'حدث خطأ أثناء تسجيل الانصراف: ' . $e->getMessage());
    }
}

// دالة جلب الموظفين بدون تسجيل خروج
public function getEmployeesWithCheckInOnly(Request $request)
{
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
$attendance = Attendance::where('employee_id', $request->employee_id)
->whereDate('date', $request->date)
->first();

return response()->json(['attendance' => $attendance]);
}
/**
* تعديل سجل حضور موجود
*/
public function update(Request $request, Attendance $attendance)
{
$validated = $request->validate([
'employee_id' => 'required|exists:employees,id',
'date' => 'required|date',
'status' => 'required|in:present,absent,late,early_leave,leave',
'check_in' => 'nullable|date_format:H:i|required_if:status,present,late,early_leave',
'check_out' => 'nullable|date_format:H:i|required_if:status,present,early_leave',
'notes' => 'nullable|string',
]);

// التحقق من وجود سجل حضور آخر في نفس التاريخ (باستثناء السجل الحالي)
$exists = Attendance::where('employee_id', $validated['employee_id'])
->whereDate('date', $validated['date'])
->where('id', '!=', $attendance->id)
->exists();

if ($exists) {
return redirect()->back()
->withErrors(['error' => 'لا يمكن تعديل السجل إلى هذا التاريخ لأنه يحتوي على سجل حضور آخر'])
->withInput();
}

// التحقق من وجود طلب إجازة مُعتمد
$hasLeave = LeaveRequest::where('employee_id', $validated['employee_id'])
->where('start_date', '<=', $validated['date']) ->where('end_date', '>=', $validated['date'])
    ->where('status', 'approved')
    ->exists();

    if ($hasLeave) {
    return redirect()->back()
    ->withErrors(['error' => 'لا يمكن تعديل سجل الحضور إلى هذا التاريخ لأن الموظف في إجازة مُعتمدة'])
    ->withInput();
    }

    $employee = Employee::with('shift')->findOrFail($validated['employee_id']);
    $shift = $employee->shift;

    if (!$shift) {
    return back()->with('error', 'لم يتم تعيين شيفت لهذا الموظف');
    }

    $metrics = $this->calculateAttendanceMetrics(
    $validated['check_in'],
    $validated['check_out'],
    $shift->start_time,
    $shift->end_time
    );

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

    Log::info('Processed Data Before Update', $data);

    $attendance->update($data);

    EmployeePenalty::where('attendance_id', $attendance->id)->delete();
    EmployeeBonus::where('attendance_id', $attendance->id)->delete();

    $this->applyBonusesAndPenalties(
    $attendance,
    $employee,
    $shift,
    Carbon::parse($request->date)
    );

    return redirect()->route('attendances.index')->with('success', 'تم تعديل سجل الحضور بنجاح');
    }

    /**
    * حذف سجل حضور
    */
    public function destroy(Attendance $attendance)
    {
    $attendance->delete();
    return redirect()->route('attendances.index')->with('success', 'تم حذف سجل الحضور بنجاح');
    }

    /**
    * حساب مقاييس الحضور (التأخير، الغياب، العمل الإضافي)
    */


    private function calculateAttendanceMetrics($checkIn, $checkOut, $shiftStart, $shiftEnd)
    {
    $metrics = [
    'status' => 'present',
    'late_minutes' => 0,
    'absence_minutes' => 0,
    'overtime_minutes' => 0,
    ];

    if (!$checkIn) {
    $metrics['status'] = 'absent';
    return $metrics;
    }

    try {
    // تنظيف الأوقات لفورمات HH:MM
    $checkIn = substr($checkIn, 0, 5);
    $shiftStart = substr($shiftStart, 0, 5);
    $shiftEnd = $shiftEnd ? substr($shiftEnd, 0, 5) : null;

    // تحويل الأوقات باستخدام Carbon
    $checkInTime = Carbon::createFromFormat('H:i', $checkIn);
    $shiftStartTime = Carbon::createFromFormat('H:i', $shiftStart);
    $shiftEndTime = $shiftEnd ? Carbon::createFromFormat('H:i', $shiftEnd) : null;
    $lateThreshold = Penalty::whereIn('rule_type', ['single_late', 'cumulative_late'])
    ->min('late_threshold') ?? 5;
    $earlyLeaveThreshold = 30;

    // حساب دقائق التأخير
    if ($checkInTime->greaterThan($shiftStartTime)) {
    $metrics['late_minutes'] = $checkInTime->diffInMinutes($shiftStartTime, true);
    if ($metrics['late_minutes'] >= $lateThreshold) {
    $metrics['status'] = 'late';
    }
    }

    // حساب دقائق الغياب والعمل الإضافي لو check_out موجود
    if ($checkOut && $shiftEndTime) {
    $checkOut = substr($checkOut, 0, 5);
    $checkOutTime = Carbon::createFromFormat('H:i', $checkOut);

    if ($checkOutTime->lessThan($shiftEndTime)) {
    $absenceMinutes = $shiftEndTime->diffInMinutes($checkOutTime, true);
    if ($absenceMinutes >= $earlyLeaveThreshold) {
    $metrics['absence_minutes'] = ceil($absenceMinutes / 60) * 60; // تقريب للساعة
    $metrics['status'] = 'early_leave';
    }
    } elseif ($checkOutTime->greaterThan($shiftEndTime)) {
    $overtimeMinutes = $checkOutTime->diffInMinutes($shiftEndTime, true);
    if ($overtimeMinutes >= 50) {
    $metrics['overtime_minutes'] = ceil(($overtimeMinutes - 49) / 60) * 60; // تقريب للساعة
    }
    }
    }

    return $metrics;
    } catch (\Exception $e) {
    Log::error('خطأ في حساب مقاييس الحضور: ' . $e->getMessage(), [
    'check_in' => $checkIn,
    'check_out' => $checkOut,
    'shift_start' => $shiftStart,
    'shift_end' => $shiftEnd,
    ]);
    return $metrics;
    }
    }

    /**
    * تطبيق المكافآت والجزاءات على سجل الحضور
    */
    public function applyBonusesAndPenalties(Attendance $attendance, Employee $employee, Shift $shift, Carbon $date)
    {
    // جلب الإعدادات باستخدام نموذج Setting
    $enablePenalties = Setting::isPenaltiesEnabled();
    $enableLatePenalties = Setting::isLatePenaltiesEnabled();
    $enableOvertimeBonus = Setting::isOvertimeBonusEnabled();
    $enableHolidayBonus = Setting::isHolidayBonusEnabled();

    // استرجاع penalty_multiplier مع التحقق
    $penaltyMultiplierRaw = Setting::getPenaltyMultiplier();
    $validMultipliers = [0.5, 1, 1.5, 2];
    $penaltyMultiplier = in_array($penaltyMultiplierRaw, $validMultipliers) ? (float)$penaltyMultiplierRaw : 1; // قيمة
    افتراضية 1

    $overtimeMultiplier = Setting::getOvertimeMultiplier();
    $holidayMultiplier = Setting::getHolidayMultiplier();
    $penaltyPolicy = Setting::getPenaltyPolicy();
    $cumulativePenaltyPeriod = Setting::getCumulativePenaltyPeriod();
    $absenceDeduction = Setting::getAbsenceDeduction();
    $minHolidayHours = (float) (Setting::where('key', 'min_holiday_hours')->first()->value ?? 1.0);

    // حساب معدل الراتب
    $defaultSalary = 3000; // راتب افتراضي (يمكن ضبطه حسب احتياجاتك)
    $salary = $employee->base_salary > 0 ? $employee->base_salary : $defaultSalary;
    $dailyRate = $salary / 30;
    $hourlyRate = $dailyRate / $shift->hours;

    // استرجاع أقل عتبة تأخير من جدول penalties
    $lateThreshold = Penalty::whereIn('rule_type', ['single_late', 'cumulative_late'])
    ->min('late_threshold') ?? 5; // قيمة افتراضية 5 دقائق

    // تسجيل القيم للتصحيح
    Log::info('Applying penalties for attendance', [
    'employee_id' => $employee->id,
    'attendance_id' => $attendance->id,
    'salary' => $salary,
    'daily_rate' => $dailyRate,
    'hourly_rate' => $hourlyRate,
    'penalty_multiplier' => $penaltyMultiplier,
    ]);

    // التحقق من الإجازات
    $isHoliday = $this->isHoliday($date);

    // حذف الجزاءات/المكافآت السابقة لتجنب التكرار
    EmployeePenalty::where('attendance_id', $attendance->id)->delete();
    EmployeeBonus::where('attendance_id', $attendance->id)->delete();

    // تطبيق الجزاءات فقط في الأيام غير الإجازات
    if ($enablePenalties && !$isHoliday) {
    // جزاءات التأخير الفردي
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
    } elseif (!$enableLatePenalties && $attendance->late_minutes >= $lateThreshold) {
    Log::info("تم تخطي تطبيق خصم تأخير فردي بسبب إيقاف خصومات التأخير", [
    'employee_id' => $employee->id,
    'attendance_id' => $attendance->id,
    'date' => $date->toDateString(),
    'late_minutes' => $attendance->late_minutes,
    ]);
    }

    // جزاءات المغادرة المبكرة
    if ($attendance->absence_minutes > 0) {
    $absenceHours = $attendance->absence_minutes / 60;
    $roundedAbsenceHours = round($absenceHours, 2);

    // تسجيل قيم الانصراف المبكر
    Log::info('Calculating early leave penalty', [
    'employee_id' => $employee->id,
    'attendance_id' => $attendance->id,
    'absence_minutes' => $attendance->absence_minutes,
    'absence_hours' => $absenceHours,
    'hourly_rate' => $hourlyRate,
    'penalty_multiplier' => $penaltyMultiplier,
    ]);

    if ($hourlyRate <= 0 || $penaltyMultiplier <=0) { Log::error('Invalid values for early leave penalty calculation',
        [ 'employee_id'=> $employee->id,
        'attendance_id' => $attendance->id,
        'hourly_rate' => $hourlyRate,
        'penalty_multiplier' => $penaltyMultiplier,
        'absence_hours' => $absenceHours,
        ]);
        $penaltyAmount = 0; // تخطي الجزاء
        } else {
        $penaltyAmount = round($hourlyRate * $absenceHours * $penaltyMultiplier, 2);
        }

        EmployeePenalty::create([
        'employee_id' => $employee->id,
        'penalty_id' => null,
        'attendance_id' => $attendance->id,
        'amount' => $penaltyAmount,
        'applied_date' => $date,
        'notes' => "انصراف مبكر: {$roundedAbsenceHours} ساعة",
        ]);
        }

        // جزاءات التأخير التراكمي
        if ($enableLatePenalties) {
        $cumulativePenalties = Penalty::where('rule_type', 'cumulative_late')->get();
        foreach ($cumulativePenalties as $penalty) {
        // تحديد الفترة الزمنية
        $lateQuery = Attendance::where('employee_id', $employee->id)
        ->where('status', 'late');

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

        // التحقق من أحدث جزاء تراكمي في الفترة
        $latestCumulativePenalty = EmployeePenalty::where('employee_id', $employee->id)
        ->where('penalty_id', $penalty->id)
        ->whereMonth('applied_date', $date->month)
        ->whereYear('applied_date', $date->year)
        ->latest('applied_date')
        ->first();

        if ($latestCumulativePenalty) {
        // إذا وُجد جزاء تراكمي سابق، احسب التأخيرات بعد تاريخ تطبيقه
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

        // حذف الجزاءات الفردية إذا كانت السياسة delete
        if ($penaltyPolicy === 'delete') {
        EmployeePenalty::where('employee_id', $employee->id)
        ->whereMonth('applied_date', $date->month)
        ->whereYear('applied_date', $date->year)
        ->whereHas('penalty', function ($query) {
        $query->where('rule_type', 'single_late');
        })
        ->delete();
        }

        // تسجيل العملية
        Log::info("تم تطبيق جزاء تراكمي", [
        'employee_id' => $employee->id,
        'attendance_id' => $attendance->id,
        'penalty_id' => $penalty->id,
        'amount' => $amount,
        'late_count' => $lateCount,
        'penalty_policy' => $penaltyPolicy,
        ]);
        }
        }
        }

        // جزاء الغياب
        if ($attendance->status === 'absent') {
        $penaltyAmount = round($dailyRate * $absenceDeduction * $penaltyMultiplier, 2);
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

        // تطبيق مكافآت العمل الإضافي
        if ($enableOvertimeBonus && $attendance->overtime_minutes > 0) {
        $overtimeHours = $attendance->overtime_minutes / 60;
        $roundedOvertimeHours = round($overtimeHours, 2);
        $bonusAmount = round($hourlyRate * $overtimeMultiplier * $overtimeHours, 2);
        EmployeeBonus::create([
        'employee_id' => $employee->id,
        'bonus_type' => 'overtime',
        'attendance_id' => $attendance->id,
        'amount' => $bonusAmount,
        'applied_date' => $date,
        'notes' => "عمل إضافي: {$roundedOvertimeHours} ساعة",
        ]);
        }

        // تطبيق مكافآت العمل في الإجازات
        if ($enableHolidayBonus && $isHoliday && $attendance->status === 'present' && $attendance->check_in &&
        $attendance->check_out) {
        try {
        $checkInTime = Carbon::parse($attendance->check_in);
        $checkOutTime = Carbon::parse($attendance->check_out);
        if ($checkOutTime < $checkInTime) { Log::warning('Check-out before check-in detected', [ 'attendance_id'=>
            $attendance->id,
            'employee_id' => $employee->id,
            'date' => $attendance->date,
            'check_in' => $attendance->check_in,
            'check_out' => $attendance->check_out,
            ]);
            return;
            }
            $workedHours = $checkOutTime->diffInHours($checkInTime, true);
            Log::info('Holiday Bonus Calculation', [
            'attendance_id' => $attendance->id,
            'employee_id' => $employee->id,
            'date' => $attendance->date,
            'check_in' => $attendance->check_in,
            'check_out' => $attendance->check_out,
            'worked_hours' => $workedHours,
            'min_holiday_hours' => $minHolidayHours,
            'hourly_rate' => $hourlyRate,
            'holiday_multiplier' => $holidayMultiplier,
            'is_holiday' => $isHoliday,
            'enable_holiday_bonus' => $enableHolidayBonus,
            ]);
            if ($workedHours >= $minHolidayHours) {
            $bonusAmount = round($hourlyRate * $holidayMultiplier * $workedHours, 2);
            if ($bonusAmount > 0) {
            EmployeeBonus::create([
            'employee_id' => $employee->id,
            'bonus_type' => 'holiday',
            'attendance_id' => $attendance->id,
            'amount' => $bonusAmount,
            'applied_date' => $date,
            'notes' => "عمل في إجازة: {$workedHours} ساعة",
            ]);
            Log::info('Holiday Bonus Created', [
            'attendance_id' => $attendance->id,
            'amount' => $bonusAmount,
            ]);
            } else {
            Log::warning('Holiday Bonus not created due to zero amount', [
            'attendance_id' => $attendance->id,
            'hourly_rate' => $hourlyRate,
            'holiday_multiplier' => $holidayMultiplier,
            'worked_hours' => $workedHours,
            ]);
            }
            } else {
            Log::info('Holiday Bonus Skipped: Insufficient Worked Hours', [
            'attendance_id' => $attendance->id,
            'worked_hours' => $workedHours,
            'min_holiday_hours' => $minHolidayHours,
            ]);
            }
            } catch (\Exception $e) {
            Log::error('Failed to create holiday bonus', [
            'attendance_id' => $attendance->id,
            'employee_id' => $employee->id,
            'date' => $date,
            'error' => $e->getMessage(),
            ]);
            }
            }

            // تسجيل العملية لتتبع الأخطاء
            Log::info('تطبيق الجزاءات والمكافآت', [
            'attendance_id' => $attendance->id,
            'is_holiday' => $isHoliday,
            'status' => $attendance->status,
            'worked_hours' => isset($workedHours) ? $workedHours : null,
            'penalty_amount' => isset($penaltyAmount) ? $penaltyAmount : null,
            'bonus_amount' => isset($bonusAmount) ? $bonusAmount : null,
            ]);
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
            * التحقق مما إذا كان التاريخ إجازة أسبوعية أو رسمية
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

            // التحقق من وجود إجازة معتمدة
            $hasLeave = LeaveRequest::where('employee_id', $employeeId)
            ->where('start_date', '<=', $date) ->where('end_date', '>=', $date)
                ->where('status', 'approved')
                ->exists();

                if ($hasLeave) {
                return response()->json([
                'exists' => true,
                'can_check_out' => false,
                'message' => 'هذا الموظف لديه إجازة معتمدة في التاريخ المحدد.'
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

                $query = Attendance::where('employee_id', $employeeId)->whereDate('date', $date);

                if ($attendanceId) {
                $query->where('id', '!=', $attendanceId);
                }

                $attendance = $query->first();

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
                $employeeId = $request->input('employee_id');
                $month = $request->input('month'); // تنسيق: YYYY-MM
                $date = Carbon::createFromFormat('Y-m', $month);

                $lateCount = Attendance::where('employee_id', $employeeId)
                ->where('status', 'late')
                ->whereMonth('date', $date->month)
                ->whereYear('date', $date->year)
                ->count();

                return response()->json(['late_count' => $lateCount]);
                }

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
                'holidayName' => $holiday->name ?? 'إجازة رسمية'
                ]);
                }

                return response()->json([
                'isHoliday' => false
                ]);
                }

                public function receiveFingerprintData(Request $request)
                {
                $validated = $request->validate([
                'employee_id' => 'required|exists:employees,id',
                'timestamp' => 'required|date_format:Y-m-d H:i:s',
                'action' => 'required|in:check_in,check_out',
                ]);

                $employee = Employee::findOrFail($validated['employee_id']);
                $date = Carbon::parse($validated['timestamp'])->toDateString();
                $time = Carbon::parse($validated['timestamp'])->toTimeString();

                // تسجيل البيانات في FingerprintLog
                FingerprintLog::create([
                'employee_id' => $validated['employee_id'],
                'timestamp' => $validated['timestamp'],
                'action' => $validated['action'],
                'processed' => false,
                ]);

                // معالجة البيانات لإنشاء أو تحديث سجل في Attendance
                if ($validated['action'] === 'check_in') {
                // التحقق من عدم وجود سجل في نفس التاريخ
                $exists = Attendance::where('employee_id', $validated['employee_id'])
                ->whereDate('date', $date)
                ->exists();

                if (!$exists) {
                $shift = $employee->shift;
                if (!$shift) {
                Log::error('No shift assigned for employee', ['employee_id' => $validated['employee_id']]);
                return response()->json(['error' => 'لم يتم تعيين شيفت لهذا الموظف'], 400);
                }

                $data = [
                'employee_id' => $validated['employee_id'],
                'date' => $date,
                'check_in' => Carbon::parse($time)->format('H:i'),
                'check_out' => null,
                'status' => 'present',
                'late_minutes' => 0,
                'absence_minutes' => null,
                'overtime_minutes' => null,
                ];

                // حساب دقائق التأخير
                $checkInTime = Carbon::createFromFormat('H:i', $data['check_in']);
                $shiftStartTime = Carbon::createFromFormat('H:i', $shift->start_time);
                $lateThreshold = Penalty::whereIn('rule_type', ['single_late', 'cumulative_late'])
                ->min('late_threshold') ?? 5;

                if ($checkInTime > $shiftStartTime) {
                $data['late_minutes'] = $checkInTime->diffInMinutes($shiftStartTime, true);
                if ($data['late_minutes'] >= $lateThreshold) {
                $data['status'] = 'late';
                }
                }

                Attendance::create($data);
                }
                } elseif ($validated['action'] === 'check_out') {
                // تحديث سجل موجود
                $attendance = Attendance::where('employee_id', $validated['employee_id'])
                ->whereDate('date', $date)
                ->whereNotNull('check_in')
                ->whereNull('check_out')
                ->first();

                if ($attendance) {
                $shift = $employee->shift;
                if ($shift) {
                $attendance->check_out = Carbon::parse($time)->format('H:i');
                $metrics = $this->calculateAttendanceMetrics(
                $attendance->check_in,
                $attendance->check_out,
                $shift->start_time,
                $shift->end_time
                );

                $attendance->status = $metrics['status'];
                $attendance->late_minutes = $metrics['late_minutes'];
                $attendance->absence_minutes = $metrics['absence_minutes'];
                $attendance->overtime_minutes = $metrics['overtime_minutes'];
                $attendance->save();

                $this->applyBonusesAndPenalties(
                $attendance,
                $employee,
                $shift,
                Carbon::parse($date)
                );
                }
                }
                }

                // تحديث حالة السجل في FingerprintLog إلى processed
                FingerprintLog::where('employee_id', $validated['employee_id'])
                ->where('timestamp', $validated['timestamp'])
                ->update(['processed' => true]);

                return response()->json(['message' => 'تم استقبال بيانات البصمة بنجاح']);
                }
                }