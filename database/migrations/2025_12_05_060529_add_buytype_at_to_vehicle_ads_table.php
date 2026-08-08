<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
    {
        Schema::table('vehicle_ads', function (Blueprint $table) {
            $table->decimal('min_price', 12, 2)->nullable()->after('price');
            $table->decimal('max_price', 12, 2)->nullable()->after('min_price');
        });
        DB::statement("ALTER TABLE vehicle_ads MODIFY COLUMN type ENUM('sell', 'rent', 'buy') NOT NULL DEFAULT 'sell'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicle_ads', function (Blueprint $table) {
            $table->dropColumn(['min_price', 'max_price']);
        });
         DB::statement("ALTER TABLE vehicle_ads MODIFY COLUMN type ENUM('sell', 'rent') NOT NULL DEFAULT 'sell'");
    }
};
