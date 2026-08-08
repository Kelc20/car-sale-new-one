<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('broker_package_requests', function (Blueprint $table) {
            // Add the missing columns
            if (!Schema::hasColumn('broker_package_requests', 'rejected_at')) {
                $table->timestamp('rejected_at')->nullable()->after('approved_at');
            }
            
            if (!Schema::hasColumn('broker_package_requests', 'rejected_by')) {
                $table->foreignId('rejected_by')->nullable()->after('rejected_at')->constrained('users');
            }
            
            if (!Schema::hasColumn('broker_package_requests', 'starts_at')) {
                $table->timestamp('starts_at')->nullable()->after('rejected_by');
            }
            
            if (!Schema::hasColumn('broker_package_requests', 'expires_at')) {
                $table->timestamp('expires_at')->nullable()->after('starts_at');
            }
            
            if (!Schema::hasColumn('broker_package_requests', 'max_featured')) {
                $table->integer('max_featured')->default(0)->after('max_ads');
            }
            
            if (!Schema::hasColumn('broker_package_requests', 'featured_used')) {
                $table->integer('featured_used')->default(0)->after('ads_used');
            }
        });
    }

    public function down()
    {
        Schema::table('broker_package_requests', function (Blueprint $table) {
            $table->dropColumn([
                'rejected_at',
                'rejected_by',
                'starts_at',
                'expires_at',
                'max_featured',
                'featured_used'
            ]);
        });
    }
};