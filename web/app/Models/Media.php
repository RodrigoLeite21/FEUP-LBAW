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

    public static function upload(UploadedFile $file, MediaContext $context): self
    {
        // Validate the file first
        self::validateFile($file, $context);

        return DB::transaction(function () use ($file) {
            try {
                $folder = 'uploads';
                $filename = now()->format('Ymd_His') . '_' . $file->getClientOriginalName();

                $path = $file->storeAs($folder, $filename, 'public');

                return self::create([
                    'is_video' => str_starts_with($file->getMimeType(), 'video'),
                    'relative_path' => $path,
                    'uploaded_at' => now(),
                ]);

            } catch (\Throwable $e) {
                // Roll back file if DB transaction fails
                if (isset($path) && Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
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
