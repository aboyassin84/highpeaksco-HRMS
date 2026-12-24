<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehicleAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'employee_id',
        'board_member_id', // 🔥 أضف هذا الحقل
        'assigned_date',
        'return_date',
        'assigned_by',
        'purpose',
        'notes',
        'expected_return_date'
    ];

    protected $casts = [
        'assigned_date' => 'date',
        'return_date' => 'date',
        'expected_return_date' => 'date'
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // 🔥 العلاقة الجديدة مع BoardMember
    public function boardMember()
    {
        return $this->belongsTo(BoardMember::class, 'board_member_id');
    }

    public function assigner()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    // 🔥 خاصية للحصول على الشخص (موظف أو مدير)
    public function getPersonAttribute()
    {
        return $this->employee ?? $this->boardMember;
    }

    // 🔥 خاصية للحصول على اسم الشخص
    public function getPersonNameAttribute()
    {
        return $this->person ? $this->person->name : 'غير محدد';
    }

    // 🔥 خاصية للحصول على نوع الشخص
    public function getPersonTypeAttribute()
    {
        return $this->employee ? 'موظف' : ($this->boardMember ? 'مدير' : 'غير محدد');
    }

    public function getIsActiveAttribute()
    {
        return is_null($this->return_date);
    }

    public function getAssignmentDurationAttribute()
    {
        if ($this->return_date) {
            return $this->assigned_date->diffInDays($this->return_date, true);
        }
        
        return $this->assigned_date->diffInDays(now(), true);
    }
    
    // 🔥 نطاق للتعيينات النشطة
    public function scopeActive($query)
    {
        return $query->whereNull('return_date');
    }
    
    // 🔥 نطاق للتعيينات المنتهية
    public function scopeReturned($query)
    {
        return $query->whereNotNull('return_date');
    }
    
    // 🔥 نطاق للتعيينات المتأخرة
    public function scopeOverdue($query)
    {
        return $query->whereNull('return_date')
                    ->where('expected_return_date', '<', now());
    }
}