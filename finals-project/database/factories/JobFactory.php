<?php

namespace Database\Factories;

use App\Models\Employer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories.Factory<\App\Models\Job>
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
        $titles = [
            'Laravel Developer',
            'React Frontend Engineer',
            'Customer Support Associate',
            'Warehouse Associate',
            'Data Analyst',
            'HR Generalist',
            'Project Coordinator',
            'Content Specialist',
        ];

        $title = fake()->randomElement($titles);

        $descriptionTemplates = [
            "{$title} to ship features in weekly sprints, pairing with design and QA. You will own tickets end to end, review pull requests, and raise risks early so the team can deliver on time.",
            "We need a {$title} who can keep stakeholders in sync, document decisions, and unblock the team quickly. You will balance hands-on execution with clear, friendly communication.",
            "As a {$title}, you'll help scale our product by improving reliability, addressing customer feedback, and proposing process tweaks that make hiring smoother for everyone.",
        ];

        $requirementsTemplates = [
            "3+ years in a similar role; comfortable working async-first; confident writing clear updates for non-technical teammates; proactive about raising blockers.",
            "Experience with modern tooling (Git, CI/CD, ticketing). Proven track record delivering against timelines. Able to collaborate across product, design, and support.",
            "Good written and verbal communication; organized with backlogs and checklists; willing to iterate quickly based on feedback from hiring managers and candidates.",
        ];

        $salaryMin = fake()->numberBetween(20000, 60000);
        $salaryMax = $salaryMin + fake()->numberBetween(10000, 80000);

        return [
            'employer_id' => Employer::factory(),
            'title' => $title,
            'location' => fake()->city(),
            'employment_type' => fake()->randomElement($types),
            'work_setup' => fake()->randomElement(['onsite', 'hybrid', 'remote']),
            'description' => fake()->randomElement($descriptionTemplates),
            'requirements' => fake()->randomElement($requirementsTemplates),
            'salary_range' => "PHP {$salaryMin} - PHP {$salaryMax} per month",
            'status' => fake()->randomElement($statuses),
            'posted_date' => now()->subDays(fake()->numberBetween(0, 60)),
            'metadata' => [
                'featured' => fake()->boolean(),
                'priority' => fake()->numberBetween(1, 5),
            ],
        ];
    }
}
