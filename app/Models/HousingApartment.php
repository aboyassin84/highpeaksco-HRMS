<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HousingApartment extends Model
{
    protected $table = 'housing_apartments';

    protected $fillable = [
        'housing_id',
        'name',
        'total_rooms',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'total_rooms' => 'integer',
    ];

    // =============================================
    // العلاقات
    // =============================================

    /**
     * السكن التابع له الشقة
     */
    public function housing(): BelongsTo
    {
        return $this->belongsTo(Housing::class);
    }

    /**
     * الغرف التابعة للشقة
     */
    // في HousingApartment.php
public function rooms()
{
    return $this->hasMany(HousingRoom::class, 'apartment_id'); // ✅ حدد اسم العمود
}

    /**
     * الموظفين المسكنين في هذه الشقة
     */
    public function employees()
    {
        return $this->hasManyThrough(
            Employee::class,
            EmployeeHousing::class,
            'room_id',
            'id',
            'id',
            'room_id'
        )->where('employee_housing.is_active', true);
    }

    // =============================================
    // الـ Attributes المحسوبة
    // =============================================

    /**
     * عدد الغرف المشغولة
     */
    public function getOccupiedRoomsAttribute(): int
    {
        return $this->rooms()
            ->where('is_active', true)
            ->where('current_occupancy', '>', 0)
            ->count();
    }

    /**
     * عدد الغرف الشاغرة
     */
    public function getAvailableRoomsAttribute(): int
    {
        return $this->total_rooms - $this->occupied_rooms;
    }

    /**
     * إجمالي عدد الموظفين في الشقة
     */
    public function getTotalEmployeesAttribute(): int
    {
        return $this->rooms()->sum('current_occupancy');
    }

    /**
     * نسبة الإشغال
     */
    public function getOccupancyRateAttribute(): float
    {
        if ($this->total_rooms == 0) return 0;
        return round(($this->occupied_rooms / $this->total_rooms) * 100, 1);
    }

    // =============================================
    // الـ Scopes
    // =============================================

    /**
     * الشقق النشطة فقط
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * الشقق التي تحتوي على غرف فارغة
     */
    public function scopeHasVacantRooms($query)
    {
        return $query->whereHas('rooms', function($q) {
            $q->where('is_active', true)
              ->whereRaw('current_occupancy < capacity');
        });
    }
}