<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeHousing extends Model
{
    protected $table = 'employee_housing';

    protected $fillable = [
        'employee_id',
        'room_id',
        'is_active',
        'assigned_date',
        'move_out_date',
        'notes',
        'created_by'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'assigned_date' => 'date',
        'move_out_date' => 'date',
    ];

    // =============================================
    // العلاقات
    // =============================================

    /**
     * الموظف
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * الغرفة
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(HousingRoom::class);
    }

    /**
     * الشقة (عن طريق الغرفة)
     */
    public function apartment()
    {
        return $this->hasOneThrough(
            HousingApartment::class,
            HousingRoom::class,
            'id', // local key on housing_rooms
            'id', // local key on housing_apartments
            'room_id', // foreign key on employee_housing
            'apartment_id' // foreign key on housing_rooms
        );
    }

    /**
     * السكن (عن طريق الغرفة)
     */
    public function housing()
    {
        return $this->hasOneThrough(
            Housing::class,
            HousingRoom::class,
            'id', // local key on housing_rooms
            'id', // local key on housing
            'room_id', // foreign key on employee_housing
            'apartment_id' // foreign key on housing_rooms
        );
    }

    /**
     * المستخدم الذي قام بالتسجيل
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // =============================================
    // الـ Scopes
    // =============================================

    /**
     * السجلات النشطة فقط
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * السجلات الغير نشطة
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * حسب الموظف
     */
    public function scopeForEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    /**
     * حسب الغرفة
     */
    public function scopeForRoom($query, $roomId)
    {
        return $query->where('room_id', $roomId);
    }
}