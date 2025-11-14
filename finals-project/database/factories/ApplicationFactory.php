<?php

namespace Database\Factories;

use App\Models\Applicant;
use App\Models\Job;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application>
 */
class ApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'job_id' => Job::factory(),
            'applicant_id' => Applicant::factory(),
            'status' => fake()->randomElement(['pending', 'reviewed', 'interview', 'offered', 'rejected']),
            'apply_date' => now()->subDays(fake()->numberBetween(0, 30)),
            'cover_letter' => fake()->paragraph(),
            'skill_snapshot' => fake()->randomElements(['Laravel', 'Vue', 'SQL', 'Design'], 3),
            'notes' => fake()->sentence(),
        ];
    }
}
