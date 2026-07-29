<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Employee self-answers for Section C, kept separate from the
     * manager's Section C answers — same self-vs-evaluator split used for
     * Section B's self_factor_scores.
     */
    public function up(): void
    {
        Schema::table('probations', function (Blueprint $table) {
            $table->boolean('self_meets_expectations')->nullable()->after('self_factor_comments');
            $table->text('self_meets_expectations_comment')->nullable()->after('self_meets_expectations');
            $table->boolean('self_training_planned')->nullable()->after('self_meets_expectations_comment');
            $table->text('self_training_planned_comment')->nullable()->after('self_training_planned');
            $table->boolean('self_concerns_discussed')->nullable()->after('self_training_planned_comment');
            $table->text('self_concerns_discussed_comment')->nullable()->after('self_concerns_discussed');
            $table->boolean('self_improvement_areas_identified')->nullable()->after('self_concerns_discussed_comment');
            $table->text('self_improvement_areas_comment')->nullable()->after('self_improvement_areas_identified');
        });
    }

    public function down(): void
    {
        Schema::table('probations', function (Blueprint $table) {
            $table->dropColumn([
                'self_meets_expectations', 'self_meets_expectations_comment',
                'self_training_planned', 'self_training_planned_comment',
                'self_concerns_discussed', 'self_concerns_discussed_comment',
                'self_improvement_areas_identified', 'self_improvement_areas_comment',
            ]);
        });
    }
};
