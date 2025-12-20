<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationBan extends Model
{
    protected $table = 'notifications_bans';
    public $timestamps = false;
    public $incrementing = false;
    protected $primaryKey = 'notification_id';

    protected $fillable = [
        'notification_id',
        'is_banned',
    ];

    protected $casts = [
        'is_banned' => 'boolean',
    ];

    public function notification()
    {
        return $this->belongsTo(Notification::class, 'notification_id');
    }
}
