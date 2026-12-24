<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penalty extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function employeePenalties()
    {
        return $this->hasMany(EmployeePenalty::class);
    }
}