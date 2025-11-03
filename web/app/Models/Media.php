<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Media extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\MediaFactory> */
    use HasFactory;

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
        'is_video',
        'relative_path',
        'uploaded_at',
    ];

    /**
     * The attributes that should be cast to a specific type.
     *
     * @return array<string, string>
     */
     protected function casts(): array
    {
        return [
            'is_video' => 'boolean',
            'uploaded_at' => 'datetime',
        ];
    }


     public function profilePicture(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'profile_picture');
    }

     
    /**
     * Get the user that uses this media as a profile picture.
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'profile_picture');
    }
}
