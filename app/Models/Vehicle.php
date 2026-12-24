<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'plate_number',
        'model',
        'year',
        'color',
        'photo',
        'chassis_number',
        'engine_number',
        'fuel_type',
        'fuel_consumption',
        'mileage',
        'status',
        'current_location',
        'specifications',
        'notes',
        'load_capacity',
        'insurance_number',
        'insurance_expiry',
        'registration_number',
        'registration_expiry',
        'last_maintenance_date',
        'next_maintenance_date'
    ];

    protected $casts = [
        'year' => 'integer',
        'mileage' => 'integer',
        'fuel_consumption' => 'decimal:2',
        'load_capacity' => 'decimal:2',
        'insurance_expiry' => 'date',
        'registration_expiry' => 'date',
        'last_maintenance_date' => 'date',
        'next_maintenance_date' => 'date'
    ];

    // العلاقة مع جدول الربط
    public function assignments()
    {
        return $this->hasMany(VehicleAssignment::class);
    }

    // الحصول على التعيينات النشطة
    public function currentAssignments()
    {
        return $this->hasMany(VehicleAssignment::class)
                    ->whereNull('return_date')
                    ->with('employee');
    }

    // الحصول على الموظف الحالي (إذا كان هناك موظف واحد فقط)
    public function currentEmployee()
    {
        return $this->hasOne(VehicleAssignment::class)
                    ->whereNull('return_date')
                    ->with('employee')
                    ->latest();
    }

    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }

    public function latestMaintenance()
    {
        return $this->hasOne(Maintenance::class)->latestOfMany();
    }

    // التحقق من أن السيارة متاحة
    public function getIsAvailableAttribute()
    {
        return $this->currentAssignments()->count() === 0 && $this->status === 'active';
    }

    // الحصول على تاريخ آخر تعيين
    public function getLastAssignmentDateAttribute()
    {
        $lastAssignment = $this->assignments()->latest()->first();
        return $lastAssignment ? $lastAssignment->assigned_date : null;
    }

  // الحصول على نوع السيارة كـ نص
public function getTypeTextAttribute()
{
    return match ($this->type) {
        'light'  => 'سيارة عادية',
        'pickup' => 'سيارة نقل',
        'heavy'  => 'نقليات ثقيلة',
        default  => 'غير معروف',
    };
}

    // الحصول على حالة السيارة كـ نص
    public function getStatusTextAttribute()
    {
        $statuses = [
            'active' => 'نشطة',
            'maintenance' => 'في الصيانة',
            'out_of_service' => 'خارج الخدمة'
        ];

        return $statuses[$this->status] ?? $this->status;
    }

    // الحصول على نوع الوقود كـ نص
    public function getFuelTypeTextAttribute()
    {
        $fuelTypes = [
            'petrol' => 'بنزين',
            'diesel' => 'ديزل',
            'electric' => 'كهرباء',
            'hybrid' => 'هايبرد'
        ];

        return $fuelTypes[$this->fuel_type] ?? $this->fuel_type;
    }

    // الحصول على تاريخ انتهاء التأمين (إذا كان منتهيًا)
    public function getIsInsuranceExpiredAttribute()
    {
        return $this->insurance_expiry && $this->insurance_expiry->lt(now());
    }

// العلاقة مع VehicleAssignment
    public function vehicleAssignments()
    {
        return $this->hasMany(VehicleAssignment::class);
    }
    
    // الحصول على حالة الصيانة
    public function getMaintenanceStatusAttribute()
    {
        if (!$this->next_maintenance_date) {
            return 'غير محدد';
        }

        if ($this->next_maintenance_date->lt(now())) {
            return 'متأخرة';
        } elseif ($this->next_maintenance_date->diffInDays(now(), true) <= 7) {
            return 'قريبة';
        } else {
            return 'جيدة';
        }
    }
    
    // app/Models/Vehicle.php

// أضف هذه العلاقة
public function currentProject()
{
    return $this->belongsTo(Project::class, 'current_location');
}
     // العلاقة مع جدول الصور الجديد
    public function photos()
    {
        return $this->hasMany(VehiclePhoto::class)->orderBy('order');
    }
    
    // app/Models/Vehicle.php

public function getCurrentLocationNameAttribute()
{
    if (empty($this->current_location)) {
        return 'الموقع غير محدد';
    }
    
    $project = Project::find($this->current_location);
    return $project ? $project->name : 'مشروع غير موجود';
}
    


/**
 * آخر صيانة
 */
public function lastMaintenance()
{
    return $this->hasOne(Maintenance::class)->latest('maintenance_date');
}

/**
 * الصيانة القادمة
 */
public function nextMaintenance()
{
    return $this->hasOne(Maintenance::class)
        ->whereNotNull('next_maintenance_date')
        ->where('next_maintenance_date', '>=', now())
        ->orderBy('next_maintenance_date', 'asc');
}

public function fuelRequests()
{
    return $this->hasMany(FuelRequest::class);
}
}