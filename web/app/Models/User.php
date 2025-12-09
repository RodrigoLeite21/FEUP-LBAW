<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    // Disable default created_at and updated_at timestamps for this model.
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * Only these fields may be filled using methods like create() or update().
     * This protects against mass-assignment vulnerabilities.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'hashed_password',
        'profile_picture',
        'is_admin',
        'is_banned',
        'is_deleted',
        'created_at',
    ];

    /**
     * The attributes that should be hidden when serializing the model
     * (e.g., to arrays or JSON).
     *
     * @var list<string>
     */
     protected $hidden = [
        'hashed_password',
    ];

    /**
     * The attributes that should be cast to a specific type.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_admin' => 'boolean',
            'is_banned' => 'boolean',
            'is_deleted' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

     public function profilePicture(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'profile_picture');
    }

     /**
     * Override the default password setter.
     * Hashes the password automatically when it’s set.
     */
    public function setHashedPasswordAttribute($value): void
    {
        $this->attributes['hashed_password'] = Hash::make($value);
    }

    /**
     * Get the auth password for the user (used by Laravel Auth).
     */
    public function getAuthPassword(): string
    {
        return $this->hashed_password;
    }

    /**
     * Get all the campaigns managed by the user.
     */
    public function managedCampaigns()
    {
        return $this->belongsToMany(Campaign::class, 'campaign_managers', 'user_id', 'campaign_id');
    }

    /**
     * Check if the user is a manager of a campaign
     */
    public function isManager(Campaign $campaign): bool
    {
        return $this->managedCampaigns()
                    ->where('campaign_id', $campaign->id)
                    ->exists();
    }

    /**
     * Check if the user is the creator of a campaign
     */
    public function isCreator(Campaign $campaign): bool
    {
        return $campaign->creator_id === $this->id;
    }

    public function followedCampaigns()
    {
        return $this->belongsToMany(
            Campaign::class,
            'follows',
            'user_id',
            'campaign_id'
        );
    }

    public function bookmarkedCampaigns()
    {
        return $this->belongsToMany(
            Campaign::class,
            'favorites',
            'user_id',
            'campaign_id'
        );
    }

    public function follows(Campaign $campaign): bool
    {
        return $this->followedCampaigns()
                    ->where('campaign_id', $campaign->id)
                    ->exists();
    }

    public function isBookmarked(Campaign $campaign): bool
    {
        return $this->bookmarkedCampaigns()
                    ->where('campaign_id', $campaign->id)
                    ->exists();
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class)->orderBy('created_at', 'desc');
    }

    public function unreadNotifications()
    {
        return $this->hasMany(Notification::class)->where('is_read', false)->orderBy('created_at', 'desc');
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(Contribution::class)->orderBy('created_at','desc');
    }

    public function createdActiveCampaigns(): bool
    {
        return Campaign::where('creator_id', $this->id)
                       ->where('status', 'active')
                       ->exists();
    }

    public function managesActiveCampaigns(): bool
    {
        return $this->managedCampaigns()
                    ->where('campaigns.status', 'active')
                    ->where('campaign_managers.is_creator', false)
                    ->exists();
    }

}
