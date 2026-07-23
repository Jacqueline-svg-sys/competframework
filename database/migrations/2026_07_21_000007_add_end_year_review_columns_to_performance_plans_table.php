<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('performance_plans', function (Blueprint $table) {
            $table->timestamp('end_year_self_submitted_at')->nullable()->after('calibrated_at');
            $table->timestamp('end_year_supervisor_submitted_at')->nullable()->after('end_year_self_submitted_at');
            $table->text('end_year_self_comment')->nullable()->after('end_year_supervisor_submitted_at');
            $table->text('end_year_supervisor_comment')->nullable()->after('end_year_self_comment');
        });
    }

    public function down(): void
    {
        Schema::table('performance_plans', function (Blueprint $table) {
            $table->dropColumn([
                'end_year_self_submitted_at',
                'end_year_supervisor_submitted_at',
                'end_year_self_comment',
                'end_year_supervisor_comment',
            ]);
        });
    }
};
