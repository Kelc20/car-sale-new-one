<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('vehicle_ads', function (Blueprint $table) {
            // Modify the enum to include 'expired'
            $table->enum('status', ['pending', 'approved', 'rejected', 'expired'])
                  ->default('pending')
                  ->change();
        });
    }

    public function down()
    {
        Schema::table('vehicle_ads', function (Blueprint $table) {
            $table->enum('status', ['pending', 'approved', 'rejected'])
                  ->default('pending')
                  ->change();
        });
    }
};