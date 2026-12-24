<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BoardMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'position',
        'email',
        'phone',
        'notes',
        'project_id',
        'site_id' // 🟢 أضف هذا
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
    
    // 🟢 أضف العلاقة مع الموقع
    public function site()
    {
        return $this->belongsTo(Site::class);
    }
    
    // 🟢 دالة مساعدة للحصول على الكيان المرتبط
    public function getEntityAttribute()
    {
        if ($this->project) {
            return [
                'type' => 'project',
                'name' => $this->project->name,
                'badge' => 'bg-primary'
            ];
        } elseif ($this->site) {
            return [
                'type' => 'site',
                'name' => $this->site->name,
                'badge' => 'bg-success'
            ];
        }
        
        return [
            'type' => 'none',
            'name' => 'غير مرتبط',
            'badge' => 'bg-secondary'
        ];
    }
    
    // 🔴 العلاقات الحالية - تبقى كما هي
    public function vehicleAssignments()
    {
        return $this->hasMany(VehicleAssignment::class, 'board_member_id');
    }

    public function currentVehicles()
    {
        return $this->hasMany(VehicleAssignment::class, 'board_member_id')
                    ->whereNull('return_date')
                    ->with('vehicle');
    }

    public function currentAssignments()
    {
        return $this->hasMany(VehicleAssignment::class, 'board_member_id')
                    ->whereNull('return_date');
    }
    
    // 🔴 الخواص الحالية - تبقى كما هي
    public function getHasCurrentVehiclesAttribute()
    {
        return $this->currentAssignments()->exists();
    }
    
    public function getCurrentVehiclesCountAttribute()
    {
        return $this->currentAssignments()->count();
    }
    
    // 🔴 العلاقة مع الشفرات - تبقى كما هي
    public function simCards()
    {
        return $this->hasMany(SimCard::class);
    }

    // 🔴 الحصول على الشريحة النشطة الحالية - تبقى كما هي
    public function getActiveSimCardAttribute()
    {
        return $this->simCards()->where('is_active', true)->first();
    }
}