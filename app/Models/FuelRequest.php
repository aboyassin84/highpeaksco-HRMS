<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuelRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_number',
        'fuel_type',
        'vehicle_id',
        'employee_id',
        'board_member_id',
        'coupon_value_liters',
        'requested_liters',
        'actual_liters',
        'request_date',
        'notes',
        'created_by'
    ];

    protected $casts = [
        'request_date' => 'date',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function boardMember()
    {
        return $this->belongsTo(BoardMember::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // العلاقة مع عملية الصرف للديزل
    public function transaction()
    {
        return $this->hasOne(FuelTransaction::class);
    }

    // Helper للحصول على اسم الشخص
    public function getPersonNameAttribute()
    {
        if ($this->employee) {
            return $this->employee->name;
        }
        if ($this->boardMember) {
            return $this->boardMember->name;
        }
        return 'غير محدد';
    }
    // الحصول على عدد البونات
public function getCouponsCountAttribute()
{
    if (str_contains($this->request_number, ' - ')) {
        // إذا كان نطاق
        $parts = explode(' - ', $this->request_number);
        $first = (int) $parts[0];
        $last = (int) $parts[1];
        return $last - $first + 1;
    }
    return 1;
}

// الحصول على الأرقام التسلسلية كمصفوفة
public function getCouponSerialsAttribute()
{
    if (str_contains($this->request_number, ' - ')) {
        $parts = explode(' - ', $this->request_number);
        $first = (int) $parts[0];
        $last = (int) $parts[1];
        return range($first, $last);
    }
    return [$this->request_number];
}
}