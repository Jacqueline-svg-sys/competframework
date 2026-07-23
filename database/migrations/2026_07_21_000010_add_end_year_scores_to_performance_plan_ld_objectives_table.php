<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('performance_plan_ld_objectives', function (Blueprint $table) {
            $table->unsignedSmallInteger('end_year_self_score')->nullable()->after('mid_year_supervisor_comment');
            $table->text('end_year_self_comment')->nullable()->after('end_year_self_score');
            $table->unsignedSmallInteger('end_year_supervisor_score')->nullable()->after('end_year_self_comment');
            $table->text('end_year_supervisor_comment')->nullable()->after('end_year_supervisor_score');
        });
    }

    public function down(): void
    {
        Schema::table('performance_plan_ld_objectives', function (Blueprint $table) {
            $table->dropColumn([
                'end_year_self_score',
                'end_year_self_comment',
                'end_year_supervisor_score',
                'end_year_supervisor_comment',
            ]);
        });
    }
};
