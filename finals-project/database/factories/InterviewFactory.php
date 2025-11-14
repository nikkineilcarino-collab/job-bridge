<?php

namespace Database\Factories;

use App\Models\Application;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Interview>
 */
class InterviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'application_id' => Application::factory(),
            'scheduled_time' => now()->addDays(fake()->numberBetween(1, 14)),
            'mode' => fake()->randomElement(['virtual', 'onsite', 'phone']),
            'status' => fake()->randomElement(['proposed', 'confirmed', 'completed']),
            'meeting_link' => fake()->url(),
            'notes' => fake()->sentence(),
        ];
    }
}
