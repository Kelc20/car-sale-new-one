<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveBudgetRangeFromAdvertiseRequests extends Migration
{
    public function up()
    {
        Schema::table('advertise_requests', function (Blueprint $table) {
            if (Schema::hasColumn('advertise_requests', 'budget_range')) {
                $table->dropColumn('budget_range');
            }
        });
    }

    public function down()
    {
        Schema::table('advertise_requests', function (Blueprint $table) {
            $table->string('budget_range')->nullable();
        });
    }
}