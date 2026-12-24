<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdvanceDeferral extends Model
{
    protected $fillable = [
        'advance_id',
        'deferred_month',
    ];

    protected $casts = [
        'deferred_month' => 'date',
    ];

    public function advance()
    {
        return $this->belongsTo(Advance::class);
    }
}