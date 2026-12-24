<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollPayment extends Model
{
    protected $fillable = [
        'employee_id',
        'month',
        'paid_by',
        'paid_at',
        'exchange_rate',
        'paid_amount',
        'paid_amount_lyd',
        'meal_allowance_lyd',
        'notes'
    ];
    
    protected $casts = [
        'paid_at' => 'datetime',
        'month' => 'date'
    ];
    
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
    
    public function paidBy()
    {
        return $this->belongsTo(User::class, 'paid_by');
    }
}