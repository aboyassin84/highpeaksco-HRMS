<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'maintenance_date',
        'maintenance_type',
        'description',
        'total_cost',
        'labor_cost',
        'parts_cost',
        'mileage',
        'next_maintenance_date',
        'next_maintenance_km',
        'technician',
        'notes',
        'images', 
        'created_by'
    ];

    protected $casts = [
         'images' => 'array', 
        'maintenance_date' => 'date',
        'next_maintenance_date' => 'date',
        'total_cost' => 'decimal:2',
        'labor_cost' => 'decimal:2',
        'parts_cost' => 'decimal:2',
    ];

    /**
     * العلاقة مع السيارة
     */
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * العلاقة مع قطع الغيار
     */
    public function parts()
    {
        return $this->hasMany(MaintenancePart::class);
    }

    /**
     * العلاقة مع المستخدم الذي أنشأ الصيانة
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * حساب التكلفة الإجمالية تلقائياً
     */
    public function calculateTotalCost()
    {
        // حساب إجمالي قطع الغيار
        $this->parts_cost = $this->parts->sum('total_cost');
        
        // حساب التكلفة الإجمالية
        $this->total_cost = $this->labor_cost + $this->parts_cost;
        
        return $this;
    }
    
    
    /**
     * دالة للحصول على مسارات الصور الكاملة
     */
    public function getImagePathsAttribute()
    {
        if (!$this->images) {
            return [];
        }

        return array_map(function($image) {
            return asset('storage/' . $image);
        }, $this->images);
    }

    /**
     * دالة لحذف الصور من التخزين
     */
    public function deleteImages()
    {
        if ($this->images) {
            foreach ($this->images as $image) {
                Storage::disk('public')->delete($image);
            }
        }
    }
}