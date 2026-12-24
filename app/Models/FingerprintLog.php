<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FingerprintLog extends Model
{
    protected $fillable = ['employee_id', 'timestamp', 'action', 'processed'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}