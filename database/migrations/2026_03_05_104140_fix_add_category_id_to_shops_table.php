<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FixAddCategoryIdToShopsTable extends Migration
{
    public function up()
    {
        Schema::table('shops', function (Blueprint $table) {
            // Only add category_id if it doesn't exist
            if (!Schema::hasColumn('shops', 'category_id')) {
                $table->foreignId('category_id')
                      ->nullable()
                      ->after('shop_name')
                      ->constrained('other_categories')
                      ->nullOnDelete();
            }
            
            // Drop old category column if it exists
            if (Schema::hasColumn('shops', 'category')) {
                $table->dropColumn('category');
            }
        });
    }

    public function down()
    {
        Schema::table('shops', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
            $table->string('category')->nullable()->after('shop_name');
        });
    }
}