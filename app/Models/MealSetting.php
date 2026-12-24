<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MealSetting extends Model
{
    protected $table = 'meal_settings';
    
    protected $fillable = [
        'project_id',
        'currency',
        'meal_amount',
        'notes'
    ];
    
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}