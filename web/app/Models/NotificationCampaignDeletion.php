<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationCampaignDeletion extends Model
{
    protected $table = 'notifications_campaign_deletions';
    public $timestamps = false;
    public $incrementing = false;
    protected $primaryKey = 'notification_id';

    protected $fillable = [
        'notification_id',
        'campaign_id',
    ];
}
