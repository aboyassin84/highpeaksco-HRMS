<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class DeviceClearanceRequest extends Model
{
    protected $fillable = [
        'employee_id',
        'project_id',
        'requested_by',
        'status',
        'devices_snapshot',
        'note',
        'result',
        'resolved_by',
        'resolved_at',
    ];

    protected $casts = [
        'devices_snapshot' => 'array',
        'resolved_at' => 'datetime',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function remainingDevices(): Collection
    {
        return Device::query()
            ->where('current_employee_id', $this->employee_id)
            ->where('status', 'assigned')
            ->orderBy('name')
            ->get(['id', 'name', 'serial_number']);
    }

    public function markDone($user, ?string $result = null): void
    {
        $this->update([
            'status' => 'done',
            'result' => trim((string) $result) !== '' ? trim((string) $result) : 'تم استلام العهدة',
            'resolved_by' => $user?->id,
            'resolved_at' => now(),
        ]);
    }

    public static function closeOpenIfCleared(int $employeeId, $user = null, ?string $result = null): ?self
    {
        try {
            if (! Schema::hasTable('device_clearance_requests') || $employeeId < 1) {
                return null;
            }

            $open = static::query()
                ->where('employee_id', $employeeId)
                ->where('status', 'open')
                ->latest()
                ->first();

            if (! $open || $open->remainingDevices()->isNotEmpty()) {
                return null;
            }

            $open->markDone(
                $user,
                $result ?: 'تم استلام العهدة تلقائياً بعد تسليم آخر جهاز'
            );

            return $open;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function allowedProjectIds($user): array
    {
        return $user->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->all();
    }

    public static function forUser($user, string $status = 'open', ?string $from = null, ?string $to = null): Collection
    {
        $projectIds = static::allowedProjectIds($user);
        if ($projectIds === []) {
            return collect();
        }

        $query = static::query()
            ->with(['employee.department', 'employee.project', 'project', 'requester', 'resolver'])
            ->where('status', $status)
            ->whereIn('project_id', $projectIds);

        if ($status === 'done') {
            if ($from) {
                $query->whereRaw('DATE(COALESCE(resolved_at, updated_at)) >= ?', [$from]);
            }
            if ($to) {
                $query->whereRaw('DATE(COALESCE(resolved_at, updated_at)) <= ?', [$to]);
            }
            $query->latest('resolved_at');
        }

        return $query->latest()->get();
    }

    public static function openCountFor($user): int
    {
        try {
            if (! Schema::hasTable('device_clearance_requests')) {
                return 0;
            }
            $projectIds = static::allowedProjectIds($user);
            if ($projectIds === []) {
                return 0;
            }

            return static::query()
                ->where('status', 'open')
                ->whereIn('project_id', $projectIds)
                ->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }
}
