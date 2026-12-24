<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnnualLeaveTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'annual_leave_balance_id',
        'type',
        'date',
        'days',
        'notes',
        'amount',
        'daily_rate',
        'created_by',
    ];

    protected $casts = [
        'date' => 'date',
        'days' => 'decimal:2',
        'amount' => 'decimal:2',
        'daily_rate' => 'decimal:2',
    ];

    // العلاقات
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function balance()
    {
        return $this->belongsTo(AnnualLeaveBalance::class, 'annual_leave_balance_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // الخصائص المحسوبة
    public function getTypeLabelAttribute()
    {
        return [
            'earned' => 'إستحقاق',
            'used' => 'استخدام',
            'settled' => 'تسوية',
            'carried_over' => 'ترحيل',
        ][$this->type] ?? $this->type;
    }

    public function getTypeBadgeAttribute()
    {
        $badges = [
            'earned' => 'bg-success',
            'used' => 'bg-warning text-dark',
            'settled' => 'bg-info',
            'carried_over' => 'bg-primary',
        ];
        
        $class = $badges[$this->type] ?? 'bg-secondary';
        return '<span class="badge ' . $class . '">' . $this->type_label . '</span>';
    }

    public function getDaysFormattedAttribute()
    {
        return number_format($this->days, 2);
    }

    public function getAmountFormattedAttribute()
    {
        return $this->amount ? number_format($this->amount, 2) : '-';
    }
}