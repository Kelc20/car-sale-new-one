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
        Schema::create('broker_details', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
    
        // Personal Information
        $table->string('first_name');
        $table->string('last_name');
        $table->string('email');
        $table->string('phone');
    
       // Business Information
       $table->string('company_name');
       $table->string('license_number')->unique();
       $table->text('business_address');
       $table->string('city');
    
      // Professional Information
      $table->string('years_experience');
      $table->string('experience_type'); // car-sales, motorcycle-sales, etc.
      $table->text('professional_description');
    
      // Documents (file paths)
      $table->string('license_document_path');
      $table->string('insurance_certificate_path');
    
      // Status
      $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
    
      $table->timestamps();
      });
   }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('broker_details');
    }
};
