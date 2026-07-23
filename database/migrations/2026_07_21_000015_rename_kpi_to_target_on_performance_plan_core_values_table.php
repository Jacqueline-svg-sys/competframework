<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('performance_plan_core_values', function ($table) {
            $table->dropColumn('target');
        });

        DB::statement('ALTER TABLE performance_plan_core_values CHANGE kpi target TEXT NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE performance_plan_core_values CHANGE target kpi TEXT NULL');

        Schema::table('performance_plan_core_values', function ($table) {
            $table->text('target')->nullable()->after('core_value');
        });
    }
};
