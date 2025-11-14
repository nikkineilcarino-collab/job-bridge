<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Skill>
 */
class SkillFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $skills = [
            'Laravel', 'Vue', 'React', 'Tailwind', 'SQL', 'Public Speaking',
            'Project Management', 'Graphic Design', 'Copywriting', 'Data Analysis',
        ];

        return [
            'name' => fake()->randomElement($skills),
            'category' => fake()->randomElement(['Tech', 'Creative', 'Business']),
        ];
    }
}
