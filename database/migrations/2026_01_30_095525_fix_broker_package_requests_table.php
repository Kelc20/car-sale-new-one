<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add 'expired' to status ENUM
        DB::statement("ALTER TABLE broker_package_requests MODIFY COLUMN status ENUM('pending', 'approved', 'rejected', 'expired') DEFAULT 'pending'");
        
        // 2. Add missing columns
        Schema::table('broker_package_requests', function (Blueprint $table) {
            // User details columns
            if (!Schema::hasColumn('broker_package_requests', 'name')) {
                $table->string('name');
            }
            
            if (!Schema::hasColumn('broker_package_requests', 'email')) {
                $table->string('email');
            }
            
            if (!Schema::hasColumn('broker_package_requests', 'contact_number')) {
                $table->string('contact_number');
            }
            
            // Payment columns
            if (!Schema::hasColumn('broker_package_requests', 'payment_receipt')) {
                $table->string('payment_receipt')->nullable();
            }
            
            if (!Schema::hasColumn('broker_package_requests', 'is_paid')) {
                $table->boolean('is_paid')->default(false);
            }
            
            if (!Schema::hasColumn('broker_package_requests', 'amount_paid')) {
                $table->decimal('amount_paid', 10, 2)->default(0);
            }
            
            // Admin approval columns
            if (!Schema::hasColumn('broker_package_requests', 'approved_by')) {
                $table->foreignId('approved_by')->nullable()->constrained('users');
            }
            
            if (!Schema::hasColumn('broker_package_requests', 'rejected_at')) {
                $table->timestamp('rejected_at')->nullable();
            }
            
            if (!Schema::hasColumn('broker_package_requests', 'rejected_by')) {
                $table->foreignId('rejected_by')->nullable()->constrained('users');
            }
            
            if (!Schema::hasColumn('broker_package_requests', 'starts_at')) {
                $table->timestamp('starts_at')->nullable();
            }
            
            // Additional package limits
            if (!Schema::hasColumn('broker_package_requests', 'max_featured')) {
                $table->integer('max_featured')->default(0);
            }
            
            if (!Schema::hasColumn('broker_package_requests', 'featured_used')) {
                $table->integer('featured_used')->default(0);
            }
        });
    }

    public function down(): void
    {
        // Revert changes if needed
        DB::statement("ALTER TABLE broker_package_requests MODIFY COLUMN status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending'");
        
        Schema::table('broker_package_requests', function (Blueprint $table) {
            $columns = [
                'name', 'email', 'contact_number', 'payment_receipt',
                'is_paid', 'amount_paid', 'approved_by', 'rejected_at',
                'rejected_by', 'starts_at', 'max_featured', 'featured_used'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('broker_package_requests', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};