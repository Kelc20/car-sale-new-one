<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProvinceAndDistrictToVehicleAdsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vehicle_ads', function (Blueprint $table) {
            $table->string('contact_province')->nullable()->after('contact_email');
            
            $table->string('contact_district')->nullable()->after('contact_province');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('vehicle_ads', function (Blueprint $table) {
            $table->dropColumn(['contact_province', 'contact_district']);
        });
    }
}