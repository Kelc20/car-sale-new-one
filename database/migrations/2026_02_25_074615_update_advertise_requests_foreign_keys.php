<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Drop the existing foreign key
        Schema::table('advertise_requests', function (Blueprint $table) {
            $table->dropForeign(['payment_id']);
        });
        
        // Re-add with CASCADE ON DELETE
        Schema::table('advertise_requests', function (Blueprint $table) {
            $table->foreign('payment_id')
                  ->references('id')
                  ->on('payments')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        // Drop the cascade foreign key
        Schema::table('advertise_requests', function (Blueprint $table) {
            $table->dropForeign(['payment_id']);
        });
        
        // Re-add without cascade
        Schema::table('advertise_requests', function (Blueprint $table) {
            $table->foreign('payment_id')
                  ->references('id')
                  ->on('payments');
        });
    }
};