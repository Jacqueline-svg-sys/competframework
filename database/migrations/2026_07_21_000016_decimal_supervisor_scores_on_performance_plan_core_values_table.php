<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Core Value supervisor scoring moves to a fixed frequency scale
     * (Always=2.0/Usually=1.5/Sometimes=1.0/Rarely=0.5/Never=0.0), stored as
     * the literal decimal — Target/L&D supervisor scores are untouched and
     * stay smallint (0-200%).
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE performance_plan_core_values MODIFY mid_year_supervisor_score DECIMAL(2,1) UNSIGNED NULL');
        DB::statement('ALTER TABLE performance_plan_core_values MODIFY end_year_supervisor_score DECIMAL(2,1) UNSIGNED NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE performance_plan_core_values MODIFY mid_year_supervisor_score SMALLINT UNSIGNED NULL');
        DB::statement('ALTER TABLE performance_plan_core_values MODIFY end_year_supervisor_score SMALLINT UNSIGNED NULL');
    }
};
