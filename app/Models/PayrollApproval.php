<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayrollApproval extends Model
{
    use HasFactory;

    protected $fillable = [
        'month',
        'project_id',
        'total_base_salary',
        'total_allowances',
        'total_penalties',
        'total_advances',
        'total_bonuses',
        'total_meal_allowance',
        'net_salary',
        'currency_breakdown',
         'currency_breakdown_lyd',
        'exchange_rate',
        'has_exchange_rate',
        'employee_count',
        'active_employee_count',
        'inactive_employee_count',
        'excluded_count',
        'approved_by',
        'approved_at',
        'status',
        'scope',
        'batch_no',
        'notes',
        'financial_claim_at',
        'financial_claim_by',
    ];

    protected $casts = [
        'month' => 'date',
        'approved_at' => 'datetime',
        'financial_claim_at' => 'datetime',
        'currency_breakdown' => 'array',      // ← الأهم
        'currency_breakdown_lyd' => 'array',  // ← الأهم
        'total_base_salary' => 'decimal:2',
        'total_allowances' => 'decimal:2',
        'total_penalties' => 'decimal:2',
        'total_advances' => 'decimal:2',
        'total_bonuses' => 'decimal:2',
        'total_meal_allowance' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'exchange_rate' => 'decimal:4',
        'employee_count' => 'integer',
          'has_exchange_rate' => 'boolean', 
        'active_employee_count' => 'integer',
        'inactive_employee_count' => 'integer',
        'excluded_count' => 'integer',
        'batch_no' => 'integer',
    ];

    // ========== العلاقات ==========

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }


    public function snapshots()
    {
        return $this->hasMany(PayrollEmployeeSnapshot::class);
    }

    // ========== النطاقات (Scopes) ==========

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeForMonth($query, $month)
    {
        return $query->where('month', $month);
    }

    public function scopeForProject($query, $projectId)
    {
        return $query->where('project_id', $projectId);
    }

    // ========== الوصولات (Accessors) ==========

    public function getMonthNameAttribute()
    {
        return \Carbon\Carbon::parse($this->month)->translatedFormat('F Y');
    }

    public function getFormattedNetSalaryAttribute()
    {
        return number_format($this->net_salary, 2);
    }

    public function getFormattedExchangeRateAttribute()
    {
        return number_format($this->exchange_rate, 4);
    }

    public function getCurrencyBreakdownFormattedAttribute()
    {
        if (empty($this->currency_breakdown)) {
            return 'لا توجد تفاصيل';
        }

        $result = [];
        foreach ($this->currency_breakdown as $currency => $amount) {
            $result[] = number_format($amount, 2) . ' ' . $currency;
        }

        return implode(' + ', $result);
    }

    // ========== المنشئات (Mutators) ==========

    public function setMonthAttribute($value)
    {
        // تحويل إلى أول يوم في الشهر: 2024-12-01
        $this->attributes['month'] = \Carbon\Carbon::parse($value)->firstOfMonth()->format('Y-m-d');
    }

    public function setCurrencyBreakdownAttribute($value)
    {
        if (is_array($value)) {
            $this->attributes['currency_breakdown'] = json_encode($value);
        } else {
            $this->attributes['currency_breakdown'] = $value;
        }
    }
}