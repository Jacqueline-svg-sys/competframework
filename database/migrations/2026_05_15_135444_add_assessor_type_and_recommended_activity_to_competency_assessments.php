<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('competency_assessments', function (Blueprint $table) {
            if (!Schema::hasColumn('competency_assessments', 'recommended_activity')) {
                $table->text('recommended_activity')->nullable()->after('assessment_score');
            }

            if (!Schema::hasColumn('competency_assessments', 'assessed_by')) {
                $table->unsignedBigInteger('assessed_by')->nullable()->after('recommended_activity');
                $table->foreign('assessed_by')->references('id')->on('users')->onDelete('set null');
            }

            if (!Schema::hasColumn('competency_assessments', 'assessor_type')) {
                $table->enum('assessor_type', ['self', 'manager'])
                      ->default('manager')
                      ->after('assessed_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('competency_assessments', function (Blueprint $table) {
            if (Schema::hasColumn('competency_assessments', 'assessor_type')) {
                $table->dropColumn('assessor_type');
            }

            if (Schema::hasColumn('competency_assessments', 'recommended_activity')) {
                $table->dropColumn('recommended_activity');
            }
        });
    }
};
