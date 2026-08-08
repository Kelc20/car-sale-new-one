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
        Schema::create('advice_requests', function (Blueprint $table) {
             $table->id();
            
            // Advice Details
            $table->string('advice_type'); // Buying Advice, Maintenance, Repair
            $table->string('vehicle_category'); // Personal Vehicles, Commercial Vehicles, etc.
            $table->string('consultation_format'); // Phone Call, Video Call, In-Person
            $table->string('urgency_level')->default('normal'); // low, normal, medium, high, urgent, critical
            $table->date('preferred_date')->nullable();
            $table->string('preferred_time')->nullable(); // Morning, Afternoon, Evening
            
            // Vehicle Information
            $table->text('vehicle_information')->nullable();
            $table->text('specific_question');
            
            // Contact Information
            $table->string('name');
            $table->string('phone');
            $table->string('email');
            
            // Status and Tracking
            $table->string('status')->default('pending'); // pending, in_progress, completed, cancelled
            $table->foreignId('assigned_to')->nullable()->constrained('users'); // Which admin/broker is handling
            $table->text('admin_notes')->nullable();
            
            // Timestamps
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes for faster queries
            $table->index('status');
            $table->index('urgency_level');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('advice_requests');
    }
};
