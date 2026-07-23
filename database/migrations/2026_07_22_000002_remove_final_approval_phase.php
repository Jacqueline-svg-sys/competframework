<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The Final Approval phase is removed from the process entirely — no
     * plan has ever reached it (final_approved_at was never set on any
     * row), so this drops both the leftover per-cycle phase rows (and their
     * cascaded reopenings) and the now-unused columns on performance_plans.
     */
    public function up(): void
    {
        DB::table('performance_cycle_phases')->where('type', 'final_approval')->delete();

        Schema::table('performance_plans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('final_approved_by');
            $table->dropColumn([
                'final_score',
                'final_rating_value',
                'final_rating_label',
                'final_approved_at',
            ]);
        });
    }

    /**
     * Not reversible — the deleted final_approval phase rows (and any
     * reopenings cascaded with them) can't be reconstructed.
     */
    public function down(): void
    {
        Schema::table('performance_plans', function (Blueprint $table) {
            $table->decimal('final_score', 5, 1)->nullable()->after('end_year_calibrated_at');
            $table->unsignedTinyInteger('final_rating_value')->nullable()->after('final_score');
            $table->string('final_rating_label')->nullable()->after('final_rating_value');
            $table->foreignId('final_approved_by')->nullable()->after('final_rating_label')->constrained('users')->nullOnDelete();
            $table->timestamp('final_approved_at')->nullable()->after('final_approved_by');
        });
    }
};
