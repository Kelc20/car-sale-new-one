<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('vehicle_ads', function (Blueprint $table) {
            $table->integer('no_of_seats')->nullable()->after('condition');
            $table->json('buyer_requirements')->nullable()->after('no_of_seats');
            $table->json('features')->nullable()->after('buyer_requirements');
        });
    }

    public function down()
    {
        Schema::table('vehicle_ads', function (Blueprint $table) {
            $table->dropColumn(['no_of_seats', 'buyer_requirements', 'features']);
        });
    }
};
