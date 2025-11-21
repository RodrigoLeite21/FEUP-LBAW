<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignUpdate extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'campaign_id',
        'manager_id',
        'message',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function manager()
    {
        return $this->belongsTo(CampaignManager::class);
    }
}