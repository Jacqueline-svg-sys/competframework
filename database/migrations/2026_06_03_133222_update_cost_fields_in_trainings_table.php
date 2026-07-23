<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trainings', function (Blueprint $table) {
            // Remove old single cost field
            $table->dropColumn('training_cost');

            // Add direct & indirect cost breakdown
            $table->decimal('venue_cost', 10, 2)->nullable()->after('budget_code');
            $table->decimal('material_cost', 10, 2)->nullable()->after('venue_cost');
            $table->decimal('facilitator_cost', 10, 2)->nullable()->after('material_cost');
            $table->decimal('travel_cost', 10, 2)->nullable()->after('facilitator_cost');
            $table->decimal('other_direct_cost', 10, 2)->nullable()->after('travel_cost');
            $table->decimal('total_direct_cost', 10, 2)->nullable()->after('other_direct_cost');

            $table->decimal('lost_productivity_cost', 10, 2)->nullable()->after('total_direct_cost');
            $table->decimal('management_time_cost', 10, 2)->nullable()->after('lost_productivity_cost');
            $table->decimal('other_indirect_cost', 10, 2)->nullable()->after('management_time_cost');
            $table->decimal('total_indirect_cost', 10, 2)->nullable()->after('other_indirect_cost');

            $table->decimal('total_cost', 10, 2)->nullable()->after('total_indirect_cost');
            $table->decimal('cost_per_head', 10, 2)->nullable()->after('total_cost');
        });
    }

    public function down(): void
    {
        Schema::table('trainings', function (Blueprint $table) {
            $table->dropColumn([
                'venue_cost', 'material_cost', 'facilitator_cost', 'travel_cost',
                'other_direct_cost', 'total_direct_cost',
                'lost_productivity_cost', 'management_time_cost', 'other_indirect_cost',
                'total_indirect_cost', 'total_cost', 'cost_per_head',
            ]);
            $table->decimal('training_cost', 10, 2)->nullable();
        });
    }
};