<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rent_bookings', function (Blueprint $table) {
            $table->id();
            
            // user who rents the vehicle
            $table->unsignedBigInteger('rented_by');

            // vehicle being rented
            $table->unsignedBigInteger('vehicle_id');

            // start + end date and time
            $table->dateTime('start_datetime');
            $table->dateTime('end_datetime');

            $table->timestamps();

            // Foreign keys (optional but recommended)
            $table->foreign('vehicle_id')
                ->references('id')->on('vehicle_ads')
                ->onDelete('cascade');

            $table->foreign('rented_by')
                ->references('id')->on('users')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rent_bookings');
    }
};
