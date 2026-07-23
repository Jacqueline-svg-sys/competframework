<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('performance_plans', function (Blueprint $table) {
            $table->decimal('calibration_pre_score', 5, 1)->nullable()->after('mid_year_supervisor_comment');
            $table->decimal('calibration_score', 5, 1)->nullable()->after('calibration_pre_score');
            $table->text('calibration_comment')->nullable()->after('calibration_score');
            $table->foreignId('calibrated_by')->nullable()->after('calibration_comment')->constrained('users')->nullOnDelete();
            $table->timestamp('calibrated_at')->nullable()->after('calibrated_by');
        });
    }

    public function down(): void
    {
        Schema::table('performance_plans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('calibrated_by');
            $table->dropColumn([
                'calibration_pre_score',
                'calibration_score',
                'calibration_comment',
                'calibrated_at',
            ]);
        });
    }
};
