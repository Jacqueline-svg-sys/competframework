<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('competency_assessments', function (Blueprint $table) {
            $table->dropUnique('unique_assessment_per_type');

            $table->unique(
                ['employee_id', 'competency_id', 'assessor_type', 'assessment_cycle'],
                'unique_assessment_per_type_cycle'
            );
        });
    }

    public function down(): void
    {
        Schema::table('competency_assessments', function (Blueprint $table) {
            $table->dropUnique('unique_assessment_per_type_cycle');

            $table->unique(
                ['employee_id', 'competency_id', 'assessor_type'],
                'unique_assessment_per_type'
            );
        });
    }
};
