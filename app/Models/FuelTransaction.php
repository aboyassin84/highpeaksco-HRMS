<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuelTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'fuel_request_id',
        'disbursed_liters',
        'disbursed_at',
        'disbursed_by',
        'notes'
    ];

    protected $casts = [
        'disbursed_at' => 'datetime',
    ];

    public function fuelRequest()
    {
        return $this->belongsTo(FuelRequest::class);
    }
}