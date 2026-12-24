<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    protected $fillable = [
        'name', 'type', 'category', 'quantity', 'minimum_quantity', 'unit',
        'maintenance_interval'
    ];
    
    protected $casts = [
        'quantity' => 'decimal:2',
        'minimum_quantity' => 'decimal:2',
        'maintenance_interval' => 'integer'
    ];
    
    public function dispenses()
    {
        return $this->hasMany(Dispense::class);
    }
    
    public function isLowStock()
    {
        return $this->quantity <= $this->minimum_quantity;
    }
    
    public function updateQuantity($quantity, $operation = 'subtract')
    {
        if ($operation === 'subtract') {
            $this->quantity -= $quantity;
        } else {
            $this->quantity += $quantity;
        }
        $this->save();
    }
    
    // حساب الصرف القادم
    public function getNextDispenseMileage($currentMileage)
    {
        if (!$this->maintenance_interval) {
            return null;
        }
        
        // الصرف القادم = العداد الحالي + المسافة المقطوعة لكل صرف
        return $currentMileage + $this->maintenance_interval;
    }
    
    // حساب المتبقي حتى الصرف القادم
    public function getRemainingMileage($currentMileage, $lastDispenseMileage)
    {
        if (!$this->maintenance_interval || !$lastDispenseMileage) {
            return null;
        }
        
        $nextMileage = $lastDispenseMileage + $this->maintenance_interval;
        return $nextMileage - $currentMileage;
    }
    
    // التحقق من حالة الصرف
    public function getDispenseStatus($currentMileage, $lastDispenseMileage)
    {
        if (!$this->maintenance_interval || !$lastDispenseMileage) {
            return ['status' => 'unknown', 'message' => '', 'remaining' => null];
        }
        
        $nextMileage = $lastDispenseMileage + $this->maintenance_interval;
        $remaining = $nextMileage - $currentMileage;
        
        if ($remaining > 500) {
            return [
                'status' => 'good',
                'message' => "✅ ممتاز، متبقي {$remaining} كم حتى الصرف التالي",
                'remaining' => $remaining,
                'next_mileage' => $nextMileage
            ];
        } elseif ($remaining > 0 && $remaining <= 500) {
            return [
                'status' => 'warning',
                'message' => "⚠️ تنبيه: متبقي {$remaining} كم فقط حتى الصرف التالي",
                'remaining' => $remaining,
                'next_mileage' => $nextMileage
            ];
        } elseif ($remaining <= 0) {
            return [
                'status' => 'overdue',
                'message' => "🔴 تنبيه: تأخر الصرف بمقدار " . abs($remaining) . " كم، يرجى الصرف فوراً",
                'remaining' => $remaining,
                'next_mileage' => $nextMileage
            ];
        }
        
        return ['status' => 'unknown', 'message' => '', 'remaining' => null];
    }
}