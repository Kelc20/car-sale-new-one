<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExtensionColumnsToAdvertiseRequestsTable extends Migration
{
    public function up()
    {
        Schema::table('advertise_requests', function (Blueprint $table) {
            $table->timestamp('previous_end_date')->nullable()->after('end_date');
            $table->integer('extended_days')->nullable()->after('previous_end_date');
            $table->string('extension_status')->nullable()->after('extended_days'); // pending, approved, rejected
        });
    }

    public function down()
    {
        Schema::table('advertise_requests', function (Blueprint $table) {
            $table->dropColumn(['previous_end_date', 'extended_days', 'extension_status']);
        });
    }
}