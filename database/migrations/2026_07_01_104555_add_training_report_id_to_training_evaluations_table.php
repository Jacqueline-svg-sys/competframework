<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('training_evaluations', function (Blueprint $table) {
            $table->foreignId('training_report_id')
                ->nullable()
                ->after('training_id')
                ->constrained('training_reports')
                ->nullOnDelete();

            $table->unique('training_report_id');
        });
    }

    public function down(): void
    {
        Schema::table('training_evaluations', function (Blueprint $table) {
            $table->dropUnique(['training_report_id']);
            $table->dropConstrainedForeignId('training_report_id');
        });
    }
};