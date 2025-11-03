<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use App\Models\Media;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'username' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'hashed_password' => static::$password ??= Hash::make('password'),
            'profile_picture' => Media::factory(), // Automatically create linked media
            'is_admin' => false,
            'is_banned' => false,
            'is_deleted' => false,
            'created_at' => now(),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_admin' => true,
        ]);
    }

    /**
     * State for banned users.
     */
    public function banned(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_banned' => true,
        ]);
    }

    /**
     * State for deleted users.
     */
    public function deleted(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_deleted' => true,
        ]);
    }
}
