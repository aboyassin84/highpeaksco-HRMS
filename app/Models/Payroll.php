<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Payroll extends Model
{
    protected $fillable = [
        'employee_id',
        'month',
        'base_salary',
        'net_salary',
        'total_penalties',
        'total_bonuses',
        'total_allowances',
        'total_advances',
        'currency',
        'project_id',
        'department_id',
        'calculation_type',
        'working_days',
        'absence_days',
        'transaction_id',
        'status',
        'approved_at',
        'approved_by',
        'notes',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'base_salary' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'total_penalties' => 'decimal:2',
        'total_bonuses' => 'decimal:2',
        'total_allowances' => 'decimal:2',
        'total_advances' => 'decimal:2',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function penalties()
    {
        return $this->hasMany(EmployeePenalty::class, 'employee_id', 'employee_id')
            ->whereRaw('DATE_FORMAT(applied_date, "%Y-%m") = ?', [$this->month]);
    }

    public function bonuses()
    {
        return $this->hasMany(EmployeeBonus::class, 'employee_id', 'employee_id')
            ->whereRaw('DATE_FORMAT(applied_date, "%Y-%m") = ?', [$this->month]);
    }

    public function allowances()
    {
        return $this->hasMany(Allowance::class, 'employee_id', 'employee_id')
            ->whereRaw('DATE_FORMAT(date, "%Y-%m") = ?', [$this->month]);
    }

    public function advances()
    {
        return $this->hasMany(Advance::class, 'employee_id', 'employee_id')
            ->where('start_date', '<=', Carbon::parse($this->month . '-01')->endOfMonth());
    }

    public function advanceDeductions()
    {
        return $this->hasMany(AdvanceDeduction::class);
    }
}