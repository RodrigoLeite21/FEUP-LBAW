<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationCampaignStatus extends Model
{
    protected $table = 'notifications_campaign_status';
    public $timestamps = false;
    public $incrementing = false;
    protected $primaryKey = 'notification_id';

    protected $fillable = [
        'notification_id',
        'campaign_id',
        'new_status',
    ];

    public function notification()
    {
        return $this->belongsTo(Notification::class, 'notification_id');
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }
}
