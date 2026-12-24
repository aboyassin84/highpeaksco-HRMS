<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectExchangeRate extends Model
{
    protected $fillable = [
        'project_id', 'month', 'exchange_rate', 'notes', 'created_by'
    ];

    protected $casts = [
        'exchange_rate' => 'decimal:2',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}