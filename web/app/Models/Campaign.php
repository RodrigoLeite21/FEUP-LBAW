<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\CampaignMedia;
use App\Models\Category;

class Campaign extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'creator_id',
        'category_id',
        'title',
        'description',
        'goal_amount',
        'raised_amount',
        'deadline',
        'status',
    ];

    protected $casts = [
        'goal_amount' => 'decimal:2',
        'raised_amount' => 'decimal:2',
        'deadline' => 'date',
        'created_at' => 'date',
        'updated_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function managers()
    {
        return $this->hasMany(CampaignManager::class);
    }

    public function hasManager($userId)
    {
        return $this->managers()->where('user_id', $userId)->exists();
    }

    public function mediaItems()
    {
        return $this->hasMany(CampaignMedia::class, 'campaign_id')
            ->orderBy('display_order');
    }

    public function updates()
    {
        return $this->hasMany(CampaignUpdate::class)->orderBy('created_at', 'desc');
    }

    public function contributions()
    {
        return $this->hasMany(Contribution::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function followers()
    {
        return $this->belongsToMany(
            User::class,
            'follows',
            'campaign_id',
            'user_id'
        );
    }

    public function bookmarkedBy()
    {
        return $this->belongsToMany(
            User::class,
            'favorites',
            'campaign_id',
            'user_id'
        );
    }

    public function owner()
    {
        return $this->creator();
    }

}