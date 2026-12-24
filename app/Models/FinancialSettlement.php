<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancialSettlement extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'candidate_id',
        'amount',
        'currency',
        'description',
        'payment_reference',
        'created_by',
        'settled_by',
        'settled_at',
        'is_settled',
    ];
    
    protected $casts = [
        'amount' => 'decimal:2',
        'is_settled' => 'boolean',
        'settled_at' => 'datetime',
    ];
    
    // العلاقات
    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }
    
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    public function settledBy()
    {
        return $this->belongsTo(User::class, 'settled_by');
    }
    
    // أكسسوارات
    public function getStatusTextAttribute()
    {
        return $this->is_settled ? '✅ تم السداد' : '⏳ في انتظار السداد';
    }
    
    public function getStatusBadgeAttribute()
    {
        return $this->is_settled 
            ? '<span class="badge bg-success">✅ تم السداد</span>'
            : '<span class="badge bg-warning text-dark">⏳ في انتظار السداد</span>';
    }
    
    public function getFormattedAmountAttribute()
    {
        return number_format($this->amount, 2) . ' ' . ($this->currency ?? 'USD');
    }
}