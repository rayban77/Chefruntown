<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFoodImageGalleriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('food_image_galleries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('admin_id')->index();
            $table->unsignedBigInteger('food_image_category_id')->index();
            $table->string('image');
            $table->string('source');
            $table->tinyInteger('status')->default(0);
            $table->timestamps();
            $table->foreign('food_image_category_id')->references('id')->on('food_image_categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('food_image_galleries');
    }
}
