<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Applicant>
 */
class ApplicantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['role' => 'applicant']),
            'headline' => fake()->jobTitle(),
            'resume_path' => null,
            'contact_info' => fake()->email(),
            'location' => fake()->city(),
            'education' => fake()->sentence(3),
            'experience_years' => fake()->numberBetween(0, 15),
            'bio' => fake()->paragraph(),
            'availability' => fake()->randomElement(['Immediately', '30 days', '60 days']),
        ];
    }
}
