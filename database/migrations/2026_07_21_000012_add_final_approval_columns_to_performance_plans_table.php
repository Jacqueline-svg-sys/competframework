<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('performance_plans', function (Blueprint $table) {
            $table->decimal('final_score', 5, 1)->nullable()->after('end_year_calibrated_at');
            $table->unsignedTinyInteger('final_rating_value')->nullable()->after('final_score');
            $table->string('final_rating_label')->nullable()->after('final_rating_value');
            $table->foreignId('final_approved_by')->nullable()->after('final_rating_label')->constrained('users')->nullOnDelete();
            $table->timestamp('final_approved_at')->nullable()->after('final_approved_by');
        });
    }

    public function down(): void
    {
        Schema::table('performance_plans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('final_approved_by');
            $table->dropColumn([
                'final_score',
                'final_rating_value',
                'final_rating_label',
                'final_approved_at',
            ]);
        });
    }
};
