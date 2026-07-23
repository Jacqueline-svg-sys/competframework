<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Employee self-scoring of Core Values during Mid-Year Review moves to
     * the same fixed frequency scale already used for supervisor scoring
     * (Always=2.0/Usually=1.5/Sometimes=1.0/Rarely=0.5/Never=0.0), stored as
     * the literal decimal. Target/L&D self scores are untouched and stay
     * smallint (0-200%); End-Year self scoring of Core Values is out of
     * scope for this change and stays smallint too.
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE performance_plan_core_values MODIFY mid_year_self_score DECIMAL(2,1) UNSIGNED NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE performance_plan_core_values MODIFY mid_year_self_score SMALLINT UNSIGNED NULL');
    }
};
