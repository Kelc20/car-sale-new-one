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
        DB::statement("
            ALTER TABLE payments 
            MODIFY type ENUM(
                'package',
                'promotion',
                'extend',
                'post',
                'ad',
                'boost',
                'shop'
            ) NOT NULL
        ");
    }

    public function down()
    {
        DB::statement("
            ALTER TABLE prices 
            MODIFY type ENUM(
                'package',
                'promotion',
                'extend',
                'post',
                'ad',
                'boost',
            ) NOT NULL
        ");
    }
};
