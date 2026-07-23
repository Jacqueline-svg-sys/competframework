<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('successor_competency_scores', function (Blueprint $table) {
            $table->unsignedTinyInteger('duration_years')->nullable()->after('intervention');
            $table->unsignedTinyInteger('duration_months')->nullable()->after('duration_years');
        });
    }

    public function down(): void
    {
        Schema::table('successor_competency_scores', function (Blueprint $table) {
            $table->dropColumn(['duration_years', 'duration_months']);
        });
    }
};
