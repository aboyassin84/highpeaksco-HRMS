<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FingerprintSyncEvent extends Model
{
    protected $fillable = [
        'employee_id',
        'event_timestamp',
        'action',
        'device_ip',
        'processed',
        'processed_at',
        'error_message',
        'raw_data',
    ];

    protected $casts = [
        'event_timestamp' => 'datetime',
        'processed' => 'boolean',
        'processed_at' => 'datetime',
        'raw_data' => 'array',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // ✅ سكوب للأحداث غير المعالجة
    public function scopeUnprocessed($query)
    {
        return $query->where('processed', false);
    }
}