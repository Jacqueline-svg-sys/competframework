<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Employee self-rating for Section B, kept separate from the manager's
     * evaluator ratings (factor_scores/total_score) — mirrors the
     * self-vs-required pattern already used in Competency Assessments.
     */
    public function up(): void
    {
        Schema::table('probations', function (Blueprint $table) {
            $table->json('self_factor_scores')->nullable()->after('factor_comments');
            $table->unsignedTinyInteger('self_total_score')->nullable()->after('self_factor_scores');
            $table->text('self_factor_comments')->nullable()->after('self_total_score');
        });
    }

    public function down(): void
    {
        Schema::table('probations', function (Blueprint $table) {
            $table->dropColumn(['self_factor_scores', 'self_total_score', 'self_factor_comments']);
        });
    }
};
