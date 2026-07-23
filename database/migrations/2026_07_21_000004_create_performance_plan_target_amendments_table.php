<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_plan_target_amendments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('performance_plan_target_id')
                ->constrained('performance_plan_targets', 'id', 'pp_target_amendments_target_id_fk')
                ->cascadeOnDelete();
            $table->string('field');
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_plan_target_amendments');
    }
};
