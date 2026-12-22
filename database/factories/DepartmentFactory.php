<?php

namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Department>
 */
class DepartmentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->lexify('???')),
            'name' => fake()->unique()->words(2, true).' Studies',
            'building' => fake()->lastName().' Hall, Room '.fake()->numberBetween(100, 450),
            'accent_color' => fake()->randomElement(['#0d9488', '#0284c7', '#d97706', '#e11d48', '#059669']),
            'established_date' => fake()->dateTimeBetween('-40 years', '-5 years')->format('Y-m-d'),
            'is_active' => true,
            'description' => fake()->sentence(12),
        ];
    }
}
