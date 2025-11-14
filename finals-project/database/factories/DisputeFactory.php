<?php

namespace Database\Factories;

use App\Models\Job;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Dispute>
 */
class DisputeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reported_by' => User::factory()->state(['role' => 'applicant']),
            'reporter_role' => 'applicant',
            'target_type' => Job::class,
            'target_id' => Job::factory(),
            'type' => fake()->randomElement(['job', 'application', 'profile']),
            'status' => fake()->randomElement(['open', 'investigating', 'resolved']),
            'description' => fake()->sentence(),
            'resolution_notes' => fake()->boolean() ? fake()->sentence() : null,
        ];
    }
}
