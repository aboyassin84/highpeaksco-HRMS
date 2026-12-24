<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectMonthLock extends Model
{
    protected $fillable = [
        'project_id',
        'month',
        'locked_by',
        'notes',
    ];

    protected $casts = [
        'month' => 'date',
    ];

    public function setMonthAttribute($value)
    {
        $this->attributes['month'] = \Carbon\Carbon::parse($value)->firstOfMonth()->format('Y-m-d');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function lockedBy()
    {
        return $this->belongsTo(User::class, 'locked_by');
    }
}
