<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employers', function (Blueprint $table) {
            if (! Schema::hasColumn('employers', 'company_size')) {
                $table->string('company_size')->nullable()->after('industry');
            }

            if (! Schema::hasColumn('employers', 'hr_contact')) {
                $table->string('hr_contact')->nullable()->after('contact_number');
            }

            if (! Schema::hasColumn('employers', 'logo_path')) {
                $table->string('logo_path')->nullable()->after('description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('employers', function (Blueprint $table) {
            if (Schema::hasColumn('employers', 'logo_path')) {
                $table->dropColumn('logo_path');
            }
            if (Schema::hasColumn('employers', 'hr_contact')) {
                $table->dropColumn('hr_contact');
            }
            if (Schema::hasColumn('employers', 'company_size')) {
                $table->dropColumn('company_size');
            }
        });
    }
};
