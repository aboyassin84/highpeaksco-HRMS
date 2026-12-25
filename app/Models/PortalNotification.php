<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalNotification extends Model
{
    use Concerns\UsesPortalConnection;

    protected $table = 'portal_notifications';

    protected $guarded = [];

    protected $casts = [
        'data' => 'array',
    ];

    public function recipients()
    {
        return $this->hasMany(PortalNotificationRecipient::class, 'notification_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
