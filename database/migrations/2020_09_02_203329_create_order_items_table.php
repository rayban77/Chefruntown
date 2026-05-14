<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('order_id')->index();
            $table->unsignedBigInteger('dish_id')->index();
            $table->decimal('price')->default(0);
            $table->decimal('discount')->default(0);
            $table->integer('quantity')->default(1);
            $table->text('extra')->nullable();
            $table->text('user_comment')->nullable();
            $table->text('chef_comment')->nullable();
            $table->string('start_time')->nullable();
            $table->string('delivery_time')->nullable();
            $table->tinyInteger('status')->default(0);
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->foreign('dish_id')->references('id')->on('foods')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('order_items');
    }
}
