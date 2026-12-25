<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalNotificationRecipient extends Model
{
    use Concerns\UsesPortalConnection;

    protected $table = 'portal_notification_recipients';

    protected $guarded = [];

    protected $casts = [
        'sent_at' => 'datetime',
        'delivered_at' => 'datetime',
        'clicked_at' => 'datetime',
        'read_at' => 'datetime',
        'failed_at' => 'datetime',
    ];

    public function notification()
    {
        return $this->belongsTo(PortalNotification::class, 'notification_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
