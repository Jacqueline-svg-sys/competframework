<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A PIP now carries a single overall comment rather than a running
     * history — keep only the most recent row per plan, then enforce that
     * with a unique constraint so it can never happen again.
     */
    public function up(): void
    {
        $keepIds = DB::table('performance_improvement_plan_notes')
            ->selectRaw('MAX(id) as id')
            ->groupBy('pip_id')
            ->pluck('id');

        DB::table('performance_improvement_plan_notes')
            ->whereNotIn('id', $keepIds)
            ->delete();

        Schema::table('performance_improvement_plan_notes', function (Blueprint $table) {
            $table->unique('pip_id');
        });
    }

    public function down(): void
    {
        Schema::table('performance_improvement_plan_notes', function (Blueprint $table) {
            $table->dropUnique(['pip_id']);
        });
    }
};
