<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddAdminRoleToUsersTable extends Migration
{
    public function up()
    {
        
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('seller','buyer','broker','admin') DEFAULT 'buyer' NOT NULL");
        
        
    }

    public function down()
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('seller','buyer','broker') DEFAULT 'buyer' NOT NULL");
        
        
    }
}