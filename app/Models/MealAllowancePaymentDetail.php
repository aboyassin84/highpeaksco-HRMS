<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MealAllowancePaymentDetail extends Model
{
    use HasFactory;

    protected $table = 'meal_allowance_payment_details';

    protected $fillable = [
        'payment_id',
        'allowance_id',
        'employee_id',
        'amount',
        'payment_method'
    ];

    protected $casts = [
        'amount' => 'decimal:2'
    ];

    public $timestamps = false;

    /**
     * العلاقات
     */
    public function payment(): BelongsTo
    {
        return $this->belongsTo(MealAllowancePayment::class, 'payment_id');
    }

    public function allowance(): BelongsTo
    {
        return $this->belongsTo(MealAllowance::class, 'allowance_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}