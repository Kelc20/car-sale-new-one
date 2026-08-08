<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('broker_package_requests', function (Blueprint $table) {
            // Add new columns for both free and paid packages
            $table->string('name')->nullable()->after('price_id');
            $table->string('email')->nullable()->after('name');
            $table->string('contact_number')->nullable()->after('email');
            
            // Payment fields (for paid packages only)
            
            $table->string('payment_receipt')->nullable()->after('contact_number');
            $table->boolean('is_paid')->default(false)->after('payment_receipt');
            $table->decimal('amount_paid', 10, 2)->nullable()->after('is_paid');
        });
    }

    public function down(): void
    {
        Schema::table('broker_package_requests', function (Blueprint $table) {
            $table->dropColumn([
                'name', 
                'email', 
                'contact_number', 
                'payment_receipt', 
                'is_paid', 
                'amount_paid'
            ]);
        });
    }
};