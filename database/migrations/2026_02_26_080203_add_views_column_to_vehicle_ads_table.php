<?php
// database/migrations/xxxx_xx_xx_xxxxxx_add_views_column_to_vehicle_ads_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddViewsColumnToVehicleAdsTable extends Migration
{
    public function up()
    {
        Schema::table('vehicle_ads', function (Blueprint $table) {
            $table->unsignedBigInteger('views')->default(0)->after('status');
        });
    }

    public function down()
    {
        Schema::table('vehicle_ads', function (Blueprint $table) {
            $table->dropColumn('views');
        });
    }
}