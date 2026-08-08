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
    Schema::table('users', function (Blueprint $table) {

        // Add fields only if they don't exist
        if (!Schema::hasColumn('users', 'role')) {
            $table->enum('role', ['seller', 'buyer', 'broker'])->default('buyer')->after('password');
        }

        if (!Schema::hasColumn('users', 'contact_number')) {
            $table->string('contact_number')->nullable()->after('role');
        }

        if (!Schema::hasColumn('users', 'location')) {
            $table->string('location')->nullable()->after('contact_number');
        }
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['role', 'phone', 'location']);
    });
}

};
