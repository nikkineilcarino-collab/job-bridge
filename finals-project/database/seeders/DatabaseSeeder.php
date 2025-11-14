<?php

namespace Database\Seeders;

use App\Models\Applicant;
use App\Models\Application;
use App\Models\Dispute;
use App\Models\Employer;
use App\Models\Interview;
use App\Models\Job;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@jobbridge.test'],
            [
                'name' => 'Platform Admin',
                'role' => 'admin',
                'language_preference' => 'en',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $skillSet = [
            ['name' => 'Laravel', 'category' => 'Technology'],
            ['name' => 'Vue', 'category' => 'Technology'],
            ['name' => 'React', 'category' => 'Technology'],
            ['name' => 'Data Analysis', 'category' => 'Analytics'],
            ['name' => 'Communication', 'category' => 'Core'],
            ['name' => 'Project Management', 'category' => 'Leadership'],
            ['name' => 'Copywriting', 'category' => 'Creative'],
            ['name' => 'Graphic Design', 'category' => 'Creative'],
            ['name' => 'Customer Support', 'category' => 'Operations'],
        ];

        foreach ($skillSet as $skill) {
            Skill::firstOrCreate($skill);
        }

        $employers = Employer::factory(5)->create();
        $applicants = Applicant::factory(20)->create();

        $skills = Skill::all();

        $applicants->each(function (Applicant $applicant) use ($skills) {
            $applicant->skills()->sync(
                $skills->random(rand(3, 5))
                    ->pluck('id')
                    ->mapWithKeys(fn ($id) => [$id => ['proficiency' => fake()->randomElement(['beginner', 'intermediate', 'advanced'])]])
                    ->toArray()
            );
        });

        $jobs = collect();

        $employers->each(function (Employer $employer) use (&$jobs, $skills) {
            Job::factory(rand(3, 4))
                ->create(['employer_id' => $employer->id])
                ->each(function (Job $job) use (&$jobs, $skills) {
                    $jobs->push($job);
                    $job->skills()->sync($skills->random(rand(2, 4))->pluck('id'));
                });
        });

        $applications = collect();

        $jobs->each(function (Job $job) use ($applicants, $skills, &$applications) {
            $selectedApplicants = $applicants->random(rand(3, 5));

            foreach ($selectedApplicants as $applicant) {
                $snapshot = $applicant->skills->pluck('name')->take(5)->all();

                $application = Application::create([
                    'job_id' => $job->id,
                    'applicant_id' => $applicant->id,
                    'status' => fake()->randomElement(['pending', 'reviewed', 'interview', 'offered']),
                    'apply_date' => now()->subDays(rand(0, 30)),
                    'cover_letter' => fake()->paragraph(),
                    'skill_snapshot' => $snapshot,
                    'notes' => fake()->sentence(),
                ]);

                $applications->push($application);

                if (fake()->boolean(60)) {
                    Interview::factory()->create([
                        'application_id' => $application->id,
                        'mode' => fake()->randomElement(['virtual', 'onsite', 'phone']),
                    ]);
                }
            }
        });

        Dispute::factory()
            ->count(5)
            ->state(fn () => [
                'reported_by' => $applicants->random()->user_id,
                'reporter_role' => 'applicant',
                'target_type' => Job::class,
                'target_id' => $jobs->random()->id,
            ])
            ->create();

        $admin->disputesReported()->create([
            'target_type' => Application::class,
            'target_id' => $applications->first()?->id ?? 1,
            'type' => 'application',
            'status' => 'investigating',
            'description' => 'Manual audit of application flagged by analytics.',
        ]);
    }
}
