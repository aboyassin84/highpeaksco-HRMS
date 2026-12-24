<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmploymentInterruption extends Model
{
    protected $table = 'employment_interruptions';
    
    protected $fillable = [
        'employee_id',
        'break_start_date',
        'break_end_date',
        'break_reason',
        'notes'
    ];
    
    protected $casts = [
        'break_start_date' => 'date',
        'break_end_date' => 'date',
    ];
    
    // العلاقة مع الموظف
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
    
    // نطاق للمرونة في الاستعلام
    public function scopeOpen($query)
    {
        return $query->whereNull('break_end_date');
    }
    
    public function scopeClosed($query)
    {
        return $query->whereNotNull('break_end_date');
    }
    
    public function scopeForEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }
}