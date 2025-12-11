<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationManagerChange extends Model
{
    public $timestamps = false;
    protected $table = 'notifications_manager_changes';
    protected $primaryKey = 'notification_id';

    protected $fillable = [
        'notification_id',
        'campaign_id',
    ];

    public function notification()
    {
        return $this->belongsTo(Notification::class, 'notification_id');
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class, 'campaign_id');
    }
}
