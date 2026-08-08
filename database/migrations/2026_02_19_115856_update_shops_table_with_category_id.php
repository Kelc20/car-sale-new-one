<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateShopsTableWithCategoryId extends Migration
{
    public function up()
    {
        Schema::table('shops', function (Blueprint $table) {
            $table->foreignId('category_id')
                  ->nullable()
                  ->after('shop_name')
                  ->constrained('other_categories')
                  ->nullOnDelete();
            
            $table->dropColumn('category');
        });
    }

    public function down()
    {
        Schema::table('shops', function (Blueprint $table) {
            $table->string('category')->after('shop_name');
            
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });
    }
}