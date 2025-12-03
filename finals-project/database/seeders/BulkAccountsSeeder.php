<?php

namespace Database\Seeders;

use App\Models\Applicant;
use App\Models\Employer;
use App\Models\Job;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class BulkAccountsSeeder extends Seeder
{
    public function run(): void
    {
        $targetApplicants = 700;
        $targetEmployers = 300;

        $currentApplicants = Applicant::count();
        $currentEmployers = Employer::count();

        $createApplicants = max(0, $targetApplicants - $currentApplicants);
        $createEmployers = max(0, $targetEmployers - $currentEmployers);

        if ($createApplicants === 0 && $createEmployers === 0) {
            return;
        }

        $skills = Skill::all();
        $faker = fake();

        $newEmployers = collect();

        if ($createEmployers > 0) {
            $newEmployers = Employer::factory($createEmployers)
                ->create()
                ->each(function (Employer $employer) use ($faker) {
                    $employer->update([
                        'company_size' => $faker->randomElement(['1-10', '11-50', '51-200', '200+']),
                        'hr_contact' => $faker->name(),
                        'logo_path' => null,
                    ]);
                });

            // Give each new employer a couple of jobs with skills.
            $newEmployers->each(function (Employer $employer) use ($skills) {
                $jobs = Job::factory(rand(1, 2))->create([
                    'employer_id' => $employer->id,
                    'status' => 'open',
                    'posted_date' => now(),
                ]);

                $jobs->each(function (Job $job) use ($skills) {
                    if ($skills->isNotEmpty()) {
                        $job->skills()->sync($skills->random(min(4, $skills->count()))->pluck('id'));
                    }
                });
            });
        }

        if ($createApplicants > 0) {
            $newApplicants = Applicant::factory($createApplicants)->create();

            if ($skills->isNotEmpty()) {
                $newApplicants->each(function (Applicant $applicant) use ($skills) {
                    $applicant->skills()->sync(
                        $skills->random(min(5, $skills->count()))
                            ->pluck('id')
                            ->mapWithKeys(fn ($id) => [$id => ['proficiency' => fake()->randomElement(['beginner', 'intermediate', 'advanced'])]])
                            ->toArray()
                    );
                });
            }
        }
    }
}
