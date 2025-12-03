<?php

namespace Database\Seeders;

use App\Models\Job;
use Illuminate\Database\Seeder;

class UpdateJobDescriptionsSeeder extends Seeder
{
    public function run(): void
    {
        $faker = fake();

        $descriptionTemplates = [
            "As a %s, you will partner with design and QA to ship weekly increments. You own tickets end to end, review pull requests, and flag risks early so hiring teams stay on track.",
            "We need a %s who keeps stakeholders in sync, documents decisions, and unblocks teammates quickly. You will balance hands-on execution with clear, friendly communication.",
            "In this %s role, you'll scale our product by improving reliability, addressing user feedback, and proposing process tweaks that make hiring smoother for everyone.",
            "Join as a %s to deliver consistent, high-quality work while collaborating across product, support, and operations. You'll keep the backlog healthy and iterate based on feedback.",
        ];

        $requirementsTemplates = [
            "3+ years in a similar role; comfortable async; writes clear updates for non-technical teammates; proactive about raising blockers.",
            "Experience with modern tooling (Git, CI/CD, ticketing). Proven track record delivering against timelines with cross-functional teams.",
            "Strong written and verbal communication; organized with backlogs and checklists; willing to iterate quickly based on feedback.",
            "Comfort working with changing requirements; able to prioritize; collaborates closely with hiring managers and candidates.",
        ];

        Job::chunk(500, function ($jobs) use ($faker, $descriptionTemplates, $requirementsTemplates) {
            foreach ($jobs as $job) {
                $salaryMin = $faker->numberBetween(20000, 60000);
                $salaryMax = $salaryMin + $faker->numberBetween(10000, 80000);

                $job->update([
                    'description' => sprintf($faker->randomElement($descriptionTemplates), $job->title),
                    'requirements' => $faker->randomElement($requirementsTemplates),
                    'salary_range' => "PHP {$salaryMin} - PHP {$salaryMax} per month",
                ]);
            }
        });
    }
}
