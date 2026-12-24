<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HousingTransfer extends Model
{
    protected $table = 'housing_transfers';

    protected $fillable = [
        'employee_id',
        'from_room_id',
        'to_room_id',
        'from_housing_id',
        'to_housing_id',
        'transfer_date',
        'transfer_type',
        'reason',
        'transferred_by'
    ];

    protected $casts = [
        'transfer_date' => 'date',
    ];

    // =============================================
    // العلاقات
    // =============================================

    /**
     * الموظف المنقول
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * الغرفة المصدر
     */
    public function fromRoom(): BelongsTo
    {
        return $this->belongsTo(HousingRoom::class, 'from_room_id');
    }

    /**
     * الغرفة الهدف
     */
    public function toRoom(): BelongsTo
    {
        return $this->belongsTo(HousingRoom::class, 'to_room_id');
    }

    /**
     * السكن المصدر
     */
    public function fromHousing(): BelongsTo
    {
        return $this->belongsTo(Housing::class, 'from_housing_id');
    }

    /**
     * السكن الهدف
     */
    public function toHousing(): BelongsTo
    {
        return $this->belongsTo(Housing::class, 'to_housing_id');
    }

    /**
     * المستخدم الذي قام بالنقل
     */
    public function transferredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'transferred_by');
    }

    // =============================================
    // الـ Scopes
    // =============================================

    /**
     * نقلات داخلية (نفس السكن)
     */
    public function scopeInternal($query)
    {
        return $query->where('transfer_type', 'internal');
    }

    /**
     * نقلات خارجية (بين سكنات مختلفة)
     */
    public function scopeExternal($query)
    {
        return $query->where('transfer_type', 'external');
    }

    /**
     * حسب الموظف
     */
    public function scopeForEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }
}