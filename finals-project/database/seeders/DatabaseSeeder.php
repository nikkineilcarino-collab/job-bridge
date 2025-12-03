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
use Database\Seeders\BulkAccountsSeeder;
use Database\Seeders\PopulateResumesSeeder;
use Database\Seeders\UpdateJobDescriptionsSeeder;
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
            ['email' => 'admin123@jobbridge.test'],
            [
                'name' => 'Platform Admin',
                'role' => 'admin',
                'user_type' => null,
                'language_preference' => 'en',
                'password' => Hash::make('admin123'),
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

        $skills = Skill::all();

        $demoAccounts = [
            [
                'attributes' => [
                    'name' => 'Ava Santiago',
                    'email' => 'user@jobbridge.test',
                    'password' => Hash::make('password'),
                    'role' => 'applicant',
                    'user_type' => User::TYPE_EMPLOYEE,
                    'bio' => 'Full-stack technologist passionate about inclusive hiring.',
                    'language_preference' => 'en',
                    'email_verified_at' => now(),
                ],
                'profile' => [
                    'headline' => 'Laravel + Vue Senior Engineer',
                    'location' => 'Quezon City, PH',
                    'education' => 'BS Computer Science',
                    'experience_years' => 6,
                    'contact_info' => '0917-000-0000',
                    'availability' => 'Open to full-time remote roles',
                    'resume_path' => 'resumes/demo-ava.pdf',
                ],
            ],
            [
                'attributes' => [
                    'name' => 'Guest Explorer',
                    'email' => 'guest@jobbridge.test',
                    'password' => Hash::make('password'),
                    'role' => 'applicant',
                    'user_type' => User::TYPE_EMPLOYEE,
                    'bio' => 'Sandbox guest account for demos and walkthroughs.',
                    'language_preference' => 'en',
                    'preferences' => ['guest_mode' => true],
                    'email_verified_at' => now(),
                ],
                'profile' => [
                    'headline' => 'Product Research Volunteer',
                    'location' => 'Taguig, PH',
                    'education' => 'BA Communication',
                    'experience_years' => 1,
                    'contact_info' => 'guest@jobbridge.test',
                    'availability' => 'Part-time availability for demos',
                    'resume_path' => 'resumes/demo-guest.pdf',
                ],
            ],
        ];

        foreach ($demoAccounts as $account) {
            $user = User::firstOrCreate(
                ['email' => $account['attributes']['email']],
                $account['attributes']
            );

            $user->employeeProfile()->firstOrCreate();
            $profile = Applicant::firstOrCreate(
                ['user_id' => $user->id],
                array_merge($account['profile'], [
                    'bio' => $user->bio,
                ])
            );

            if ($skills->isNotEmpty()) {
                $sample = $skills->random(min(3, $skills->count()))->pluck('id');

                $profile->skills()->sync(
                    $sample
                        ->mapWithKeys(fn ($id) => [$id => ['proficiency' => 'advanced']])
                        ->toArray()
                );
            }
        }

        $employers = Employer::factory(5)->create();
        $applicants = Applicant::factory(20)->create();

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
                    'skill_snapshot' => json_encode($snapshot),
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

        $this->call(BulkAccountsSeeder::class);
        $this->call(UpdateJobDescriptionsSeeder::class);
        $this->call(PopulateResumesSeeder::class);
    }
}
