<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppliedPenaltyBonus extends Model
{
    protected $guarded = [];

    // علاقات models الأخرى
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function penalty()
    {
        return $this->belongsTo(Penalty::class);
    }

    public function bonus()
    {
        return $this->belongsTo(Bonus::class);
    }
}