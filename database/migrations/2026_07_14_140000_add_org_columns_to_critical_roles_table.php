<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('critical_roles', function (Blueprint $table) {
            $table->foreignId('subsidiary_id')
                  ->nullable()
                  ->after('job_title')
                  ->constrained('subsidiaries')
                  ->nullOnDelete();

            $table->foreignId('company_id')
                  ->nullable()
                  ->after('subsidiary_id')
                  ->constrained('companies')
                  ->nullOnDelete();
        });

        Schema::table('critical_roles', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'risk_level']);
        });
    }

    public function down(): void
    {
        Schema::table('critical_roles', function (Blueprint $table) {
            $table->boolean('is_active')->default(true);
            $table->enum('risk_level', ['Critical', 'Non-Critical'])->default('Critical');
        });

        Schema::table('critical_roles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('company_id');
            $table->dropConstrainedForeignId('subsidiary_id');
        });
    }
};
