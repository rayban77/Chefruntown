<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToFoodImagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('food_images', function (Blueprint $table) {
           if(!Schema::hasColumn('food_images', 'food_image_gallery_id')) {
               $table->unsignedBigInteger('food_image_gallery_id')->index()->after('food_id');
               $table->foreign('food_image_gallery_id')->references('id')->on('food_image_galleries')->onDelete('cascade');
            }
            if(Schema::hasColumn('food_images', 'image')) {
                $table->dropColumn('image');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('food_images', function (Blueprint $table) {
            //
        });
    }
}
