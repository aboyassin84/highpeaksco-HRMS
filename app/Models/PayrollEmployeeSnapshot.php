<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayrollEmployeeSnapshot extends Model
{
    use HasFactory;

    protected $fillable = [
        'payroll_approval_id',
        'employee_id',
        'month',
        'employee_name',
        'department_name',
        'project_name',
        'is_active',
        'currency',
        'excluded_from_payroll',
        'attendance_days',
        'absence_days',
        'last_attendance_date',
        'hire_date',
        'base_salary',
        'original_base_salary',
        'total_allowances',
        'total_penalties',
        'total_advances',
        'total_bonuses',
        'meal_allowance',
        'meal_allowance_in_lyd',
        'meal_amount_per_day',               
        'actual_attendance_days_for_meal',
        'net_salary',
        'net_salary_in_lyd',
        'leave_details',
        'penalties_details',
        'bonuses_details',
        'allowances_details',
        'advances_details',
        'snapshot_data',
        'notes',
    ];

    protected $casts = [
        'month' => 'date',
        'hire_date' => 'date',
        'last_attendance_date' => 'date',
        'is_active' => 'boolean',
        'excluded_from_payroll' => 'boolean',
        'base_salary' => 'decimal:2',
        'original_base_salary' => 'decimal:2',
        'total_allowances' => 'decimal:2',
        'total_penalties' => 'decimal:2',
        'total_advances' => 'decimal:2',
        'total_bonuses' => 'decimal:2',
        'meal_allowance' => 'decimal:2',
        'meal_allowance_in_lyd' => 'decimal:2',
        'meal_amount_per_day' => 'decimal:2',               
        'actual_attendance_days_for_meal' => 'integer', 
        'net_salary' => 'decimal:2',
        'net_salary_in_lyd' => 'decimal:2',
        'leave_details' => 'array',
        'penalties_details' => 'array',
        'bonuses_details' => 'array',
        'allowances_details' => 'array',
        'advances_details' => 'array',
        'snapshot_data' => 'array',
        'attendance_days' => 'integer',
        'absence_days' => 'integer',
    ];

    // ========== العلاقات ==========

    public function approval()
    {
        return $this->belongsTo(PayrollApproval::class, 'payroll_approval_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // ========== النطاقات (Scopes) ==========

    public function scopeForEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    public function scopeForMonth($query, $month)
    {
        return $query->where('month', $month);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeExcluded($query)
    {
        return $query->where('excluded_from_payroll', true);
    }

    // ========== الوصولات (Accessors) ==========

    public function getMonthNameAttribute()
    {
        return \Carbon\Carbon::parse($this->month)->translatedFormat('F Y');
    }

    public function getFormattedNetSalaryAttribute()
    {
        return number_format($this->net_salary, 2) . ' ' . $this->currency;
    }

    public function getFormattedNetSalaryInLydAttribute()
    {
        return number_format($this->net_salary_in_lyd, 2) . ' LYD';
    }

    public function getAttendanceSummaryAttribute()
    {
        return "حضور: {$this->attendance_days} يوم" . 
               ($this->absence_days > 0 ? " | غياب: {$this->absence_days} يوم" : "");
    }

    public function getStatusBadgeAttribute()
    {
        if ($this->excluded_from_payroll) {
            return '<span class="badge bg-danger">ممنوع من الصرف</span>';
        }

        return $this->is_active 
            ? '<span class="badge bg-success">نشط</span>'
            : '<span class="badge bg-danger">غير نشط</span>';
    }

    // ========== المنشئات (Mutators) ==========

    public function setMonthAttribute($value)
    {
        // تحويل إلى أول يوم في الشهر: 2024-12-01
        $this->attributes['month'] = \Carbon\Carbon::parse($value)->firstOfMonth()->format('Y-m-d');
    }

    public function setLeaveDetailsAttribute($value)
    {
        $this->attributes['leave_details'] = is_array($value) ? json_encode($value) : $value;
    }

    public function setPenaltiesDetailsAttribute($value)
    {
        $this->attributes['penalties_details'] = is_array($value) ? json_encode($value) : $value;
    }

    public function setBonusesDetailsAttribute($value)
    {
        $this->attributes['bonuses_details'] = is_array($value) ? json_encode($value) : $value;
    }

    public function setAllowancesDetailsAttribute($value)
    {
        $this->attributes['allowances_details'] = is_array($value) ? json_encode($value) : $value;
    }

    public function setAdvancesDetailsAttribute($value)
    {
        $this->attributes['advances_details'] = is_array($value) ? json_encode($value) : $value;
    }

    public function setSnapshotDataAttribute($value)
    {
        $this->attributes['snapshot_data'] = is_array($value) ? json_encode($value) : $value;
    }
}