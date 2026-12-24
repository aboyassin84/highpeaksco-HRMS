<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobTitle extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    // علاقة المسمى الوظيفي مع الموظفين (عن طريق الاسم)
    public function employees()
    {
        return $this->hasMany(Employee::class, 'job_title', 'name');
    }
}