<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Collapses the two free-text fields (short `target` statement + the
     * "Always…" `kpi` behavioural statement) into one `target` field —
     * only `kpi` was meaningfully displayed across the app.
     */
    public function up(): void
    {
        Schema::table('performance_core_value_templates', function ($table) {
            $table->dropColumn('target');
        });

        DB::statement('ALTER TABLE performance_core_value_templates CHANGE kpi target TEXT NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE performance_core_value_templates CHANGE target kpi TEXT NULL');

        Schema::table('performance_core_value_templates', function ($table) {
            $table->text('target')->nullable()->after('core_value');
        });
    }
};
