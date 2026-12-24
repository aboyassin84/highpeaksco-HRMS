<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class HousingRoom extends Model
{
    protected $table = 'housing_rooms';

    protected $fillable = [
        'apartment_id',
        'room_number',
        'capacity',
        'current_occupancy',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'room_number' => 'integer',
        'capacity' => 'integer',
        'current_occupancy' => 'integer',
    ];

    public function apartment(): BelongsTo
    {
        return $this->belongsTo(HousingApartment::class, 'apartment_id');
    }

    // ✅ حدد اسم الجدول والعمود بالضبط
    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(
            Employee::class, 
            'employee_housing',  // اسم الجدول الوسيط
            'room_id',           // ✅ المفتاح الأجنبي في employee_housing (اللي موجود في الـ migration)
            'employee_id'        // المفتاح الأجنبي الآخر
        )
        ->wherePivot('is_active', true)
        ->withPivot('id', 'assigned_date', 'move_out_date', 'notes')
        ->withTimestamps();
    }

    public function employeeHousing()
    {
        return $this->hasMany(EmployeeHousing::class, 'room_id')->where('is_active', true);
    }

    public function allEmployeeHousing()
    {
        return $this->hasMany(EmployeeHousing::class, 'room_id');
    }

    public function getAvailableSpotsAttribute(): int
    {
        return $this->capacity - $this->current_occupancy;
    }

    public function getIsFullAttribute(): bool
    {
        return $this->current_occupancy >= $this->capacity;
    }

    public function getIsEmptyAttribute(): bool
    {
        return $this->current_occupancy == 0;
    }

    public function getOccupancyRateAttribute(): float
    {
        if ($this->capacity == 0) return 0;
        return round(($this->current_occupancy / $this->capacity) * 100, 1);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFull($query)
    {
        return $query->whereRaw('current_occupancy >= capacity');
    }

    public function scopeAvailable($query)
    {
        return $query->whereRaw('current_occupancy < capacity');
    }

    public function scopeEmpty($query)
    {
        return $query->where('current_occupancy', 0);
    }

    public function scopeOccupied($query)
    {
        return $query->where('current_occupancy', '>', 0);
    }
}