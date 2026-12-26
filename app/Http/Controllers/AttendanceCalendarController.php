<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Holiday;
use App\Models\LeaveRequest;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Shift;
use App\Services\ApprovalLockService;
use App\Support\HrmsPermission;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AttendanceCalendarController extends Controller
{
    public function __construct(private AttendanceController $attendance)
    {
    }

    public function index()
    {
        HrmsPermission::ensureActionPermissions();
        HrmsPermission::grantCatalogToAdmins();
        $this->authorizeView();

        $user = Auth::user();
        $projectIds = $this->accessibleProjectIds();
        $projects = empty($projectIds)
            ? collect()
            : Project::whereIn('id', $projectIds)->orderBy('name')->get(['id', 'name']);

        return view('attendance.calendar', [
            'projects' => $projects,
            'statuses' => $this->statuses(),
            'month' => now()->timezone(config('app.timezone'))->format('Y-m'),
            'canCreate' => $this->canCreate(),
        ]);
    }

    public function employees(Request $request)
    {
        $this->authorizeView();
        $projectId = $request->integer('project_id');
        abort_unless($this->canAccessProject($projectId), 403);

        $employees = Employee::query()
            ->where('project_id', $projectId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'job_title', 'job_number', 'hire_date']);

        return response()->json(['employees' => $employees]);
    }

    public function data(Request $request)
    {
        $this->authorizeView();
        $projectId = $request->integer('project_id');
        $employeeId = $request->integer('employee_id');
        $month = (string) $request->query('month');
        abort_unless($this->canAccessProject($projectId), 403);
        abort_unless(preg_match('/^\d{4}-\d{2}$/', $month), 422);

        $employee = Employee::with('shift')
            ->where('project_id', $projectId)
            ->findOrFail($employeeId);

        $start = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        $today = now()->timezone(config('app.timezone'))->startOfDay();
        $hireDate = $employee->hire_date ? Carbon::parse($employee->hire_date)->startOfDay() : null;

        $records = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(fn ($row) => Carbon::parse($row->date)->toDateString());

        $leaves = LeaveRequest::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', $end)
            ->whereDate('end_date', '>=', $start)
            ->get();

        $holidays = Holiday::whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(fn ($row) => Carbon::parse($row->date)->toDateString());

        $weeklyHoliday = Setting::getWeeklyHoliday() ?: 'Friday';
        $lock = app(ApprovalLockService::class);
        $locked = $lock->isLocked($projectId, $start->toDateString())
            || $lock->isEmployeeLocked($employee->id, $start->toDateString());

        $gridStart = $start->copy()->startOfWeek(Carbon::SATURDAY);
        $gridEnd = $end->copy()->endOfWeek(Carbon::FRIDAY);

        $days = [];
        for ($day = $gridStart->copy(); $day->lte($gridEnd); $day->addDay()) {
            $date = $day->toDateString();
            $inMonth = $day->month === $start->month;
            $record = $records->get($date);
            $holiday = $holidays->get($date);
            $approvedLeave = $leaves->first(fn ($leave) => $day->betweenIncluded($leave->start_date, $leave->end_date));
            $weekMethod = 'is'.ucfirst(strtolower($weeklyHoliday));
            $isWeeklyOff = method_exists($day, $weekMethod) ? $day->{$weekMethod}() : false;
            $isFriday = $day->isFriday();
            $beforeHire = $hireDate && $day->lt($hireDate);
            $future = $day->gt($today);
            $closedDay = $isFriday || $isWeeklyOff;
            $missing = $inMonth && !$record && !$beforeHire && !$closedDay;
            $canWrite = $this->canCreate();
            $editable = $inMonth && $record && !$locked && !$closedDay && !$approvedLeave && !$beforeHire && $canWrite;

            $days[] = [
                'date' => $date,
                'day' => $day->day,
                'in_month' => $inMonth,
                'weekday' => $day->locale('ar')->isoFormat('ddd'),
                'missing' => $missing,
                'selectable' => $missing && !$locked && !$approvedLeave && $canWrite,
                'editable' => $editable,
                'future' => $future,
                'before_hire' => (bool) $beforeHire,
                'holiday' => $holiday?->name,
                'weekly_off' => $closedDay,
                'approved_leave' => $approvedLeave ? true : false,
                'record' => $record ? [
                    'status' => $record->status,
                    'status_label' => Attendance::getStatusName($record->status),
                    'check_in' => $record->check_in ? substr((string) $record->check_in, -8, 5) : null,
                    'check_out' => $record->check_out ? substr((string) $record->check_out, -8, 5) : null,
                ] : null,
            ];
        }

        $shift = $this->attendance->getShiftForDate($employee, $start);

        return response()->json([
            'employee' => [
                'id' => $employee->id,
                'name' => $employee->name,
                'job_title' => $employee->job_title,
                'hire_date' => $employee->hire_date,
            ],
            'shift' => $shift ? [
                'name' => $shift->name,
                'start' => substr((string) $shift->start_time, 0, 5),
                'end' => $shift->end_time ? substr((string) $shift->end_time, 0, 5) : null,
            ] : null,
            'locked' => $locked,
            'can_create' => $this->canCreate(),
            'can_edit' => $this->canCreate(),
            'missing_count' => collect($days)->where('missing', true)->count(),
            'days' => $days,
        ]);
    }

    public function store(Request $request)
    {
        abort_unless($this->canCreate(), 403);

        $data = $request->validate([
            'project_id' => 'required|integer',
            'employee_id' => 'required|integer',
            'mode' => 'nullable|in:fill,edit',
            'entries' => 'nullable|array',
            'entries.*.date' => 'required_with:entries|date_format:Y-m-d',
            'entries.*.status' => 'required_with:entries|in:present,absent,late,early_leave,leave,sick_leave,unpaid_leave,on_mission',
            'days' => 'nullable|array|min:1',
            'days.*' => 'date_format:Y-m-d',
            'status' => 'nullable|in:present,absent,late,early_leave,leave,sick_leave,unpaid_leave,on_mission',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i',
            'notes' => 'nullable|string|max:500',
        ]);

        abort_unless($this->canAccessProject((int) $data['project_id']), 403);

        $employee = Employee::with('shift')
            ->where('project_id', $data['project_id'])
            ->findOrFail($data['employee_id']);

        $entries = $data['entries'] ?? [];
        if ($entries === [] && !empty($data['days']) && !empty($data['status'])) {
            $entries = array_map(fn ($day) => ['date' => $day, 'status' => $data['status']], $data['days']);
        }
        if ($entries === []) {
            return response()->json(['success' => false, 'message' => 'حدد أيامًا للتسجيل.'], 422);
        }

        $mode = ($data['mode'] ?? 'fill') === 'edit' ? 'edit' : 'fill';
        $lock = app(ApprovalLockService::class);
        $created = 0;
        $updated = 0;
        $errors = [];

        DB::beginTransaction();
        try {
            foreach ($entries as $entry) {
                $dateStr = $entry['date'];
                $status = $entry['status'];
                $needsTimes = in_array($status, ['present', 'late', 'early_leave'], true);
                $date = Carbon::parse($dateStr)->startOfDay();
                if ($lock->isLocked($employee->project_id, $date->toDateString())
                    || $lock->isEmployeeLocked($employee->id, $date->toDateString())) {
                    $errors[] = $dateStr.' — الشهر مقفل.';
                    continue;
                }
                if ($date->isFriday()) {
                    $errors[] = $dateStr.' — الجمعة غير مسموح بتسجيلها.';
                    continue;
                }
                if ($employee->hire_date && $date->lt(Carbon::parse($employee->hire_date)->startOfDay())) {
                    $errors[] = $dateStr.' — قبل تاريخ التعيين.';
                    continue;
                }

                $existing = Attendance::where('employee_id', $employee->id)->whereDate('date', $date)->first();
                if ($existing && $mode !== 'edit') {
                    $errors[] = $dateStr.' — يوجد سجل حضور.';
                    continue;
                }
                if (LeaveRequest::where('employee_id', $employee->id)->where('status', 'approved')
                    ->whereDate('start_date', '<=', $date)->whereDate('end_date', '>=', $date)->exists()) {
                    $errors[] = $dateStr.' — إجازة معتمدة.';
                    continue;
                }

                $shift = $this->attendance->getShiftForDate($employee, $date);
                if (!$shift && $needsTimes) {
                    $errors[] = $dateStr.' — لا يوجد شيفت.';
                    continue;
                }

                $row = [
                    'employee_id' => $employee->id,
                    'date' => $date->toDateString(),
                    'check_in' => null,
                    'check_out' => null,
                    'status' => $status,
                    'late_minutes' => 0,
                    'absence_minutes' => 0,
                    'overtime_minutes' => 0,
                    'notes' => $data['notes']
                        ?: ($existing?->notes
                            ?: ($existing ? 'تعديل من تقويم استكمال الحضور' : 'تسجيل من تقويم استكمال الحضور')),
                ];

                if ($needsTimes) {
                    $checkIn = $data['check_in'] ?: substr((string) $shift->start_time, 0, 5);
                    $checkOut = $data['check_out'] ?: ($shift->end_time ? substr((string) $shift->end_time, 0, 5) : null);
                    if (!$checkIn || !$checkOut) {
                        $errors[] = $dateStr.' — وقت الحضور والانصراف مطلوب.';
                        continue;
                    }
                    $metrics = $this->attendance->calculateAttendanceMetrics(
                        $checkIn,
                        $checkOut,
                        substr((string) $shift->start_time, 0, 5),
                        $shift->end_time ? substr((string) $shift->end_time, 0, 5) : null,
                        $date,
                        $status
                    );
                    $row['check_in'] = $checkIn;
                    $row['check_out'] = $checkOut;
                    $row['status'] = $status;
                    $row['late_minutes'] = $metrics['late_minutes'] ?? 0;
                    $row['absence_minutes'] = $metrics['absence_minutes'] ?? 0;
                    $row['overtime_minutes'] = $metrics['overtime_minutes'] ?? 0;
                }

                if ($existing) {
                    $existing->update($row);
                    $attendance = $existing->fresh();
                    $updated++;
                } else {
                    $row['created_by'] = Auth::id();
                    $attendance = Attendance::create($row);
                    $created++;
                }
                if ($shift instanceof Shift) {
                    $this->attendance->applyBonusesAndPenalties($attendance, $employee, $shift, $date);
                }
            }
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'تعذر الحفظ: '.$e->getMessage()], 500);
        }

        $saved = $created + $updated;
        $parts = [];
        if ($created > 0) {
            $parts[] = 'تسجيل '.$created.' يوم';
        }
        if ($updated > 0) {
            $parts[] = 'تعديل '.$updated.' يوم';
        }

        return response()->json([
            'success' => $saved > 0,
            'saved' => $saved,
            'created' => $created,
            'updated' => $updated,
            'errors' => $errors,
            'message' => $saved > 0
                ? 'تم '.implode(' و', $parts).($errors ? ' مع تنبيهات.' : '.')
                : ($errors[0] ?? 'لم يتم حفظ أي يوم.'),
        ], $saved > 0 ? 200 : 422);
    }

    private function authorizeView(): void
    {
        abort_unless(Auth::user() && Auth::user()->can('تقويم استكمال الحضور'), 403);
    }

    private function canCreate(): bool
    {
        $user = Auth::user();

        return (bool) ($user && (
            $user->role === 'admin'
            || $user->can('تقويم استكمال الحضور|إضافة')
            || $user->can('إضافة')
        ));
    }

    private function accessibleProjectIds(): array
    {
        return Auth::user()->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();
    }

    private function canAccessProject(int $projectId): bool
    {
        if ($projectId < 1) {
            return false;
        }

        return in_array($projectId, $this->accessibleProjectIds(), true);
    }

    private function statuses(): array
    {
        return [
            'present' => 'حاضر',
            'late' => 'متأخر',
            'early_leave' => 'انصراف مبكر',
            'absent' => 'غائب',
            'leave' => 'أجازة بمرتب',
            'sick_leave' => 'إجازة مرضية',
            'unpaid_leave' => 'إجازة بدون مرتب',
            'on_mission' => 'مهمة بالخارج',
        ];
    }
}
