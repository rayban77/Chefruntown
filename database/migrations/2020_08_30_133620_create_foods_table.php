<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFoodsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('foods')) {
            Schema::create('foods', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('name');
                $table->unsignedBigInteger('chef_id')->index();
                $table->unsignedBigInteger('food_cat_id')->index();
                $table->unsignedBigInteger('region_id')->index();
                $table->string('delivery_time');
                $table->double('price');
                $table->text('comment')->nullable();
                $table->tinyInteger('status')->default(0);
                $table->text('description');
                $table->foreign('chef_id')->references('id')->on('chefs')->onDelete('cascade');
                $table->foreign('food_cat_id')->references('id')->on('food_categories')->onDelete('cascade');
                $table->foreign('region_id')->references('id')->on('regions')->onDelete('cascade');
                $table->timestamps();
                $table->SoftDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('foods');
    }
}
