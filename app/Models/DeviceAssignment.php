<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeviceAssignment extends Model
{

    protected $fillable = [
        'device_id',
        'employee_id',
        'assignee_type',
        'external_name',
        'external_title',
        'assignment_reason',
        'assignment_date',
        'return_date',
        'notes',
    ];

    protected $casts = [
        'assignment_date' => 'date',
        'return_date' => 'date',
    ];

    /**
     * العلاقة مع الجهاز
     */
    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    /**
     * العلاقة مع الموظف
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function getIsExternalAttribute(): bool
    {
        return ($this->assignee_type ?? 'employee') === 'external';
    }

    public function getHolderNameAttribute(): string
    {
        if (! $this->is_external && $this->employee) {
            return (string) $this->employee->name;
        }

        return (string) ($this->external_name ?: 'شخص من خارج الشركة');
    }

    public function getHolderTitleAttribute(): string
    {
        if (! $this->is_external && $this->employee) {
            return (string) ($this->employee->job_title ?: 'موظف');
        }

        return (string) ($this->external_title ?: 'من خارج الشركة');
    }

    /**
     * النطاق: التعيينات الحالية (لم يتم تسليمها)
     */
    public function scopeCurrent($query)
    {
        return $query->whereNull('return_date');
    }

    /**
     * النطاق: التعيينات السابقة (تم تسليمها)
     */
    public function scopePast($query)
    {
        return $query->whereNotNull('return_date');
    }

    /**
     * حساب مدة التعيين بالأيام
     */
    public function getDurationAttribute()
    {
        $endDate = $this->return_date ?? now();
        return $this->assignment_date->diffInDays($endDate, true);
    }
}