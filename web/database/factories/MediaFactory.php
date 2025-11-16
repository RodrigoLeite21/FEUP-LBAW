<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Media>
 */
class MediaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'is_video' => fake()->boolean(20), // ~20% chance to be a video
            'relative_path' => fake()->filePath(),
            'uploaded_at' => now(),
        ];
    }

    /**
     * State for image files.
     */
    public function image(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_video' => false,
            'relative_path' => fake()->imageUrl(),
        ]);
    }

    /**
     * State for video files.
     */
    public function video(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_video' => true,
            'relative_path' => fake()->url(), // could represent a local or remote video file
        ]);
    }
}