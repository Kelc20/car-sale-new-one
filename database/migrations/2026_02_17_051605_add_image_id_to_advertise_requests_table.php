<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddImageIdToAdvertiseRequestsTable extends Migration
{
    public function up()
    {
        Schema::table('advertise_requests', function (Blueprint $table) {
            // Check if column doesn't exist before adding
            if (!Schema::hasColumn('advertise_requests', 'image_id')) {
                $table->unsignedBigInteger('image_id')->nullable()->after('id');
                $table->foreign('image_id')->references('id')->on('images')->onDelete('set null');
            }
        });
    }

    public function down()
    {
        Schema::table('advertise_requests', function (Blueprint $table) {
            $table->dropForeign(['image_id']);
            $table->dropColumn('image_id');
        });
    }
}