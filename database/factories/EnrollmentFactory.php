<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Enrollment>
 */
class EnrollmentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->student(),
            'course_id' => Course::factory(),
            'semester' => fake()->randomElement(['Fall 2026', 'Spring 2027']),
            'status' => fake()->randomElement(['enrolled', 'completed', 'waitlisted', 'dropped']),
            'grade' => fake()->optional(0.6)->randomElement(['A', 'A-', 'B+', 'B', 'C+', 'IP']),
            'enrolled_at' => fake()->dateTimeBetween('2026-08-01', '2026-12-20')->format('Y-m-d'),
            'scholarship_applied' => fake()->boolean(30),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
