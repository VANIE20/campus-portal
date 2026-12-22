<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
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
            'department_id' => null,
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'student',
            'student_code' => 'STU-2026-'.fake()->unique()->numerify('###'),
            'phone' => fake()->numerify('555-###-####'),
            'joined_at' => fake()->dateTimeBetween('-2 years', '-1 day')->format('Y-m-d'),
            'is_active' => true,
            'bio' => fake()->optional()->sentence(),
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => 'admin',
            'student_code' => 'ADM-2026-'.fake()->unique()->numerify('###'),
        ]);
    }

    public function instructor(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => 'instructor',
            'student_code' => 'FAC-2026-'.fake()->unique()->numerify('###'),
        ]);
    }

    public function student(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => 'student',
            'student_code' => 'STU-2026-'.fake()->unique()->numerify('###'),
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes): array => [
            'email_verified_at' => null,
        ]);
    }
}
