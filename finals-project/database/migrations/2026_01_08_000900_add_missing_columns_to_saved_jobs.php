<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('saved_jobs', function (Blueprint $table) {
            if (! Schema::hasColumn('saved_jobs', 'applicant_id')) {
                $table->foreignId('applicant_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            }

            if (! Schema::hasColumn('saved_jobs', 'job_id')) {
                $table->foreignId('job_id')->nullable()->after('applicant_id')->constrained()->cascadeOnDelete();
            }

            // Add unique constraint if not present
            $table->unique(['applicant_id', 'job_id']);
        });
    }

    public function down(): void
    {
        Schema::table('saved_jobs', function (Blueprint $table) {
            if (Schema::hasColumn('saved_jobs', 'applicant_id') && Schema::hasColumn('saved_jobs', 'job_id')) {
                $table->dropUnique(['applicant_id', 'job_id']);
            }
            if (Schema::hasColumn('saved_jobs', 'job_id')) {
                $table->dropForeign(['job_id']);
                $table->dropColumn('job_id');
            }
            if (Schema::hasColumn('saved_jobs', 'applicant_id')) {
                $table->dropForeign(['applicant_id']);
                $table->dropColumn('applicant_id');
            }
        });
    }
};
