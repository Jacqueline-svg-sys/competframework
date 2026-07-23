<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('performance_plans', function (Blueprint $table) {
            $table->timestamp('mid_year_self_submitted_at')->nullable()->after('supervisor_comments');
            $table->timestamp('mid_year_supervisor_submitted_at')->nullable()->after('mid_year_self_submitted_at');
            $table->text('mid_year_self_comment')->nullable()->after('mid_year_supervisor_submitted_at');
            $table->text('mid_year_supervisor_comment')->nullable()->after('mid_year_self_comment');
        });
    }

    public function down(): void
    {
        Schema::table('performance_plans', function (Blueprint $table) {
            $table->dropColumn([
                'mid_year_self_submitted_at',
                'mid_year_supervisor_submitted_at',
                'mid_year_self_comment',
                'mid_year_supervisor_comment',
            ]);
        });
    }
};
