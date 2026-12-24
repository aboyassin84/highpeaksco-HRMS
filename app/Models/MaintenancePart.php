<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenancePart extends Model
{
    use HasFactory;

    protected $fillable = [
        'maintenance_id',
        'part_name',
        'part_number',
        'quantity',
        'unit_cost',
        'total_cost',
        'supplier'
    ];

    protected $casts = [
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
    ];

    /**
     * العلاقة مع الصيانة
     */
    public function maintenance()
    {
        return $this->belongsTo(Maintenance::class);
    }

    /**
     * حساب التكلفة الإجمالية للقطعة
     */
    public function calculateTotalCost()
    {
        $this->total_cost = $this->quantity * $this->unit_cost;
        return $this;
    }
}