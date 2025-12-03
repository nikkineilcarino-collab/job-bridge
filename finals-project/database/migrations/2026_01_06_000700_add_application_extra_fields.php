<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->string('expected_salary')->nullable()->after('cover_letter');
            $table->date('start_date')->nullable()->after('expected_salary');
            $table->string('preferred_work_setup')->nullable()->after('start_date');
            $table->string('portfolio_url')->nullable()->after('preferred_work_setup');
            $table->text('employer_note')->nullable()->after('portfolio_url');
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn([
                'expected_salary',
                'start_date',
                'preferred_work_setup',
                'portfolio_url',
                'employer_note',
            ]);
        });
    }
};
