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
    Schema::table('employees', function (Blueprint $table) {
        $table->renameColumn('udemy_group', 'user_category');
    });

    // Remap old values to new category names
    DB::table('employees')->where('user_category', 'Group_1')->update(['user_category' => 'L&D Group 1']);
    DB::table('employees')->where('user_category', 'Group_2')->update(['user_category' => 'L&D Group 2']);
    DB::table('employees')->where('user_category', 'GIP_Group_1')->update(['user_category' => 'GIP Group 1']);
    DB::table('employees')->where('user_category', 'GIP_Group_2')->update(['user_category' => 'GIP Group 2']);
    DB::table('employees')->whereIn('user_category', ['Group_3', 'NA'])->update(['user_category' => null]);
}

public function down(): void
{
    Schema::table('employees', function (Blueprint $table) {
        $table->renameColumn('user_category', 'udemy_group');
    });
}
};
