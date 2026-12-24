<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusContract extends Model
{
    protected $fillable = [
        'name',
        'project_id',
        'start_date',
        'end_date',
        'monthly_rent',
        'total_value',
        'driver_name',
        'driver_phone',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}