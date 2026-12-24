<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollExclusion extends Model
{
    protected $fillable = [
        'employee_id', 
        'month', 
        'reason', 
        'excluded_by'
    ];
    
    protected $casts = [
        'month' => 'date'
    ];
    
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
    
    public function excludedBy()
    {
        return $this->belongsTo(User::class, 'excluded_by');
    }
}