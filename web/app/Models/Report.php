<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'reporter_id',
        'reported_campaign_id',
        'reported_comment_id',
        'reason',
        'status',
        'created_at',
    ];

    public $timestamps = false;

    protected $casts = [
        'created_at' => 'date',
    ];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function reportedCampaign()
    {
        return $this->belongsTo(Campaign::class, 'reported_campaign_id');
    }

    public function reportedComment()
    {
        return $this->belongsTo(Comment::class, 'reported_comment_id');
    }

    public function notifications()
    {
        return $this->hasManyThrough(
            Notification::class,
            NotificationReport::class,
            'report_id',      
            'id',             
            'id',             
            'notification_id' 
        );
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeReviewed($query)
    {
        return $query->where('status', 'reviewed');
    }

    public function scopeDismissed($query)
    {
        return $query->where('status', 'dismissed');
    }
}