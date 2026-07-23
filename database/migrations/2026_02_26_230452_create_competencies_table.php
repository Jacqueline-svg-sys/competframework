<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('competencies', function (Blueprint $table) {
            $table->id();
            $table->string('competency_type')->nullable();
            $table->string('broad_competency')->nullable();
            $table->string('sub_competency')->unique();
            $table->text('definition')->nullable();
            $table->text('awareness_lmi_1_4')->nullable();
            $table->text('knowledge_lmi_5_6')->nullable();
            $table->text('skill_lmi_7_9')->nullable();
            $table->text('advanced_lmi_10_11')->nullable();
            $table->text('expert_lmi_12_15')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competencies');
    }
};
