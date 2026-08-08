<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->integer('message_count')->default(0);
            $table->timestamp('last_activity_at')->nullable();
            $table->enum('conversation_status', ['active', 'warning', 'deleted'])->default('active');
        });
    }

    public function down()
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropColumn(['message_count', 'last_activity_at', 'conversation_status']);
        });
    }
};