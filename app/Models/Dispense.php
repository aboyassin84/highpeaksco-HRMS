<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dispense extends Model
{
    protected $fillable = [
        'inventory_item_id', 'vehicle_id', 'quantity', 'current_mileage',
        'dispense_date', 'employee_id', 'board_member_id', 
        'is_filter_dispense', 'notes', 'created_by'
    ];
    
    protected $casts = [
        'dispense_date' => 'date',
        'quantity' => 'decimal:2',
        'is_filter_dispense' => 'boolean'
    ];
    
    // العلاقات
    public function inventoryItem(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class);
    }
    
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }
    
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
    
    public function boardMember(): BelongsTo
    {
        return $this->belongsTo(BoardMember::class);
    }
    
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    // اسم الشخص
    public function getPersonNameAttribute()
    {
        if ($this->employee_id) {
            return $this->employee->name ?? 'غير محدد';
        }
        if ($this->board_member_id) {
            return $this->boardMember->name ?? 'غير محدد';
        }
        return 'غير محدد';
    }
    
    // نوع الشخص
    public function getPersonTypeAttribute()
    {
        if ($this->employee_id) return 'موظف';
        if ($this->board_member_id) return 'مدير';
        return '-';
    }
}