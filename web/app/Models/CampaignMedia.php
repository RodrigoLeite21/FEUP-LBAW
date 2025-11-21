<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignMedia extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'campaign_id',
        'media_id',
        'display_order',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function media()
    {
        return $this->belongsTo(Media::class);
    }
}