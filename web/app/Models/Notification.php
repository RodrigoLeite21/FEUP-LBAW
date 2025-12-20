<?php

namespace App\Models;

use App\Notifications\DatabaseNotificationMail;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'message',
        'is_read',
        'created_at',
    ];

    public $timestamps = false;

    protected $casts = [
        'is_read'    => 'boolean',
        'created_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::created(function (Notification $notification) {
            $user = $notification->user;

            if ($user && $user->email) {
                try {
                    $user->notify(new \App\Notifications\DatabaseNotificationMail($notification));
                } catch (\Throwable $e) {
                    \Log::warning('Failed to send notification email', [
                        'notification_id' => $notification->id,
                        'user_id' => $user->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comment()
    {
        return $this->hasOneThrough(
            Comment::class,
            NotificationComment::class,
            'notification_id',
            'id',
            'id',
            'comment_id'
        );
    }

    public function contribution()
    {
        return $this->hasOneThrough(
            Contribution::class,
            NotificationContribution::class,
            'notification_id',
            'id',
            'id',
            'contribution_id'
        );
    }

    public function campaignUpdate()
    {
        return $this->hasOneThrough(
            CampaignUpdate::class,
            NotificationUpdate::class,
            'notification_id',
            'id',
            'id',
            'update_id'
        );
    }

    public function report()
    {
        return $this->hasOneThrough(
            Report::class,
            NotificationReport::class,
            'notification_id',
            'id',
            'id',
            'report_id'
        );
    }

    public function ban()
    {
        return $this->hasOne(NotificationBan::class, 'notification_id');
    }

    public function campaignStatus()
    {
        return $this->hasOne(NotificationCampaignStatus::class, 'notification_id');
    }

    public function managerResponse()
    {
        return $this->hasOne(NotificationManagerResponse::class, 'notification_id');
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    public function markAsRead()
    {
        $this->update(['is_read' => true]);
    }
}
