
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            
            // Foreign keys
            $table->foreignId('price_id')->constrained('prices')->onDelete('cascade');
            $table->foreignId('vehicle_ad_id')->constrained('vehicle_ads')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('payment_slip_id')->nullable()->constrained('images')->onDelete('set null');
            
            // Payment details
            $table->string('name');
            $table->text('address');
            $table->string('contact_no');
            $table->string('email');
            $table->text('description')->nullable();
            
            // Amount and payment info
            $table->decimal('amount', 10, 2);
            $table->integer('duration_days');
            
            // Status
            $table->enum('status', ['pending', 'approved', 'rejected', 'suspended'])->default('pending');
            
            // Timestamps
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamp('suspended_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};