<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePricesTable extends Migration
{
    public function up()
    {
        Schema::create('prices', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['package', 'extend', 'single_post', 'single_ad', 'promotion']);
            $table->decimal('price', 10, 2);
            $table->integer('duration_days')->nullable(); // Duration in days
            $table->json('allowed_categories')->nullable(); // For package: ['post', 'ad', 'broker_post', etc.]
            $table->integer('max_listings')->nullable(); // Maximum listings allowed
            $table->boolean('featured')->default(false);
            $table->boolean('urgent')->default(false);
            $table->boolean('highlighted')->default(false);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('prices');
    }
}