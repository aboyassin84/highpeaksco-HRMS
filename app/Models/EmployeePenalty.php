<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeePenalty extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
        
    }

    public function penalty()
    {
        return $this->belongsTo(Penalty::class, 'penalty_id');

    }

    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }
}