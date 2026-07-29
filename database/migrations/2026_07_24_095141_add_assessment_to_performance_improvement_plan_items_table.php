<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Lets an admin record, per flagged item, whether the employee has
     * since met or not met it — with a comment explaining the call.
     */
    public function up(): void
    {
        Schema::table('performance_improvement_plan_items', function (Blueprint $table) {
            $table->string('assessment')->nullable()->after('score');
            $table->text('assessment_comment')->nullable()->after('assessment');
            $table->foreignId('assessed_by')->nullable()->after('assessment_comment')->constrained('users')->nullOnDelete();
            $table->timestamp('assessed_at')->nullable()->after('assessed_by');
        });
    }

    public function down(): void
    {
        Schema::table('performance_improvement_plan_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('assessed_by');
            $table->dropColumn(['assessment', 'assessment_comment', 'assessed_at']);
        });
    }
};
