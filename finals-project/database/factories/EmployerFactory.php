<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employer>
 */
class EmployerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['role' => 'employer']),
            'company_name' => fake()->company(),
            'industry' => fake()->randomElement(['BPO', 'Technology', 'Healthcare', 'Education']),
            'address' => fake()->address(),
            'contact_email' => fake()->companyEmail(),
            'contact_number' => fake()->phoneNumber(),
            'website' => fake()->url(),
            'description' => fake()->paragraph(),
        ];
    }
}
