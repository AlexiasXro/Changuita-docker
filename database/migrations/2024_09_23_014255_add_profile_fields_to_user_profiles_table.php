<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * database\migrations\2024_09_23_014255_add_profile_fields_to_user_profiles_table.php
     */
    public function up()
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            $table->text('profile_summary')->nullable();
            $table->text('skills')->nullable();
            $table->text('education')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            $table->dropColumn(['profile_summary', 'skills', 'education']);
        });
    }
};
