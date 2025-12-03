<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable()->after('user_type');
            }
            if (! Schema::hasColumn('users', 'address')) {
                $table->string('address')->nullable()->after('phone');
            }
            if (! Schema::hasColumn('users', 'bio')) {
                $table->text('bio')->nullable()->after('address');
            }
            if (! Schema::hasColumn('users', 'avatar')) {
                $table->string('avatar')->nullable()->after('bio');
            }
            if (! Schema::hasColumn('users', 'links')) {
                $table->text('links')->nullable()->after('avatar');
            }
        });

        Schema::table('applicants', function (Blueprint $table) {
            if (! Schema::hasColumn('applicants', 'resume_path')) {
                $table->string('resume_path')->nullable()->after('availability');
            }
            if (! Schema::hasColumn('applicants', 'skills')) {
                $table->text('skills')->nullable()->after('resume_path');
            }
            if (! Schema::hasColumn('applicants', 'education_level')) {
                $table->string('education_level')->nullable()->after('skills');
            }
            if (! Schema::hasColumn('applicants', 'experience_summary')) {
                $table->text('experience_summary')->nullable()->after('education_level');
            }
            if (! Schema::hasColumn('applicants', 'expected_salary')) {
                $table->string('expected_salary')->nullable()->after('experience_summary');
            }
            if (! Schema::hasColumn('applicants', 'employment_preference')) {
                $table->string('employment_preference')->nullable()->after('expected_salary');
            }
            if (! Schema::hasColumn('applicants', 'languages')) {
                $table->string('languages')->nullable()->after('employment_preference');
            }
        });

        Schema::table('employers', function (Blueprint $table) {
            if (! Schema::hasColumn('employers', 'company_size')) {
                $table->string('company_size')->nullable()->after('industry');
            }
            if (! Schema::hasColumn('employers', 'logo_path')) {
                $table->string('logo_path')->nullable()->after('website');
            }
            if (! Schema::hasColumn('employers', 'hr_contact')) {
                $table->string('hr_contact')->nullable()->after('logo_path');
            }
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
