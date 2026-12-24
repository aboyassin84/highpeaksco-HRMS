<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property \Illuminate\Database\Eloquent\Collection|\App\Models\User[] $users
 * @property \Illuminate\Database\Eloquent\Collection|\App\Models\Employee[] $employees
 */
class Project extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_project', 'project_id', 'user_id')->withTimestamps();
    }
    
     public function absencePasses()
    {
        return $this->hasMany(AbsencePass::class);
    }
    
    // app/Models/Project.php
public function busContracts()
{
    return $this->hasMany(BusContract::class);
}

 public function boardMembers()
    {
        return $this->hasMany(BoardMember::class);
    }
    
    
    
    /**
     * العلاقة مع سجلات الإضافي
     */
    public function overtimeRecords(): HasMany
    {
        return $this->hasMany(OvertimeRecord::class);
    }

    /**
     * الحصول على سجلات الإضافي لشهر معين
     */
    public function getOvertimeForMonth($year, $month)
    {
        return $this->overtimeRecords()
                    ->whereYear('overtime_month', $year)
                    ->whereMonth('overtime_month', $month)
                    ->get();
    }

    /**
     * الحصول على إحصائيات الإضافي لشهر معين
     */
    public function getOvertimeStatsForMonth($year, $month)
    {
        $records = $this->getOvertimeForMonth($year, $month);
        
        return [
            'total_employees' => $records->unique('employee_id')->count(),
            'total_regular_hours' => $records->where('has_bonus', false)->sum('regular_overtime_hours'),
            'total_special_hours' => $records->where('has_bonus', false)->sum('special_overtime_hours'),
            'total_bonuses' => $records->where('has_bonus', true)->count(),
            'total_bonus_amount' => $records->where('has_bonus', true)->sum('bonus_amount'),
        ];
    }



    // إضافة casts للحقول الجديدة
    protected $casts = [
        'is_active' => 'boolean',      // <-- الكاست الجديد
        'inactive_date' => 'date'      // <-- الكاست الجديد
    ];

    // نطاق للمشاريع النشطة فقط (اضافة جديدة)
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // نطاق للمشاريع غير النشطة (اضافة جديدة)
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }
    
    // دالة مساعدة للتحقق من حالة المشروع (اضافة اختيارية)
    public function isActive()
    {
        return $this->is_active === true;
    }
    
    // دالة مساعدة للتحقق من تاريخ التعطيل (اضافة اختيارية)
    public function hasBeenInactiveSince()
    {
        return $this->inactive_date ? $this->inactive_date->format('Y-m-d') : null;
    }
    
    
    public function payrollApprovals()
{
    return $this->hasMany(PayrollApproval::class);
}

 // علاقة بالمولدات
    public function generators()
    {
        return $this->hasMany(Generator::class);
    }

    // إحصائيات المشروع
    public function getStatisticsAttribute()
    {
        $generators = $this->generators;
        
        return [
            'total_generators' => $generators->count(),
            'active_generators' => $generators->where('status', 'نشط')->count(),
            'maintenance_generators' => $generators->where('status', 'تحت الصيانة')->count(),
            'stopped_generators' => $generators->where('status', 'متوقف')->count(),
            'total_power' => $generators->sum('power_kw'),
            'total_hours' => $generators->sum('working_hours'),
            'total_liters' => $generators->sum('working_hours'), // افتراضي: ساعات العمل = لترات
        ];
    }

    // الحصول على الحالة كنص
    public function getStatusTextAttribute()
    {
        return $this->status ? 'نشط' : 'مكتمل';
    }


// في app/Models/Project.php
public function devices()
{
    return $this->hasMany(Device::class);
}


// علاقة للموظفين النشطين فقط
public function activeEmployees()
{
    return $this->hasMany(Employee::class)
                ->where('is_active', 1); 
    
}
}