<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonthlyPayrollExclusion extends Model
{
    use HasFactory;

    protected $fillable = ['employee_id', 'payroll_month', 'reason'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}