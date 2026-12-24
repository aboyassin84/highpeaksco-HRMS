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
use Illuminate\Support\Facades\Validator;


// الكنتروللر الحالى غير مستخدم 
// موجود فقط لمراجعة النظام القديم احتياطي


class FingerPrintLogController extends Controller
{
    protected $attendanceController;

    public function __construct(AttendanceController $attendanceController)
    {
            $this->attendanceController = app(AttendanceController::class);

    }


/**
 * استقبال بيانات البصمة من جهاز البصمة ومعالجتها فورًا في Attendance
 */
/**
 * استقبال بيانات البصمة من جهاز البصمة ومعالجتها فورًا في Attendance
 */
public function receiveFingerprintData(Request $request)
{
    $attendances = $request->input('attendances', []);


    // استرجاع التوكين من الطلب مع تنظيفه
    $receivedToken = trim($request->header('Authorization') ?? trim($request->input('token')));
    $cleanedReceivedToken = preg_replace('/^Bearer\s+/i', '', $receivedToken);
    $validToken = trim(env('FINGERPRINT_DEVICE_TOKEN'));

    // تسجيل تفاصيل التحقق
    

    // تحقق مطابقة التوكن
    if (empty($cleanedReceivedToken) || $cleanedReceivedToken !== $validToken) {
        Log::error('Token Mismatch:', [
            'received' => $cleanedReceivedToken,
            'expected' => $validToken,
            'match' => 'no'
        ]);
        return response()->json([
            'error' => 'توكين غير صالح أو مفقود',
            'details' => 'الرمز المميز المقدم لا يتطابق مع الرمز المتوقع'
        ], 401);
    }

    // تسجيل متغيرات البيئة (للمساعدة في التصحيح)
    Log::info('Environment Variables:', [
        'FINGERPRINT_DEVICE_TOKEN' => env('FINGERPRINT_DEVICE_TOKEN'),
        'APP_ENV' => env('APP_ENV')
    ]);


    try {
        $projectId = $request->input('project_id');
        if (!$projectId) {
            return response()->json([
                'error' => 'يجب تحديد رقم المشروع (project_id)'
            ], 422);
        }

        // معالجة البصمات إذا كانت موجودة
        $responses = [];
        if (!empty($attendances)) {
            $transformedData = $this->transformAndValidateData($request);
            $responses = $this->processFingerprintEntries($transformedData);
        } else {
            Log::warning('Received empty fingerprint request', [
                'time' => now()->toDateTimeString(),
                'project_id' => $projectId,
                'client_ip' => $request->ip()
            ]);
        }

        // ⚡️ التصحيح الأساسي: نتحقق من وجود موظفين *تم تحديثهم فعلاً* خلال آخر 24 ساعة
        $recentlyUpdatedEmployees = Employee::where('project_id', $projectId)
            ->where('is_active', true)
            ->where('updated_at', '>=', Carbon::now()->subHours(24))
            ->exists();

        $finalResponse = [
            'fingerprint_status' => empty($attendances)
                ? 'No attendance data to process'
                : 'تم معالجة ' . count($responses) . ' بصمة بنجاح',
            'total_processed' => count($responses),
        ];

        // ⚡️ إذا وُجد موظفون محدثون → نُرجع فقط الموظفين المحدثين (ليس كل النشطين!)
        if ($recentlyUpdatedEmployees) {
            $employees = Employee::select('id', 'name', 'project_id')
                ->with([
                    'project' => function ($query) {
                        $query->select('id', 'name');
                    }
                ])
                ->where('project_id', $projectId)
                ->where('is_active', true)
                ->where('updated_at', '>=', Carbon::now()->subHours(24)) // ← 👈 هذا هو التصحيح الأساسي
                ->orderByDesc('updated_at')
                ->get();

            $finalResponse['employees_update'] = true;
            $finalResponse['employees'] = $employees->map(function ($emp) {
                return [
                    'id' => $emp->id,
                    'name' => $emp->name,
                    'project' => $emp->project ? $emp->project->name : null
                ];
            });

            
        } else {
            $finalResponse['employees_update'] = false;
            Log::info('No recently updated employees. Skipping employee sync.', [
                'project_id' => $projectId
            ]);
        }

        return response()->json($finalResponse);

    } catch (\Exception $e) {
        Log::error('Error in receiveFingerprintData', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        return response()->json([
            'error' => 'خطأ داخلي في الخادم',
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
                    'Timestamp' => Carbon::parse($entry['timestamp'])->format('Y-m-d H:i:s'),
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
            $rawTimestamp = trim($entry['Timestamp']);
            $timestamp = $this->parseTimestamp($rawTimestamp);
            $date = $timestamp->toDateString();
            $time = $timestamp->format('H:i');

            $employee = $this->validateEmployee($entry['UserID'], $timestamp);
            $shift = $this->validateEmployeeShift($employee);

            // تعريف shiftStart و shiftEnd هنا لاستخدامها في التصحيح
            $shiftStart = Carbon::createFromFormat('H:i', substr($shift->start_time, 0, 5));
            $shiftEnd = $shift->end_time ? Carbon::createFromFormat('H:i', substr($shift->end_time, 0, 5)) : null;
            $currentTime = Carbon::createFromFormat('H:i', $time);

           // ⭐ الحل الشامل: معالجة الانصراف بعد منتصف الليل لجميع الشيفتات
 
 // ⭐ معالجة الانصراف: حالتان ذكيتان
if ($entry['State'] === 0) { // check_out فقط
    $checkOutHour = $currentTime->hour;
    $originalDate = $date; // نحتفظ بالتاريخ الأصلي قبل أي تعديل

    // الحالة 1: الانصراف بين منتصف الليل و 6 صباحًا (المنطق الحالي)
    if ($checkOutHour >= 0 && $checkOutHour < 6) {
        // ابحث عن آخر حضور للموظف في اليومين الماضيين
        $lastCheckIn = FingerprintLog::where('employee_id', $entry['UserID'])
            ->where('action', 'check_in')
            ->where('timestamp', '<=', $timestamp->format('Y-m-d H:i:s'))
            ->orderBy('timestamp', 'desc')
            ->first();
            
        if ($lastCheckIn) {
            $lastCheckInTime = Carbon::parse($lastCheckIn->timestamp);
            if ($timestamp->diffInHours($lastCheckInTime, true) < 24) {
                $date = $lastCheckInTime->toDateString();
               
            }
        } else {
            $date = $timestamp->copy()->subDay()->toDateString();
           
        }
    }
    // الحالة 2: الانصراف بعد 6 صباحًا، لكنه قريب من نهاية شيفت اليوم السابق
    else {
        // ابحث عن آخر سجل حضور غير مغلق في يوم سابق
        $openAttendance = Attendance::where('employee_id', $entry['UserID'])
            ->whereNotNull('check_in')
            ->whereNull('check_out')
            ->where('date', '<', $originalDate) // فقط الأيام السابقة
            ->orderBy('date', 'desc')
            ->first();

        if ($openAttendance) {
            $employee = Employee::with('shift')->findOrFail($entry['UserID']);
            $shift = $employee->shift;

            if ($shift && $shift->end_time) {
                // وقت نهاية الشيفت في يوم الحضور
                $shiftEnd = Carbon::parse($openAttendance->date . ' ' . $shift->end_time);
                
                $shiftEnd = Carbon::parse($openAttendance->date . ' ' . $shift->end_time);

    // إذا كان الشيفت ليلي (ينتهي في اليوم التالي)
    if ($shiftEnd->lte($shiftStart)) {
        $shiftEnd->addDay();
    }

                $actualCheckOut = Carbon::parse($rawTimestamp);

                // إذا كان الانصراف بعد نهاية الشيفت، لكن ضمن  10 ساعات
                if ($actualCheckOut->greaterThanOrEqualTo($shiftEnd) 
                    && $actualCheckOut->diffInHours($shiftEnd, true) <= 10) {

                    $date = $openAttendance->date; // ← غيّر التاريخ إلى يوم الحضور

                   
                }
            }
        }
    }
}
             $hasLeave = LeaveRequest::where('employee_id', $entry['UserID'])
                ->where('start_date', '<=', $date)
                ->where('end_date', '>=', $date)
                ->where('status', 'approved')
                ->exists();

            if ($hasLeave) {
                throw new \Exception('لا يمكن تسجيل حضور لهذا الموظف في هذا التاريخ لأنه في إجازة مُعتمدة');
            }

            $lastFingerprint = FingerprintLog::where('employee_id', $entry['UserID'])
                ->whereDate('timestamp', $date)
                ->orderBy('timestamp', 'desc')
                ->first();

            if ($lastFingerprint) {
                $lastTimestamp = Carbon::parse($lastFingerprint->timestamp);
                if ($timestamp->diffInMinutes($lastTimestamp, true) < 60) {
                    Log::warning('Duplicate fingerprint within one hour ignored', [
                        'employee_id' => $entry['UserID'],
                        'timestamp' => $timestamp,
                        'last_timestamp' => $lastTimestamp
                    ]);
                    throw new \Exception('بصمة مكررة خلال ساعة، تم تجاهلها');
                }
            }

            // إعادة استخدام shiftStart و shiftEnd (تم تعريفها سابقًا)
            $shiftDurationMinutes = $shiftEnd ? $shiftStart->diffInMinutes($shiftEnd, true) : 480;
            $halfShiftDuration = $shiftDurationMinutes / 2;

            $existingAttendance = Attendance::where('employee_id', $employee->id)
                ->whereDate('date', $date)
                ->whereNotNull('check_in')
                ->whereNull('check_out')
                ->first();

            $action = null;
            if ($existingAttendance) {
                $action = 'check_out';
            } else {
                if ($currentTime->diffInMinutes($shiftStart, true) <= $halfShiftDuration || !$shiftEnd) {
                    $action = 'check_in';
                } else {
                    $action = 'check_out';
                }
            }

            // if ($action === 'check_in') {
            //     $this->checkForDuplicateCheckIn($entry['UserID'], $timestamp, $date);
            // }

            $fingerprintLog = FingerprintLog::create([
                'employee_id' => $entry['UserID'],
                'timestamp' => $rawTimestamp,
                'action' => $action,
                'device_ip' => $entry['DeviceIP'],
                'processed' => true,
            ]);

            if ($action === 'check_in') {
                $this->processCheckIn($employee, $shift, $date, $time);
            } else {
                $attendance = Attendance::where('employee_id', $employee->id)
                    ->whereDate('date', $date)
                    ->whereNull('check_out')
                    ->first();

                if ($attendance) {
                    $this->processCheckOut($employee, $shift, $date, $time);
                } else {
                    // معالجة تسجيل خروج بدون دخول
                    $metrics = $this->attendanceController->calculateAttendanceMetrics(
                        null,
                        $time,
                        substr($shift->start_time, 0, 5),
                        substr($shift->end_time, 0, 5),
                        Carbon::parse($date)
                    );

                    // تحديد الحالة بناءً على وقت الخروج
                    $status = 'early_departure'; // افتراضيًا انصراف مبكر
                    $absenceMinutes = $shiftDurationMinutes; // افتراض غياب كامل الوردية
                    if ($shiftEnd) {
                        $checkOutTime = Carbon::createFromFormat('H:i', $time);
                        $absenceMinutes = $shiftStart->diffInMinutes($checkOutTime, true); // دقائق العمل الفعلية
                        // إذا كان الخروج في نهاية الوردية أو بعدها (بحد أقصى 30 دقيقة)
                        if ($checkOutTime->diffInMinutes($shiftEnd, true) <= 30 || $checkOutTime >= $shiftEnd) {
                            $status = 'present'; // حضور عادي
                            $absenceMinutes = 0; // لا غياب
                        }
                    }

                    $attendance = Attendance::updateOrCreate(
                        [
                            'employee_id' => $employee->id,
                            'date' => $date
                        ],
                        [
                            'check_in' => null,
                            'check_out' => $time,
                            'status' => $metrics['status'] ?? $status,
                            'late_minutes' => $metrics['late_minutes'] ?? 0,
                            'absence_minutes' => $metrics['absence_minutes'] ?? $absenceMinutes,
                            'overtime_minutes' => $metrics['overtime_minutes'] ?? 0,
                            'notes' => 'انصراف عبر البصمة بدون حضور'
                        ]
                    );

                    $this->attendanceController->applyBonusesAndPenalties(
                        $attendance,
                        $employee,
                        $shift,
                        Carbon::parse($date)
                    );
                }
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
    protected function validateEmployeeShift($employee)
    {
        $shift = $employee->shift;
        if (!$shift) {
            Log::error('No shift assigned for employee', [
                'employee_id' => $employee->id
            ]);
            throw new \Exception('لم يتم تعيين شيفت لهذا الموظف');
        }
        
        return $shift;
    }

    /**
     * دالة مساعدة للتحقق من تكرار تسجيلات الدخول
     */
protected function checkForDuplicateCheckIn($employeeId, $timestamp, $date)
{
    // نشوف إذا كان في سجل حضور له check_in فعلي
    $hasValidCheckIn = Attendance::where('employee_id', $employeeId)
        ->whereDate('date', $date)
        ->whereNotNull('check_in')
        ->exists();

    if ($hasValidCheckIn) {
        Log::warning('Valid check_in already exists for this date', [
            'employee_id' => $employeeId,
            'date' => $date
        ]);
        throw new \Exception('يوجد سجل حضور لهذا الموظف في هذا التاريخ.');
    }
}
    /**
     * دالة مساعدة لمعالجة تسجيلات الدخول
     */
protected function processCheckIn($employee, $shift, $date, $time)
{
    $exists = Attendance::where('employee_id', $employee->id)
        ->whereDate('date', $date)
        ->whereNotNull('check_in')
        ->exists();

    if (!$exists) {
        $startTime = substr($shift->start_time, 0, 5);
        $endTime = $shift->end_time ? substr($shift->end_time, 0, 5) : null;

        $metrics = $this->attendanceController->calculateAttendanceMetrics(
            $time,
            null,
            $startTime,
            $endTime,
            Carbon::parse($date)
        );

        // اقرأ check_out القديم لو موجود
        $oldCheckOut = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $date)
            ->value('check_out');

        // تحديث أو إنشاء السجل
        $attendance = Attendance::updateOrCreate(
            [
                'employee_id' => $employee->id,
                'date' => $date
            ],
            [
                'check_in' => $time,
                'check_out' => $oldCheckOut,
                'status' => $metrics['status'],
                'late_minutes' => $metrics['late_minutes'],
                'absence_minutes' => $metrics['absence_minutes'],
                'overtime_minutes' => $metrics['overtime_minutes'],
                'notes' => 'حضور عبر البصمة'
            ]
        );

        // تطبيق المكافآت والجزاءات
        $this->attendanceController->applyBonusesAndPenalties(
            $attendance,
            $employee,
            $shift,
            Carbon::parse($date)
        );

       
    } else {
        Log::info('Attendance already exists, skipping duplicate check_in', [
            'employee_id' => $employee->id,
            'date' => $date
        ]);
        // ⚠️ مهم: ما ترميش exception، سيبها تعدي
    }
}

    /**
     * دالة مساعدة لمعالجة تسجيلات الخروج
     */
    protected function processCheckOut($employee, $shift, $date, $time)
    {
        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $date)
            ->whereNotNull('check_in')
            ->whereNull('check_out')
            ->first();

        if ($attendance) {
            $attendance->check_out = $time;
            $metrics = $this->attendanceController->calculateAttendanceMetrics(
                $attendance->check_in,
                $attendance->check_out,
                substr($shift->start_time, 0, 5),
                substr($shift->end_time, 0, 5),
                Carbon::parse($date)
            );

            $attendance->status = $metrics['status'];
            $attendance->late_minutes = $metrics['late_minutes'];
            $attendance->absence_minutes = $metrics['absence_minutes'];
            $attendance->overtime_minutes = $metrics['overtime_minutes'];
            $attendance->notes = 'انصراف عبر البصمة';
            $attendance->save();

            // تطبيق المكافآت والجزاءات
            $this->attendanceController->applyBonusesAndPenalties(
                $attendance,
                $employee,
                $shift,
                Carbon::parse($date)
            );

            
        } else {
            Log::warning('No matching attendance record found for check_out', [
                'employee_id' => $employee->id,
                'date' => $date
            ]);
        }
    }
    
public function getProjectDailySummary(Request $request)
{
    // ✅ التحقق من التوكن
    $receivedToken = trim($request->header('Authorization') ?? trim($request->input('token')));
    $cleanedReceivedToken = preg_replace('/^Bearer\s+/i', '', $receivedToken);
    $validToken = trim(env('FINGERPRINT_DEVICE_TOKEN'));
    if (empty($cleanedReceivedToken) || $cleanedReceivedToken !== $validToken) {
        return response()->json(['error' => 'توكين غير صالح أو مفقود'], 401);
    }

    $projectId = $request->query('project_id');
    $date = $request->query('date', now()->toDateString());

    if (!$projectId) {
        return response()->json(['error' => 'رقم المشروع (project_id) مطلوب'], 422);
    }

    try {
        // 🔹 1. عدد الموظفين العاديين النشطين (غير VIP) ومفيش عندهم إجازة معتمدة في اليوم ده
        $totalEmployee = Employee::where('project_id', $projectId)
            ->where('is_active', true)
            ->where('employee_type', '!=', 'vip') // ⭐ إضافة: استبعاد VIP
            ->whereDoesntHave('leaveRequests', function ($query) use ($date) {
                $query->where('status', 'approved')
                      ->where('start_date', '<=', $date)
                      ->where('end_date', '>=', $date);
            })
            ->count();

        // 🔹 2. عدد اللي بصموا حضور (عاديين فقط - غير VIP)
        $checkInCount = Attendance::whereDate('date', $date)
            ->whereNotNull('check_in')
            ->join('employees', 'attendances.employee_id', '=', 'employees.id')
            ->where('employees.project_id', $projectId)
            ->where('employees.employee_type', '!=', 'vip') // ⭐ إضافة: استبعاد VIP
            ->count();

        // 🔹 3. عدد اللي بصموا انصراف (عاديين فقط - غير VIP)
        $checkOutCount = Attendance::whereDate('date', $date)
            ->whereNotNull('check_out')
            ->join('employees', 'attendances.employee_id', '=', 'employees.id')
            ->where('employees.project_id', $projectId)
            ->where('employees.employee_type', '!=', 'vip') // ⭐ إضافة: استبعاد VIP
            ->count();

        $totalattendances = $checkInCount + $checkOutCount;

        return response()->json([
            'date' => $date,
            'project_id' => (int) $projectId,
            'totalEmployee' => $totalEmployee,
            'check_in_count' => $checkInCount,
            'check_out_count' => $checkOutCount,
            'totalattendances' => $totalattendances
        ]);
    } catch (\Exception $e) {
        Log::error('Error in getProjectDailySummary', [
            'project_id' => $projectId,
            'date' => $date,
            'error' => $e->getMessage()
        ]);
        return response()->json(['error' => 'حدث خطأ أثناء جلب البيانات'], 500);
    }
}
}
