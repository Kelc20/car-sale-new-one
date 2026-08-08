<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('advertise_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('broker_package_id')->nullable()->constrained('broker_package_requests')->onDelete('set null');
            $table->string('company_name');
            $table->string('email');
            $table->string('phone');
            $table->string('website')->nullable();
            $table->string('ad_type'); // banner, sidebar, popup, video
            $table->integer('duration_days'); // How many days to run ad
            $table->string('budget_range'); // Selected budget range
            $table->string('target_audience')->nullable();
            $table->text('objectives');
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('payment_status', ['pending', 'paid', 'free'])->default('pending');
            $table->decimal('amount', 10, 2)->nullable(); // Amount if paid
            $table->foreignId('payment_id')->nullable()->constrained('payments');
            $table->foreignId('price_id')->nullable()->constrained('prices');
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('start_date')->nullable();
            $table->timestamp('end_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('advertise_requests');
    }
};