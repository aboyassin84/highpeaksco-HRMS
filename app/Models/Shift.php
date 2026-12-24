<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
    
   // علاقة المشاريع من خلال الموظفين
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'employees', 'shift_id', 'project_id')
                    ->distinct();
    }

    // لحساب عدد المشاريع الفريدة
    public function getProjectsCountAttribute()
    {
        return $this->employees()
                    ->whereNotNull('project_id')
                    ->distinct('project_id')
                    ->count('project_id');
    }
}