<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Advance extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function deductions()
    {
        return $this->hasMany(AdvanceDeduction::class);
    }

    public function deferrals()
    {
        return $this->hasMany(AdvanceDeferral::class);
    }

    public function paidAmount(): float
    {
        return round((float) $this->deductions->sum('amount'), 2);
    }

    public function remainingAmount(): float
    {
        return max(0, round((float) $this->amount - $this->paidAmount(), 2));
    }
}