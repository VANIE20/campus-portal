<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'department_id' => Department::factory(),
            'instructor_id' => User::factory()->instructor(),
            'code' => strtoupper(fake()->unique()->bothify('??-###')),
            'title' => fake()->catchPhrase(),
            'credits' => fake()->numberBetween(2, 4),
            'capacity' => fake()->randomElement([20, 25, 30, 40, 50]),
            'level' => fake()->randomElement(['undergraduate', 'graduate', 'elective']),
            'start_date' => fake()->dateTimeBetween('2026-08-20', '2027-02-01')->format('Y-m-d'),
            'is_published' => true,
            'description' => fake()->sentence(14),
        ];
    }
}
