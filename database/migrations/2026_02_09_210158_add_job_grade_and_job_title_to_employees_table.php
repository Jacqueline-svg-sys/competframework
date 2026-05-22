<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('employees', function (Blueprint $table) {
        if (!Schema::hasColumn('employees', 'job_title')) {
            $table->string('job_title', 200)->nullable()->after('department_id');
        }
        if (!Schema::hasColumn('employees', 'job_grade')) {
            $table->string('job_grade', 200)->nullable()->after('job_title');
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['job_title', 'job_grade']);
        });
    }
};
