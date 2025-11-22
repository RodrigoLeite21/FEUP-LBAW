<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'campaign_id',
        'user_id',
        'content',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class, 'reported_comment_id');
    }

    public function notifications()
    {
        return $this->hasManyThrough(
            Notification::class,
            NotificationComment::class,
            'comment_id',
            'id',
            'id',
            'notification_id'
        );
    }
}
