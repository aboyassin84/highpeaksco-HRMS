<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CustodyMaintenanceRequest extends Model
{
    public const TYPE_VEHICLE = 'vehicle';
    public const TYPE_DEVICE = 'device';

    protected $fillable = [
        'employee_id',
        'project_id',
        'asset_type',
        'asset_id',
        'problem',
        'status',
        'result',
        'resolved_by',
        'resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    public function getConnectionName()
    {
        return static::storageConnection();
    }

    /**
     * طلبات الموبايل بتتسجل في قاعدة البوابة، ولو الجدول مش موجود هناك نرجع لقاعدة HRMS.
     */
    public static function storageConnection(): string
    {
        static $name;

        if ($name !== null) {
            return $name;
        }

        foreach (['portal', (string) config('database.default')] as $connection) {
            try {
                DB::connection($connection)->table('custody_maintenance_requests')->limit(1)->get();

                return $name = $connection;
            } catch (\Throwable $e) {
            }
        }

        return $name = (string) config('database.default');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    /**
     * الطلبات المفتوحة التي يحق للمستخدم رؤيتها: صلاحية النوع ومشروع الموظف.
     */
    public static function forUser($user, string $status = 'open', ?string $from = null, ?string $to = null): Collection
    {
        $types = static::allowedTypes($user);
        $projectIds = static::allowedProjects($user);
        if ($types === [] || $projectIds === []) {
            return collect();
        }

        $query = static::query()
            ->with(['employee.department', 'employee.project', 'resolver:id,name'])
            ->where('status', $status === 'done' ? 'done' : 'open')
            ->whereIn('asset_type', $types)
            ->whereIn('project_id', $projectIds);

        if ($status === 'done' && $from && $to) {
            $query->whereDate('resolved_at', '>=', $from)->whereDate('resolved_at', '<=', $to);
        }

        $rows = ($status === 'done' ? $query->orderByDesc('resolved_at') : $query->latest())
            ->limit($status === 'done' ? 1000 : 200)
            ->get();

        $vehicleLabels = static::labelsFor(self::TYPE_VEHICLE, $rows->where('asset_type', self::TYPE_VEHICLE)->pluck('asset_id')->unique()->all());
        $deviceLabels = static::labelsFor(self::TYPE_DEVICE, $rows->where('asset_type', self::TYPE_DEVICE)->pluck('asset_id')->unique()->all());

        return $rows->each(function (self $row) use ($vehicleLabels, $deviceLabels) {
            $labels = $row->asset_type === self::TYPE_VEHICLE ? $vehicleLabels : $deviceLabels;
            $row->setAttribute('asset_label', $labels[$row->asset_id] ?? 'عهدة');
            $row->setAttribute('asset_kind', $row->asset_type === self::TYPE_VEHICLE ? 'سيارة' : 'جهاز');
        });
    }

    public static function openCountFor($user): int
    {
        $types = static::allowedTypes($user);
        $projectIds = static::allowedProjects($user);
        if ($types === [] || $projectIds === []) {
            return 0;
        }

        try {
            return static::query()
                ->open()
                ->whereIn('asset_type', $types)
                ->whereIn('project_id', $projectIds)
                ->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public static function allowedTypes($user): array
    {
        $types = [];
        if ($user->can('إدارة السيارات')) {
            $types[] = self::TYPE_VEHICLE;
        }
        if ($user->can('الأجهزة الإلكترونية')) {
            $types[] = self::TYPE_DEVICE;
        }

        return $types;
    }

    public static function allowedProjects($user): array
    {
        return $user->projects()->pluck('project_id')->map(fn ($id) => (int) $id)->filter()->values()->all();
    }

    /**
     * الطلبات المفتوحة لنوع عهدة، داخل مشاريع المستخدم فقط.
     */
    public static function openAlerts(string $assetType, array $projectIds): Collection
    {
        $projectIds = array_values(array_filter(array_map('intval', $projectIds)));
        if ($projectIds === []) {
            return collect();
        }

        $rows = static::query()
            ->with('employee:id,name')
            ->open()
            ->where('asset_type', $assetType)
            ->whereIn('project_id', $projectIds)
            ->latest()
            ->get();

        $labels = static::labelsFor($assetType, $rows->pluck('asset_id')->unique()->all());

        return $rows->each(function (self $row) use ($labels) {
            $row->setAttribute('asset_label', $labels[$row->asset_id] ?? 'عهدة');
        });
    }

    private static function labelsFor(string $assetType, array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        if ($assetType === self::TYPE_VEHICLE) {
            return Vehicle::whereIn('id', $ids)->get()->mapWithKeys(function (Vehicle $vehicle) {
                return [$vehicle->id => trim($vehicle->name . ' — ' . $vehicle->plate_number, ' —')];
            })->all();
        }

        return Device::whereIn('id', $ids)->get()->mapWithKeys(function (Device $device) {
            $type = Device::TYPES[$device->type] ?? $device->type;
            $name = trim(($device->name ?: $type) . ' ' . ($device->brand ? '· ' . $device->brand : ''));

            return [$device->id => $name];
        })->all();
    }
}
