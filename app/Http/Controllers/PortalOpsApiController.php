<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\CustodyMaintenanceRequest;
use App\Models\Device;
use App\Models\Employee;
use App\Models\EmployeeDocument;
use App\Models\Holiday;
use App\Models\PortalCompanyBylaw;
use App\Models\PortalEmployeeRequest;
use App\Models\PortalNotificationRecipient;
use App\Models\VehicleAssignment;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PortalOpsApiController extends Controller
{
    private const REQUEST_CATEGORIES = ['leave', 'absence', 'late', 'early_leave'];
    private const LEAVE_TYPES = ['annual', 'sick', 'unpaid', 'other', 'official'];

    public function bylaw(): JsonResponse
    {
        $bylaw = PortalCompanyBylaw::query()->orderByDesc('id')->first();

        return response()->json([
            'success' => true,
            'data' => $bylaw ? [
                'id' => (int) $bylaw->id,
                'title' => (string) ($bylaw->title ?? 'لائحة الشركة'),
                'body' => (string) ($bylaw->body ?? ''),
                'updated_at' => optional($bylaw->updated_at)->format('Y-m-d H:i:s'),
            ] : null,
        ]);
    }

    public function attendance(int $employeeId): JsonResponse
    {
        if ($error = $this->missingEmployee($employeeId)) {
            return $error;
        }

        Carbon::setLocale('ar');
        $monthsData = [];
        $holidayDates = Holiday::query()
            ->whereBetween('date', [
                Carbon::now()->subMonth()->startOfMonth()->toDateString(),
                Carbon::now()->endOfMonth()->toDateString(),
            ])
            ->pluck('date')
            ->mapWithKeys(fn ($holidayDate) => [Carbon::parse($holidayDate)->format('Y-m-d') => true])
            ->all();

        for ($i = 0; $i < 2; $i++) {
            $date = Carbon::now()->subMonths($i);
            $start = $date->copy()->startOfMonth();
            $end = $date->copy()->endOfMonth();
            $limit = $date->isSameMonth(Carbon::now()) ? Carbon::now()->startOfDay() : $end->copy();

            $records = Attendance::query()
                ->where('employee_id', $employeeId)
                ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
                ->get()
                ->keyBy(fn ($row) => Carbon::parse($row->date)->format('Y-m-d'));

            $holidays = $holidayDates;

            $presentCount = 0;
            $lateCount = 0;
            $earlyLeaveCount = 0;
            $absentCount = 0;
            $leaveCount = 0;
            $noRecordCount = 0;
            $weekendCount = 0;
            $days = [];

            for ($day = $start->copy(); $day->lte($limit); $day->addDay()) {
                if ($day->isFriday()) {
                    $weekendCount++;
                    continue;
                }

                $key = $day->format('Y-m-d');
                $mapped = $this->mapAttendanceDay($day, $records->get($key), isset($holidays[$key]));

                if (in_array($mapped['status'], ['weekend', 'holiday'], true)) {
                    continue;
                }
                if ($mapped['status'] === 'absent') {
                    $absentCount++;
                } elseif (in_array($mapped['status'], ['leave', 'sick_leave', 'unpaid_leave'], true)) {
                    $leaveCount++;
                } elseif ($mapped['status'] === 'no_record') {
                    $noRecordCount++;
                } else {
                    $presentCount++;
                    if ($mapped['status'] === 'late' || $mapped['late_minutes'] > 0) {
                        $lateCount++;
                    }
                    if ($mapped['status'] === 'early_leave' || $mapped['early_leave_minutes'] > 0) {
                        $earlyLeaveCount++;
                    }
                }

                $days[] = $mapped;
            }

            $rateBase = $presentCount + $absentCount + $noRecordCount;
            $monthsData[] = [
                'month' => $date->format('Y-m'),
                'month_name' => $date->translatedFormat('F Y'),
                'stats' => [
                    'present' => $presentCount,
                    'late' => $lateCount,
                    'early_leave' => $earlyLeaveCount,
                    'absent' => $absentCount,
                    'leave' => $leaveCount,
                    'no_record' => $noRecordCount,
                    'weekend' => $weekendCount,
                    'total_days' => count($days),
                    'attendance_rate' => $rateBase > 0 ? round($presentCount / $rateBase * 100, 1) : 0,
                ],
                'days' => $days,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $monthsData,
        ]);
    }

    public function requests(int $employeeId): JsonResponse
    {
        if ($error = $this->missingEmployee($employeeId)) {
            return $error;
        }

        $from = now()->subMonth()->startOfMonth()->toDateString();
        $rows = PortalEmployeeRequest::query()
            ->where('employee_id', $employeeId)
            ->where(function ($query) use ($from) {
                $query->whereDate('created_at', '>=', $from)
                    ->orWhereDate('start_date', '>=', $from);
            })
            ->orderByDesc('created_at')
            ->limit(100)
            ->get()
            ->map(fn (PortalEmployeeRequest $row) => $this->requestPayload($row))
            ->values();

        return response()->json([
            'success' => true,
            'data' => $rows,
        ]);
    }

    public function storeRequest(Request $request, int $employeeId): JsonResponse
    {
        $employee = Employee::query()->find($employeeId);
        if (! $employee) {
            return response()->json(['success' => false, 'error' => 'الموظف غير موجود'], 404);
        }

        $category = (string) $request->input('category');
        $isRange = in_array($category, ['leave', 'absence'], true);
        $isTimed = in_array($category, ['late', 'early_leave'], true);
        $minDate = $isRange ? Carbon::tomorrow()->toDateString() : Carbon::today()->toDateString();

        $validated = $request->validate([
            'category' => ['required', Rule::in(self::REQUEST_CATEGORIES)],
            'leave_type' => [
                Rule::requiredIf($category === 'leave'),
                'nullable',
                Rule::in(self::LEAVE_TYPES),
            ],
            'start_date' => ['required', 'date', 'after_or_equal:'.$minDate],
            'end_date' => $isRange
                ? ['required', 'date', 'after_or_equal:start_date']
                : ['nullable', 'date'],
            'request_time' => $isTimed ? ['required', 'date_format:H:i'] : ['nullable'],
            'reason' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        $start = Carbon::parse($validated['start_date'])->toDateString();
        $created = PortalEmployeeRequest::query()->create([
            'employee_id' => $employee->id,
            'project_id' => $employee->project_id,
            'category' => $validated['category'],
            'leave_type' => $category === 'leave' ? ($validated['leave_type'] ?? null) : null,
            'start_date' => $start,
            'end_date' => $isRange ? Carbon::parse($validated['end_date'])->toDateString() : $start,
            'request_time' => $isTimed ? $validated['request_time'] : null,
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'data' => $this->requestPayload($created),
        ], 201);
    }

    public function notifications(Request $request, int $employeeId): JsonResponse
    {
        if ($error = $this->missingEmployee($employeeId)) {
            return $error;
        }

        $search = trim((string) $request->query('q', ''));
        $month = (string) $request->query('month', '');

        $query = PortalNotificationRecipient::query()
            ->join('portal_notifications as n', 'n.id', '=', 'portal_notification_recipients.notification_id')
            ->where('portal_notification_recipients.employee_id', $employeeId);

        if ($search !== '') {
            $query->where(function ($inner) use ($search) {
                $inner->where('n.title', 'like', '%'.$search.'%')
                    ->orWhere('n.body', 'like', '%'.$search.'%');
            });
        }

        if ($month !== '' && $month !== 'all' && preg_match('/^\d{4}-\d{2}$/', $month)) {
            $monthDate = Carbon::createFromFormat('!Y-m', $month);
            $query->whereBetween('n.created_at', [
                $monthDate->copy()->startOfMonth()->toDateTimeString(),
                $monthDate->copy()->endOfMonth()->toDateTimeString(),
            ]);
        }

        $items = $query->orderByDesc('n.created_at')
            ->select([
                'n.id',
                'n.title',
                'n.body',
                'n.created_at',
                'portal_notification_recipients.delivered_at',
                'portal_notification_recipients.read_at',
                'portal_notification_recipients.sent_at',
            ])
            ->limit(200)
            ->get();

        $unread = PortalNotificationRecipient::query()
            ->where('employee_id', $employeeId)
            ->whereNull('read_at')
            ->count();

        return response()->json([
            'success' => true,
            'unread' => $unread,
            'data' => $items,
        ]);
    }

    public function markNotificationsOpened(int $employeeId): JsonResponse
    {
        if ($error = $this->missingEmployee($employeeId)) {
            return $error;
        }

        PortalNotificationRecipient::query()
            ->where('employee_id', $employeeId)
            ->where(function ($query) {
                $query->whereNull('read_at')->orWhereNull('delivered_at');
            })
            ->update([
                'delivered_at' => DB::raw('COALESCE(delivered_at, NOW())'),
                'read_at' => DB::raw('COALESCE(read_at, NOW())'),
                'clicked_at' => DB::raw('COALESCE(clicked_at, NOW())'),
                'updated_at' => now(),
            ]);

        return response()->json(['success' => true]);
    }

    public function markNotificationRead(int $employeeId, int $notificationId): JsonResponse
    {
        if ($error = $this->missingEmployee($employeeId)) {
            return $error;
        }

        PortalNotificationRecipient::query()
            ->where('notification_id', $notificationId)
            ->where('employee_id', $employeeId)
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
                'clicked_at' => now(),
                'updated_at' => now(),
            ]);

        return response()->json(['success' => true]);
    }

    public function documents(int $employeeId): JsonResponse
    {
        if ($error = $this->missingEmployee($employeeId)) {
            return $error;
        }

        $docs = EmployeeDocument::query()
            ->where('employee_id', $employeeId)
            ->orderByDesc('id')
            ->get(['id', 'file_name', 'file_path', 'type', 'description', 'created_at']);

        return response()->json([
            'success' => true,
            'data' => $docs,
        ]);
    }

    public function file(Request $request, int $employeeId): BinaryFileResponse|JsonResponse
    {
        if ($error = $this->missingEmployee($employeeId)) {
            return $error;
        }

        $relative = $this->normalizePath((string) $request->query('path', ''));
        if ($relative === '' || ! $this->employeeOwnsPath($employeeId, $relative)) {
            return response()->json(['success' => false, 'error' => 'الملف غير موجود'], 404);
        }

        $fullPath = $this->resolveFile($relative);
        if (! $fullPath) {
            return response()->json(['success' => false, 'error' => 'الملف غير موجود'], 404);
        }

        $download = $request->boolean('download');

        return $download
            ? response()->download($fullPath, basename($fullPath))
            : response()->file($fullPath);
    }

    public function custody(int $employeeId): JsonResponse
    {
        $employee = Employee::query()->find($employeeId);
        if (! $employee) {
            return response()->json(['success' => false, 'error' => 'الموظف غير موجود'], 404);
        }

        $items = array_merge($this->custodyVehicles($employeeId), $this->custodyDevices($employeeId));
        $mine = CustodyMaintenanceRequest::query()
            ->where('employee_id', $employeeId)
            ->orderByDesc('id')
            ->limit(20)
            ->get();

        $openKeys = $mine->where('status', 'open')
            ->map(fn ($row) => $row->asset_type.':'.$row->asset_id)
            ->values()
            ->all();

        return response()->json([
            'success' => true,
            'data' => [
                'items' => $items,
                'open_keys' => $openKeys,
                'requests' => $mine,
            ],
        ]);
    }

    public function storeCustody(Request $request, int $employeeId): JsonResponse
    {
        $employee = Employee::query()->find($employeeId);
        if (! $employee) {
            return response()->json(['success' => false, 'error' => 'الموظف غير موجود'], 404);
        }

        $validated = $request->validate([
            'asset' => ['required', 'regex:/^(vehicle|device):\d+$/'],
            'problem' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        [$type, $assetId] = explode(':', $validated['asset']);
        $assetId = (int) $assetId;
        $owned = collect(array_merge($this->custodyVehicles($employeeId), $this->custodyDevices($employeeId)))
            ->first(fn ($item) => $item['key'] === $type.':'.$assetId);

        if (! $owned) {
            return response()->json(['success' => false, 'error' => 'هذه العهدة غير مسجّلة باسمك حالياً.'], 422);
        }

        $projectId = (int) ($employee->project_id ?? 0);
        if ($projectId < 1) {
            return response()->json(['success' => false, 'error' => 'ملفك غير مرتبط بمشروع'], 422);
        }

        $already = CustodyMaintenanceRequest::query()
            ->where('employee_id', $employeeId)
            ->where('asset_type', $type)
            ->where('asset_id', $assetId)
            ->where('status', 'open')
            ->exists();

        if ($already) {
            return response()->json(['success' => false, 'error' => 'يوجد طلب صيانة مفتوح لهذه العهدة بالفعل.'], 422);
        }

        $created = CustodyMaintenanceRequest::query()->create([
            'employee_id' => $employeeId,
            'project_id' => $projectId,
            'asset_type' => $type,
            'asset_id' => $assetId,
            'problem' => trim($validated['problem']),
            'status' => 'open',
        ]);

        return response()->json([
            'success' => true,
            'data' => $created,
        ], 201);
    }

    public function subscribePush(Request $request, int $employeeId): JsonResponse
    {
        if ($error = $this->missingEmployee($employeeId)) {
            return $error;
        }

        $data = $request->validate([
            'endpoint' => 'required|string|max:2048',
            'keys.p256dh' => 'required|string',
            'keys.auth' => 'required|string',
        ]);

        $payload = [
            'employee_id' => $employeeId,
            'p256dh' => $data['keys']['p256dh'],
            'auth' => $data['keys']['auth'],
            'user_agent' => substr((string) ($request->input('user_agent') ?: $request->userAgent()), 0, 255),
            'is_active' => 1,
            'updated_at' => now(),
        ];

        $saved = false;
        foreach (['portal', (string) config('database.default')] as $connection) {
            try {
                if (! Schema::connection($connection)->hasTable('portal_push_subscriptions')) {
                    continue;
                }
                $existing = DB::connection($connection)->table('portal_push_subscriptions')
                    ->where('endpoint', $data['endpoint'])
                    ->first();
                if ($existing) {
                    DB::connection($connection)->table('portal_push_subscriptions')
                        ->where('id', $existing->id)
                        ->update($payload);
                } else {
                    $payload['endpoint'] = $data['endpoint'];
                    $payload['created_at'] = now();
                    DB::connection($connection)->table('portal_push_subscriptions')->insert($payload);
                    unset($payload['endpoint'], $payload['created_at']);
                }
                $saved = true;
            } catch (\Throwable $e) {
                // جدول الاشتراك قد يكون على اتصال واحد فقط
            }
        }

        if (! $saved) {
            return response()->json([
                'success' => false,
                'error' => 'تعذر حفظ اشتراك الإشعار',
            ], 503);
        }

        return response()->json(['success' => true]);
    }

    private function missingEmployee(int $employeeId): ?JsonResponse
    {
        if (! Employee::query()->where('id', $employeeId)->exists()) {
            return response()->json(['success' => false, 'error' => 'الموظف غير موجود'], 404);
        }

        return null;
    }

    private function requestPayload(PortalEmployeeRequest $row): array
    {
        return [
            'id' => (int) $row->id,
            'category' => $row->category,
            'category_label' => $row->categoryLabel(),
            'leave_type' => $row->leave_type,
            'leave_type_label' => $row->leaveTypeLabel(),
            'start_date' => optional($row->start_date)->format('Y-m-d'),
            'end_date' => optional($row->end_date)->format('Y-m-d'),
            'request_time' => $row->request_time,
            'reason' => $row->reason,
            'status' => $row->status,
            'status_label' => $row->statusLabel(),
            'decision_note' => $row->decision_note,
            'created_at' => optional($row->created_at)->format('Y-m-d H:i:s'),
        ];
    }

    private function mapAttendanceDay(Carbon $day, $att, bool $isHoliday): array
    {
        $hasIn = $att && ! empty($att->check_in);
        $hasOut = $att && ! empty($att->check_out);
        $hasPresence = $hasIn || $hasOut;
        $normalized = $this->normalizeAttendanceStatus($att->status ?? null, $hasPresence);

        if ($normalized === 'no_record' && $isHoliday) {
            $normalized = 'holiday';
        }

        return [
            'date' => $day->format('Y-m-d'),
            'date_label' => $day->format('d/m'),
            'day_name' => $day->translatedFormat('l'),
            'check_in' => $hasIn ? substr((string) $att->check_in, 0, 5) : '--:--',
            'check_out' => $hasOut ? substr((string) $att->check_out, 0, 5) : '--:--',
            'status' => $normalized,
            'late_minutes' => (int) ($att->late_minutes ?? 0),
            'early_leave_minutes' => (int) ($att->early_leave_minutes ?? 0),
            'has_presence' => $hasPresence,
        ];
    }

    private function normalizeAttendanceStatus(?string $status, bool $hasPresence): string
    {
        $raw = trim((string) $status);
        $folded = mb_strtolower($raw);
        $folded = str_replace(['أ', 'إ', 'آ', 'ة', 'ى', 'ئ', 'ؤ'], ['ا', 'ا', 'ا', 'ه', 'ي', 'ي', 'و'], $folded);

        if ($folded === '' && ! $hasPresence) {
            return 'no_record';
        }
        if (str_contains($folded, 'غياب') || $folded === 'absent') {
            return 'absent';
        }
        if (str_contains($folded, 'اجاز') || str_contains($folded, 'leave') || $folded === 'sick') {
            return 'leave';
        }
        if (str_contains($folded, 'مبكر') || str_contains($folded, 'early')) {
            return 'early_leave';
        }
        if (str_contains($folded, 'تاخير') || str_contains($folded, 'متأخر') || $folded === 'late') {
            return 'late';
        }
        if ($hasPresence || str_contains($folded, 'حاضر') || $folded === 'present') {
            return 'present';
        }

        return 'no_record';
    }

    private function custodyVehicles(int $employeeId): array
    {
        return VehicleAssignment::query()
            ->with('vehicle:id,name,plate_number')
            ->where('employee_id', $employeeId)
            ->whereNull('return_date')
            ->get()
            ->map(function ($assignment) {
                $vehicle = $assignment->vehicle;
                if (! $vehicle) {
                    return null;
                }

                return [
                    'key' => 'vehicle:'.$vehicle->id,
                    'kind' => 'سيارة',
                    'label' => trim($vehicle->name.' — '.$vehicle->plate_number, ' —'),
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    private function custodyDevices(int $employeeId): array
    {
        return Device::query()
            ->where('current_employee_id', $employeeId)
            ->where(function ($query) {
                $query->where('status', 'assigned')->orWhereNull('status');
            })
            ->get(['id', 'name', 'brand', 'type'])
            ->unique('id')
            ->map(fn ($device) => [
                'key' => 'device:'.$device->id,
                'kind' => 'جهاز',
                'label' => trim(($device->name ?: $device->type).($device->brand ? ' · '.$device->brand : '')),
            ])
            ->values()
            ->all();
    }

    private function employeeOwnsPath(int $employeeId, string $relative): bool
    {
        $photo = Employee::query()->where('id', $employeeId)->value('photo');
        $paths = [];
        if (is_string($photo) && $photo !== '') {
            $paths[] = $photo;
        }
        foreach (EmployeeDocument::query()->where('employee_id', $employeeId)->pluck('file_path') as $docPath) {
            if (is_string($docPath) && $docPath !== '') {
                $paths[] = $docPath;
            }
        }

        foreach ($paths as $stored) {
            $normalized = $this->normalizePath($stored);
            if ($normalized === $relative || basename($normalized) === basename($relative)) {
                return true;
            }
        }

        return false;
    }

    private function normalizePath(string $path): string
    {
        $path = str_replace('\\', '/', $path);
        $path = ltrim($path, '/');
        if ($path === '' || str_contains($path, "\0")) {
            return '';
        }
        $parts = [];
        foreach (explode('/', $path) as $segment) {
            if ($segment === '' || $segment === '.') {
                continue;
            }
            if ($segment === '..') {
                return '';
            }
            $parts[] = $segment;
        }

        return implode('/', $parts);
    }

    private function resolveFile(string $relative): ?string
    {
        $roots = [
            storage_path('app/public'),
            public_path('storage'),
        ];
        foreach ($roots as $root) {
            $rootReal = realpath($root);
            if (! $rootReal) {
                continue;
            }
            $candidate = $rootReal.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $relative);
            $real = realpath($candidate);
            if ($real && is_file($real) && str_starts_with($real, $rootReal)) {
                return $real;
            }
        }

        return null;
    }
}
