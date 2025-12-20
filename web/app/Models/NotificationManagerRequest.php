<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationManagerRequest extends Model
{
    public $timestamps = false;
    protected $table = 'notifications_manager_requests';
    protected $primaryKey = 'notification_id';

    protected $fillable = [
        'notification_id',
        'campaign_id',
        'requester_id',
    ];

    public function notification()
    {
        return $this->belongsTo(Notification::class, 'notification_id');
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class, 'campaign_id');
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }
}
