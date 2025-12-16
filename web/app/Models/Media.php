<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

use Storage;
use DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\UploadedFile;
use App\Enums\MediaContext;
class Media extends Authenticatable
{
    use HasFactory;

    // This project manages timestamps manually.
    public $timestamps = false;

    /** @var list<string> */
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

    public function getUrl(): string
    {
        if ($this->relative_path) {
            $path = public_path($this->relative_path);
            if (file_exists($path)) {
                return asset($this->relative_path);
            }
        }
        
        $folder = 'campaigns';
        
        if (file_exists(public_path($folder . '/default.jpg'))) {
            return asset($folder . '/default.jpg');
        }
        if (file_exists(public_path($folder . '/default.png'))) {
            return asset($folder . '/default.png');
        }
        if (file_exists(public_path($folder . '/default.svg'))) {
            return asset($folder . '/default.svg');
        }
        
        return asset($folder . '/default.jpg');
    }

    public static function upload(UploadedFile $file, MediaContext $context): self
    {
        self::validateFile($file, $context);

        return DB::transaction(function () use ($file, $context) {
            try {
                $folder = match($context) {
                    MediaContext::PROFILE => 'uploads_profile_media',
                    MediaContext::CAMPAIGN => 'uploads_campaign_media',
                };
                
                $filename = $file->hashName();
                $path = $folder . '/' . $filename;

                $file->storeAs($folder, $filename, 'fundly');

                return self::create([
                    'is_video' => str_starts_with($file->getMimeType(), 'video'),
                    'relative_path' => $path,
                    'uploaded_at' => now(),
                ]);

            } catch (\Throwable $e) {
                if (isset($path) && \Storage::disk('fundly')->exists($path)) {
                    \Storage::disk('fundly')->delete($path);
                }

                throw $e;
            }
        });
    }

    private static function validateFile(UploadedFile $file, MediaContext $context): void
    {
        $rules = match ($context) {

            MediaContext::PROFILE => [
                'maxSize' => 2 * 1024 * 1024,
                'allowedMime' => ['image/jpeg', 'image/png', 'image/webp'],
            ],

            MediaContext::CAMPAIGN => [
                'maxSize' => 10 * 1024 * 1024,
                'allowedMime' => [
                    'image/jpeg',
                    'image/jpg',
                    'image/png',
                    'image/webp',
                    'image/gif',

                    'video/mp4',
                    'video/avi',
                    'video/mov',
                    'video/mkv',
                    'video/quicktime',
                    'video/webm',
                ],
            ],
        };

        if ($file->getSize() > $rules['maxSize']) {
            throw ValidationException::withMessages([
                'file' => ['File exceeds maximum allowed size.'],
            ]);
        }

        if (!in_array($file->getMimeType(), $rules['allowedMime'])) {
            throw ValidationException::withMessages([
                'file' => ['Invalid file type.'],
            ]);
        }
    }


}
