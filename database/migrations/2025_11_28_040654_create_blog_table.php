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
        Schema::create('blog', function (Blueprint $table) {
            $table->id();

            $table->string('title');                 // blogTitle
            $table->string('category');              // blogCategory
            $table->string('subcategory');           // blogSubcategory
            $table->text('excerpt');                 // blogExcerpt
            $table->longText('content');             // blogContent
            $table->string('tags')->nullable();      // blogTags
            $table->enum('status', ['draft','published','scheduled']); // blogStatus
            $table->date('publish_date')->nullable(); // publishDate

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog');
    }
};
