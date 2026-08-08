<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable()->after('conversation_status');
            $table->timestamp('read_access_until')->nullable()->after('deleted_at');
        });
    }

    public function down()
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropColumn(['deleted_at', 'read_access_until']);
        });
    }
};