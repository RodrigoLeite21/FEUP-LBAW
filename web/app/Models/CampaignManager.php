<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignManager extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'campaign_id',
        'user_id',
        'is_creator',
    ];

    protected $casts = [
        'is_creator' => 'boolean',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function updates()
    {
        return $this->hasMany(CampaignUpdate::class, 'manager_id');
    }
}