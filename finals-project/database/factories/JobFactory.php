<?php

namespace Database\Factories;

use App\Models\Employer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Job>
 */
class JobFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $statuses = ['draft', 'open', 'paused', 'closed'];
        $types = ['full_time', 'part_time', 'contract', 'internship'];

        return [
            'employer_id' => Employer::factory(),
            'title' => fake()->jobTitle(),
            'location' => fake()->city(),
            'employment_type' => fake()->randomElement($types),
            'work_setup' => fake()->randomElement(['onsite', 'hybrid', 'remote']),
            'description' => fake()->paragraph(),
            'requirements' => implode(', ', fake()->words(6)),
            'salary_range' => '₱' . fake()->numberBetween(20, 80) . 'k - ₱' . fake()->numberBetween(81, 150) . 'k',
            'status' => fake()->randomElement($statuses),
            'posted_date' => now()->subDays(fake()->numberBetween(0, 60)),
            'metadata' => [
                'featured' => fake()->boolean(),
                'priority' => fake()->numberBetween(1, 5),
            ],
        ];
    }
}
