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
    Schema::table('vehicle_ads', function (Blueprint $table) {
        // Status for admin
        $table->enum('status', ['pending', 'approved', 'rejected'])
              ->default('pending');

        // Type (sell or rent)
        $table->enum('type', ['sell', 'rent'])
              ->default('sell');
    });
}

public function down()
{
    Schema::table('vehicle_ads', function (Blueprint $table) {
        $table->dropColumn(['status', 'type']);
    });
}


};
