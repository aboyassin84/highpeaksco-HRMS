<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnnualLeaveBalance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'start_date',
        'end_date',
        'total_earned',
        'used_days',
        'remaining_days',
        'settled_days',
        'settlement_date',
        'settlement_amount',
        'daily_rate',
        'is_settled',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'settlement_date' => 'date',
        'is_settled' => 'boolean',
        'total_earned' => 'decimal:2',
        'used_days' => 'decimal:2',
        'remaining_days' => 'decimal:2',
        'settled_days' => 'decimal:2',
        'settlement_amount' => 'decimal:2',
        'daily_rate' => 'decimal:2',
    ];

    // العلاقات
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function transactions()
    {
        return $this->hasMany(AnnualLeaveTransaction::class);
    }

    // الخصائص المحسوبة
    public function getRemainingDaysFormattedAttribute()
    {
        return number_format($this->remaining_days, 2);
    }

    public function getTotalEarnedFormattedAttribute()
    {
        return number_format($this->total_earned, 2);
    }

    public function getUsedDaysFormattedAttribute()
    {
        return number_format($this->used_days, 2);
    }

    public function getSettlementAmountFormattedAttribute()
    {
        return $this->settlement_amount ? number_format($this->settlement_amount, 2) : '-';
    }

    public function getPeriodAttribute()
    {
        $start = $this->start_date->format('d/m/Y');
        $end = $this->end_date ? $this->end_date->format('d/m/Y') : 'حالياً';
        return $start . ' → ' . $end;
    }

    public function getStatusBadgeAttribute()
    {
        if ($this->is_settled) {
            return '<span class="badge bg-success">✅ مسوى</span>';
        }
        
        if ($this->remaining_days <= 0) {
            return '<span class="badge bg-secondary">⏳ مستنفذ</span>';
        }
        
        if ($this->remaining_days < 5) {
            return '<span class="badge bg-warning text-dark">⚠️ منخفض</span>';
        }
        
        return '<span class="badge bg-primary">✅ نشط</span>';
    }
}