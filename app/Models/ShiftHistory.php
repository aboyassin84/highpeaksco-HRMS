<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShiftHistory extends Model
{
    protected $table = 'shift_histories';
    
    protected $fillable = [
        'employee_id',
        'from_shift_id',
        'to_shift_id',
        'change_date',
        'reason',
        'created_by'
    ];
    
    protected $casts = [
        'change_date' => 'date'
    ];
    
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
    
    public function fromShift()
    {
        return $this->belongsTo(Shift::class, 'from_shift_id');
    }
    
    public function toShift()
    {
        return $this->belongsTo(Shift::class, 'to_shift_id');
    }
    
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    // Scope for easy querying
    public function scopeForEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }
    
    public function scopeOnDate($query, $date)
    {
        return $query->whereDate('change_date', $date);
    }
    
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('change_date', [$startDate, $endDate]);
    }
}