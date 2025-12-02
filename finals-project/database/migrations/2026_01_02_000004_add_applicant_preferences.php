<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applicants', function (Blueprint $table) {
            $table->text('preferred_roles')->nullable()->after('languages');
            $table->text('preferred_locations')->nullable()->after('preferred_roles');
            $table->string('employment_types')->nullable()->after('preferred_locations');
            $table->string('work_setup_preference')->nullable()->after('employment_types');
            $table->integer('expected_salary_min')->nullable()->after('work_setup_preference');
            $table->integer('expected_salary_max')->nullable()->after('expected_salary_min');
            $table->string('job_alert_frequency')->nullable()->after('expected_salary_max');
            $table->string('profile_visibility')->nullable()->after('job_alert_frequency');
            $table->boolean('resume_visibility')->default(true)->after('profile_visibility');
            $table->boolean('contactable_by_employers')->default(true)->after('resume_visibility');
            $table->boolean('notify_application_updates')->default(true)->after('contactable_by_employers');
            $table->boolean('notify_new_messages')->default(true)->after('notify_application_updates');
            $table->boolean('notify_new_matches')->default(true)->after('notify_new_messages');
            $table->boolean('two_factor_enabled')->default(false)->after('notify_new_matches');
        });
    }

    public function down(): void
    {
        Schema::table('applicants', function (Blueprint $table) {
            $table->dropColumn([
                'preferred_roles',
                'preferred_locations',
                'employment_types',
                'work_setup_preference',
                'expected_salary_min',
                'expected_salary_max',
                'job_alert_frequency',
                'profile_visibility',
                'resume_visibility',
                'contactable_by_employers',
                'notify_application_updates',
                'notify_new_messages',
                'notify_new_matches',
                'two_factor_enabled',
            ]);
        });
    }
};
