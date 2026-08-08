<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('other_sub_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('other_category_id');
            $table->string('name');
            $table->timestamps();

            // Foreign Key
            $table->foreign('other_category_id')
                  ->references('id')->on('other_categories')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('other_sub_categories');
    }
};
