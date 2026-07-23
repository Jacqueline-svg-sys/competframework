<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('critical_roles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('incumbent_id');
        });
    }

    public function down(): void
    {
        Schema::table('critical_roles', function (Blueprint $table) {
            $table->foreignId('incumbent_id')
                  ->nullable()
                  ->after('job_title')
                  ->constrained('employees')
                  ->nullOnDelete();
        });
    }
};
