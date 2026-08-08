<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCategoryLimitsToPricesTable extends Migration
{
    public function up()
    {
        // First, modify the existing columns
        Schema::table('prices', function (Blueprint $table) {
            // Remove the old max_listings column
            $table->dropColumn('max_listings');
            
            // Add new column for category-specific limits
            $table->json('category_limits')->nullable()->after('allowed_categories');
        });
    }

    public function down()
    {
        Schema::table('prices', function (Blueprint $table) {
            $table->dropColumn('category_limits');
            $table->integer('max_listings')->nullable()->after('duration_days');
        });
    }
}