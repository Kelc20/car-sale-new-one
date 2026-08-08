<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            // Rename seller_id to receiver_id
            $table->renameColumn('seller_id', 'receiver_id');
            
            // Rename buyer_id to sender_id
            $table->renameColumn('buyer_id', 'sender_id');
            
            // Add new columns for messaging system
            $table->boolean('is_read')->default(false)->after('status');
            $table->timestamp('read_at')->nullable()->after('is_read');
            $table->foreignId('parent_message_id')->nullable()->after('sender_id')
                  ->constrained('contact_messages')->onDelete('cascade');
            $table->string('message_category')->default('inquiry')->after('status');
        });
    }

    public function down()
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->renameColumn('receiver_id', 'seller_id');
            $table->renameColumn('sender_id', 'buyer_id');
            $table->dropColumn(['is_read', 'read_at', 'parent_message_id', 'message_category']);
        });
    }
};