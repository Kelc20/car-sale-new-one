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
     Schema::create('vehicle_ads', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');

    // Vehicle info
    $table->string('make');
    $table->string('model');
    $table->string('year');
    $table->string('price')->nullable();
    $table->string('mileage');

    $table->foreignId('category_id')->constrained('vehicle_categories');
    $table->foreignId('subcategory_id')->constrained('vehicle_subcategories');

    // Additional details
    $table->string('fuel_type');
    $table->string('transmission');
    $table->string('condition');
    $table->string('engine_size')->nullable();
    $table->string('exterior_color')->nullable();
    $table->string('interior_color')->nullable();

    // Description
    $table->text('description')->nullable();

    // Contact info
    $table->string('contact_name');
    $table->string('contact_phone');
    $table->string('contact_email');
    $table->string('contact_location');

    $table->timestamps();
});
   
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_ads');
    }
};
