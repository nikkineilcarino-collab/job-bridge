<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('user_type');
            $table->string('address')->nullable()->after('phone');
            $table->text('bio')->nullable()->after('address');
            $table->string('avatar')->nullable()->after('bio');
            $table->text('links')->nullable()->after('avatar');
        });

        Schema::table('applicants', function (Blueprint $table) {
            $table->string('resume_path')->nullable()->after('availability');
            $table->text('skills')->nullable()->after('resume_path');
            $table->string('education_level')->nullable()->after('skills');
            $table->text('experience_summary')->nullable()->after('education_level');
            $table->string('expected_salary')->nullable()->after('experience_summary');
            $table->string('employment_preference')->nullable()->after('expected_salary');
            $table->string('languages')->nullable()->after('employment_preference');
        });

        Schema::table('employers', function (Blueprint $table) {
            $table->string('company_size')->nullable()->after('industry');
            $table->string('logo_path')->nullable()->after('website');
            $table->string('hr_contact')->nullable()->after('logo_path');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'address', 'bio', 'avatar', 'links']);
        });

        Schema::table('applicants', function (Blueprint $table) {
            $table->dropColumn([
                'resume_path',
                'skills',
                'education_level',
                'experience_summary',
                'expected_salary',
                'employment_preference',
                'languages',
            ]);
        });

        Schema::table('employers', function (Blueprint $table) {
            $table->dropColumn(['company_size', 'logo_path', 'hr_contact']);
        });
    }
};
