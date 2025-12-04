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

            // Add unique constraint if not present (guard for environments where it already exists)
            if (! $this->uniqueIndexExists('saved_jobs', 'saved_jobs_applicant_id_job_id_unique')) {
                $table->unique(['applicant_id', 'job_id']);
            }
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

    private function uniqueIndexExists(string $table, string $indexName): bool
    {
        $connection = Schema::getConnection();
        $driver = $connection->getDriverName();

        if ($driver === 'sqlite') {
            return collect($connection->select("PRAGMA index_list('{$table}')"))
                ->pluck('name')
                ->contains($indexName);
        }

        if ($driver === 'mysql') {
            return $connection->table('information_schema.statistics')
                ->where('table_schema', $connection->getDatabaseName())
                ->where('table_name', $table)
                ->where('index_name', $indexName)
                ->exists();
        }

        if ($driver === 'pgsql') {
            return $connection->table('pg_indexes')
                ->where('schemaname', 'public')
                ->where('tablename', $table)
                ->where('indexname', $indexName)
                ->exists();
        }

        return false;
    }
};
