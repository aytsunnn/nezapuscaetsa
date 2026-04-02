<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pickup_points', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });

        Schema::create('statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->date('date_start');
            $table->date('date_end');
            $table->foreignId('user_id')->contrained();
            $table->foreignId('status_id')->contrained();
            $table->foreignId('pickup_point_id')->contrained();
            $table->string('code');
        });

        Schema::create('order_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->contrained();
            $table->foreignId('order_id')->contrained()->onDelete('cascade');
            $table->unsignInteger('quantity');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('statuses');
        Schema::dropIfExists('pickup_points');
        Schema::dropIfExists('order_details');
        Schema::dropIfExists('orders');
    }
};
