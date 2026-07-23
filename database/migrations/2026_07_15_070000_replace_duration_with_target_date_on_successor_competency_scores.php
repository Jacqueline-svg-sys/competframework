<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('successor_competency_scores', function (Blueprint $table) {
            $table->dropColumn(['duration_years', 'duration_months']);
        });

        Schema::table('successor_competency_scores', function (Blueprint $table) {
            // Target completion date for the intervention (calendar year + month), not a duration length.
            $table->unsignedSmallInteger('target_year')->nullable()->after('intervention');
            $table->unsignedTinyInteger('target_month')->nullable()->after('target_year');
        });
    }

    public function down(): void
    {
        Schema::table('successor_competency_scores', function (Blueprint $table) {
            $table->dropColumn(['target_year', 'target_month']);
        });

        Schema::table('successor_competency_scores', function (Blueprint $table) {
            $table->unsignedTinyInteger('duration_years')->nullable()->after('intervention');
            $table->unsignedTinyInteger('duration_months')->nullable()->after('duration_years');
        });
    }
};
