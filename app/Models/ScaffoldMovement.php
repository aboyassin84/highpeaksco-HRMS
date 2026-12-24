<?php
// app/Models/ScaffoldMovement.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScaffoldMovement extends Model
{
    protected $table = 'scaffold_movements';
    
    
    protected $fillable = [
    'scaffold_id', 'from_project_id', 'to_project_id', 'movement_type',
    'quantity', 'balance_before', 'balance_after', 'reason', 'receiver_name', 'movement_date', 'created_by'
];
    protected $casts = [
        'movement_date' => 'date',
    ];
    
    public function scaffold()
    {
        return $this->belongsTo(Scaffold::class);
    }
    
    public function fromProject()
    {
        return $this->belongsTo(Project::class, 'from_project_id');
    }
    
    public function toProject()
    {
        return $this->belongsTo(Project::class, 'to_project_id');
    }
    
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}