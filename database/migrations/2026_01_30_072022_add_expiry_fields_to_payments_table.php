<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExpiryFieldsToPaymentsTable extends Migration
{
    public function up()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dateTime('start_date')->nullable()->after('approved_at');
            $table->dateTime('end_date')->nullable()->after('start_date');
            $table->boolean('is_active')->default(false)->after('end_date');
        });
    }

    public function down()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
               
                'start_date', 
                'end_date',
                'is_active'
            ]);
        });
    }
}