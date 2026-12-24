<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExternalPayrollLog extends Model
{
    use HasFactory;

    protected $table = 'external_payroll_logs';

    protected $fillable = [
        'month',
        'month_name',
        'employee_id',
        'employee_name',
        'employee_status',
        'is_active',
        'project_id',
        'project_name',
        'net_salary',
        'currency',
        'net_salary_in_lyd',
        'net_salary_in_usd',
        'meal_allowance_lyd',
        'excluded_from_payroll',
        'exchange_rate',
        'request_data',
        'ip_address',
        'payment_type',
        'refunded_at',
    'refunded_by',
    'received_by',
    'notes',
        'user_agent'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'excluded_from_payroll' => 'boolean',
        'net_salary' => 'decimal:2',
        'net_salary_in_lyd' => 'decimal:2',
        'net_salary_in_usd' => 'decimal:2',
        'meal_allowance_lyd' => 'decimal:2',
        'exchange_rate' => 'decimal:4',
        'request_data' => 'array'
    ];
    
    // إضافة هذه الدوال للعلاقات
public function employee()
{
    return $this->belongsTo(Employee::class, 'employee_id');
}

public function project()
{
    return $this->belongsTo(Project::class, 'project_id');
}
}