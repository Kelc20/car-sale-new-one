<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('payments', function (Blueprint $table) {
            // Add shop_id column if it doesn't exist
            if (!Schema::hasColumn('payments', 'shop_id')) {
                $table->unsignedBigInteger('shop_id')->nullable()->after('user_id');
                $table->foreign('shop_id')->references('id')->on('shops')->onDelete('set null');
            }
        });
    }

    public function down()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['shop_id']);
            $table->dropColumn('shop_id');
        });
    }
};