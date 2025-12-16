<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationManagerResponse extends Model
{
    protected $table = 'notifications_manager_responses';
    public $timestamps = false;
    public $incrementing = false;
    protected $primaryKey = 'notification_id';

    protected $fillable = [
        'notification_id',
        'campaign_id',
        'is_accepted',
    ];

    protected $casts = [
        'is_accepted' => 'boolean',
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
