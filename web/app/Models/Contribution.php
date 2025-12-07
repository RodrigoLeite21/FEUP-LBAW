<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Contribution extends Model
{
    protected $fillable = [
        'campaign_id',
        'user_id',
        'amount',
        'is_anonymous',
        'is_invalid',
    ];

    public $timestamps = false;

    protected $casts = [
        'created_at' => 'datetime',
        'is_anonymous' => 'boolean',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function refund(): HasOne
    {
        return $this->hasOne(Refund::class,'contribution_id');
    }
}
