<?php

namespace Database\Seeders;

use App\Models\Applicant;
use Illuminate\Database\Seeder;

class PopulateResumesSeeder extends Seeder
{
    public function run(): void
    {
        $defaultPath = 'resumes/sample-resume.pdf';

        Applicant::whereNull('resume_path')
            ->update(['resume_path' => $defaultPath]);
    }
}
