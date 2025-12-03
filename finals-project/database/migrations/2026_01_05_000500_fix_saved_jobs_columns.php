<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('saved_jobs')) {
            return;
        }

        Schema::table('saved_jobs', function (Blueprint $table) {
            if (! Schema::hasColumn('saved_jobs', 'applicant_id')) {
                $table->unsignedBigInteger('applicant_id')->nullable()->after('id');
            }

            if (! Schema::hasColumn('saved_jobs', 'job_id')) {
                $table->unsignedBigInteger('job_id')->nullable()->after('applicant_id');
            }
        });

        // Add foreign keys if possible; ignore if they already exist or SQLite limitations apply.
        try {
            Schema::table('saved_jobs', function (Blueprint $table) {
                if (Schema::hasColumn('saved_jobs', 'applicant_id')) {
                    $table->foreign('applicant_id')
                        ->references('id')
                        ->on('applicants')
                        ->cascadeOnDelete();
                }

                if (Schema::hasColumn('saved_jobs', 'job_id')) {
                    $table->foreign('job_id')
                        ->references('id')
                        ->on('jobs')
                        ->cascadeOnDelete();
                }
            });
        } catch (\Throwable $e) {
            // Best-effort: if foreign key creation fails (SQLite), continue.
        }

        if (Schema::hasColumn('saved_jobs', 'applicant_id') && Schema::hasColumn('saved_jobs', 'job_id')) {
            DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS saved_jobs_applicant_job_unique ON saved_jobs(applicant_id, job_id)');
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('saved_jobs')) {
            return;
        }

        try {
            Schema::table('saved_jobs', function (Blueprint $table) {
                if (Schema::hasColumn('saved_jobs', 'applicant_id')) {
                    $table->dropForeign(['applicant_id']);
                }
                if (Schema::hasColumn('saved_jobs', 'job_id')) {
                    $table->dropForeign(['job_id']);
                }
            });
        } catch (\Throwable $e) {
            // ignore
        }

        Schema::table('saved_jobs', function (Blueprint $table) {
            if (Schema::hasColumn('saved_jobs', 'applicant_id')) {
                $table->dropColumn('applicant_id');
            }
            if (Schema::hasColumn('saved_jobs', 'job_id')) {
                $table->dropColumn('job_id');
            }
        });

        DB::statement('DROP INDEX IF EXISTS saved_jobs_applicant_job_unique');
    }
};
