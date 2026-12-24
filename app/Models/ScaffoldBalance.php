<?php
// app/Models/ScaffoldBalance.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScaffoldBalance extends Model
{
    protected $table = 'scaffold_balances';
    
    protected $fillable = ['scaffold_id', 'project_id', 'quantity'];
    
    public function scaffold()
    {
        return $this->belongsTo(Scaffold::class);
    }
    
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}