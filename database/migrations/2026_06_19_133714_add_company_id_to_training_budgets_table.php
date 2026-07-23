<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

public function up(): void
{
    Schema::table('subsidiaries', function (Blueprint $table) {
        if (!Schema::hasColumn('subsidiaries', 'is_group_wide')) {
            $table->boolean('is_group_wide')->default(false)->after('name');
        }
    });
}

public function down(): void
{
    Schema::table('training_budgets', function (Blueprint $table) {
        $table->dropForeign(['company_id']);
        $table->dropColumn('company_id');
    });
}
};
