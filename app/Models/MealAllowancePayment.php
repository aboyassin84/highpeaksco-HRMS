<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MealAllowancePayment extends Model
{
    use HasFactory;

    protected $table = 'meal_allowance_payments';

    protected $fillable = [
        'project_id',
        'department_id',
        'from_date',
        'to_date',
        'total_days',
        'total_amount',
        'employee_count',
        'payment_method',
        'paid_at',
        'paid_by',
        'notes'
    ];

    protected $casts = [
        'from_date' => 'date',
        'to_date' => 'date',
        'total_days' => 'integer',
        'total_amount' => 'decimal:2',
        'employee_count' => 'integer',
        'paid_at' => 'datetime',
        'created_at' => 'datetime'
    ];

    /**
     * العلاقات
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function paidBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    /**
     * علاقة مع تفاصيل الصرف
     */
    public function details(): HasMany
    {
        return $this->hasMany(MealAllowancePaymentDetail::class, 'payment_id');
    }

    /**
     * سكوب للبحث حسب طريقة الدفع
     */
    public function scopeByPaymentMethod($query, $method)
    {
        return $query->where('payment_method', $method);
    }

    /**
     * سكوب للبحث حسب الفترة
     */
    public function scopeBetweenDates($query, $from, $to)
    {
        return $query->whereBetween('paid_at', [$from, $to]);
    }
}