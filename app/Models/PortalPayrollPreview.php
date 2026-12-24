<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalPayrollPreview extends Model
{
    protected $fillable = [
        'portal_salary_release_id',
        'employee_id',
        'project_id',
        'month',
        'employee_name',
        'net_salary',
        'currency',
        'payload',
    ];

    protected $casts = [
        'month' => 'date',
        'payload' => 'array',
        'net_salary' => 'decimal:2',
    ];

    public function release()
    {
        return $this->belongsTo(PortalSalaryRelease::class, 'portal_salary_release_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
