<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HousingContract extends Model
{
    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'monthly_rent',
        'total_value',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];
}