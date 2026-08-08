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
        Schema::create('vehicle_submissions', function (Blueprint $table) {
            $table->id();
    $table->foreignId('vehicle_id')->constrained('vehicle_ads')->onDelete('cascade');

    $table->string('owner_name');
    $table->string('phone');
    $table->string('email')->nullable();

    $table->string('vehicle_make');
    $table->string('vehicle_model');
    $table->string('year');
    $table->decimal('price', 12, 2);
    $table->string('location');
    $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_submissions');
    }
};
