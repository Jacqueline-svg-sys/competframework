<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('performance_plans', function (Blueprint $table) {
            $table->decimal('end_year_calibration_pre_score', 5, 1)->nullable()->after('end_year_supervisor_comment');
            $table->decimal('end_year_calibration_score', 5, 1)->nullable()->after('end_year_calibration_pre_score');
            $table->text('end_year_calibration_comment')->nullable()->after('end_year_calibration_score');
            $table->foreignId('end_year_calibrated_by')->nullable()->after('end_year_calibration_comment')->constrained('users')->nullOnDelete();
            $table->timestamp('end_year_calibrated_at')->nullable()->after('end_year_calibrated_by');
        });
    }

    public function down(): void
    {
        Schema::table('performance_plans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('end_year_calibrated_by');
            $table->dropColumn([
                'end_year_calibration_pre_score',
                'end_year_calibration_score',
                'end_year_calibration_comment',
                'end_year_calibrated_at',
            ]);
        });
    }
};
