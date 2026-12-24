<?php

namespace App\Models;

use App\Services\DailyOvertimeCalculator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DailyOvertimeRecord extends Model
{
    protected $guarded = [];

    protected $casts = [
        'work_date' => 'date',
        'hours' => 'decimal:2',
        'regular_hours' => 'decimal:2',
        'special_hours' => 'decimal:2',
        'rate_multiplier' => 'decimal:2',
        'approved_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'applied_at' => 'datetime',
        'applied_base_salary' => 'decimal:2',
        'applied_daily_rate' => 'decimal:4',
        'applied_hourly_rate' => 'decimal:4',
        'applied_amount' => 'decimal:2',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function canceller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function appliedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'applied_by');
    }

    public function appliedBonus(): BelongsTo
    {
        return $this->belongsTo(EmployeeBonus::class, 'applied_bonus_id');
    }

    public function audits(): HasMany
    {
        return $this->hasMany(DailyOvertimeAudit::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', '!=', 'cancelled');
    }

    public function isLocked(): bool
    {
        return $this->status === 'applied';
    }

    public function liveCalculation(): array
    {
        if ($this->status === 'applied' && $this->applied_amount !== null) {
            return [
                'base_salary' => (float) $this->applied_base_salary,
                'daily_rate' => (float) $this->applied_daily_rate,
                'hourly_rate' => (float) $this->applied_hourly_rate,
                'amount' => (float) $this->applied_amount,
                'currency' => $this->applied_currency ?: 'LYD',
                'frozen' => true,
                'can_calculate' => true,
            ];
        }

        $calculator = app(DailyOvertimeCalculator::class);
        $snapshot = $calculator->snapshot($this->employee);
        $amount = $calculator->combinedAmount(
            (float) $this->regularHoursValue(),
            (float) $this->specialHoursValue(),
            (float) $this->rate_multiplier,
            $snapshot
        );

        return array_merge($snapshot, [
            'amount' => $amount,
            'frozen' => false,
        ]);
    }

    public function regularHoursValue(): float
    {
        if (array_key_exists('regular_hours', $this->attributes) || array_key_exists('special_hours', $this->attributes)) {
            $regular = (float) ($this->attributes['regular_hours'] ?? 0);
            $special = (float) ($this->attributes['special_hours'] ?? 0);
            if ($regular > 0 || $special > 0) {
                return $regular;
            }
        }

        return $this->overtime_type === 'regular' ? (float) $this->hours : 0;
    }

    public function specialHoursValue(): float
    {
        if (array_key_exists('special_hours', $this->attributes) || array_key_exists('regular_hours', $this->attributes)) {
            $regular = (float) ($this->attributes['regular_hours'] ?? 0);
            $special = (float) ($this->attributes['special_hours'] ?? 0);
            if ($regular > 0 || $special > 0) {
                return $special;
            }
        }

        return $this->overtime_type === 'special' ? (float) $this->hours : 0;
    }

    public function typeLabel(): string
    {
        $regular = $this->regularHoursValue();
        $special = $this->specialHoursValue();
        $mult = rtrim(rtrim(number_format((float) $this->rate_multiplier, 2), '0'), '.');
        $parts = [];
        if ($regular > 0) {
            $parts[] = 'عادي سابق ' . number_format($regular, 2);
        }
        if ($special > 0) {
            $parts[] = number_format($special, 2) . ' ساعة ×' . $mult;
        }

        return $parts ? implode(' + ', $parts) : '—';
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'مسجّل',
            'approved' => 'معتمد',
            'applied' => 'مطبّق على الراتب',
            'cancelled' => 'ملغى',
            default => $this->status,
        };
    }

    public function toAuditArray(): array
    {
        return [
            'id' => $this->id,
            'employee_id' => $this->employee_id,
            'project_id' => $this->project_id,
            'work_date' => optional($this->work_date)->format('Y-m-d'),
            'overtime_type' => $this->overtime_type,
            'hours' => (float) $this->hours,
            'regular_hours' => $this->regularHoursValue(),
            'special_hours' => $this->specialHoursValue(),
            'rate_multiplier' => (float) $this->rate_multiplier,
            'status' => $this->status,
            'notes' => $this->notes,
            'approval_document' => $this->approval_document,
        ];
    }
}
