<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskNote extends Model
{
    protected $fillable = [
        'title',
        'body',
        'assigned_to',
        'created_by',
        'read_at',
        'executed_at',
        'executed_by',
    ];

    protected $casts = [
        'read_at' => 'datetime',
        'executed_at' => 'datetime',
    ];

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function executor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'executed_by');
    }

    public function isRead(): bool
    {
        return $this->read_at !== null;
    }

    public function isExecuted(): bool
    {
        return $this->executed_at !== null;
    }
}
