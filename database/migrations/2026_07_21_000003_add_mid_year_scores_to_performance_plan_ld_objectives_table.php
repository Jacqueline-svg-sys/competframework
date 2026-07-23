<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('performance_plan_ld_objectives', function (Blueprint $table) {
            $table->unsignedSmallInteger('mid_year_self_score')->nullable()->after('sort_order');
            $table->text('mid_year_self_comment')->nullable()->after('mid_year_self_score');
            $table->unsignedSmallInteger('mid_year_supervisor_score')->nullable()->after('mid_year_self_comment');
            $table->text('mid_year_supervisor_comment')->nullable()->after('mid_year_supervisor_score');
        });
    }

    public function down(): void
    {
        Schema::table('performance_plan_ld_objectives', function (Blueprint $table) {
            $table->dropColumn([
                'mid_year_self_score',
                'mid_year_self_comment',
                'mid_year_supervisor_score',
                'mid_year_supervisor_comment',
            ]);
        });
    }
};
