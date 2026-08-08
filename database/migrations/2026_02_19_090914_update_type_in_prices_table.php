<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::statement("
            ALTER TABLE prices 
            MODIFY type ENUM(
                'package',
                'extend',
                'single_post',
                'single_ad',
                'promotion',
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
                'extend',
                'single_post',
                'single_ad',
                'promotion'
            ) NOT NULL
        ");
    }
};
