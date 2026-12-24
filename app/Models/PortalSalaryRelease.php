<?php
// app/Models/PortalSalaryRelease.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalSalaryRelease extends Model
{
    protected $table = 'portal_salary_release';
    
    protected $fillable = [
        'project_id',
        'month',
        'is_visible',
        'created_by',
        'generated_at',
        'generated_by',
        'employee_count',
    ];
    
    protected $casts = [
        'month' => 'date',
        'is_visible' => 'boolean',
        'generated_at' => 'datetime',
    ];
    
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
    
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function generator()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    public function previews()
    {
        return $this->hasMany(PortalPayrollPreview::class, 'portal_salary_release_id');
    }
}