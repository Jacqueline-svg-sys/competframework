<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A PIP now carries one comment PER ROLE (admin, manager, employee)
     * instead of a single shared comment — previously whichever role saved
     * last silently overwrote the others'. Existing rows are backfilled
     * from the author's user role, then the unique constraint moves from
     * (pip_id) to (pip_id, role) so each role keeps its own row.
     */
    public function up(): void
    {
        Schema::table('performance_improvement_plan_notes', function (Blueprint $table) {
            $table->string('role')->nullable()->after('user_id');
        });

        DB::statement('
            UPDATE performance_improvement_plan_notes n
            INNER JOIN users u ON u.id = n.user_id
            SET n.role = u.role
        ');

        Schema::table('performance_improvement_plan_notes', function (Blueprint $table) {
            $table->dropUnique(['pip_id']);
            $table->unique(['pip_id', 'role']);
        });
    }

    public function down(): void
    {
        Schema::table('performance_improvement_plan_notes', function (Blueprint $table) {
            $table->dropUnique(['pip_id', 'role']);
            $table->unique('pip_id');
            $table->dropColumn('role');
        });
    }
};
