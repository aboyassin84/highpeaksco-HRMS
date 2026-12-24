<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneralDeduction extends Model
{
    protected $fillable = [
        'name', 'target_type', 'target_id', 'deduction_type',
        'deduction_value', 'month', 'reason', 'is_active'
    ];
    
    protected $casts = [
        'deduction_value' => 'decimal:2',
        'is_active' => 'boolean',
    ];
    
    public function target()
    {
        if ($this->target_type === 'project') {
            return $this->belongsTo(Project::class, 'target_id');
        }
        if ($this->target_type === 'department') {
            return $this->belongsTo(Department::class, 'target_id');
        }
        if ($this->target_type === 'employee') {
            return $this->belongsTo(Employee::class, 'target_id');
        }
        return null;
    }
}