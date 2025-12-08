<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddImageToSubscriptionsTable extends Migration
{
     /**
     * Run the migrations.
     *database\migrations\2024_09_09_210523_add_image_to_subscriptions_table.php
     * 
     */
    public function up()
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->string('image')->nullable()->after('description'); // Añadimos el campo 'image'
        });
    }

    public function down()
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn('image'); // Eliminamos el campo 'image' si hacemos rollback
        });
    }
}
