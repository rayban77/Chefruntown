<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateChefsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('chefs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('admin_id')->index()->nullable();
            $table->string('photo');
            $table->string('social_no')->nullable();
            $table->string('reg_cert')->nullable();
            $table->string('id_card');
            $table->string('dob')->nullable();
            $table->string('phone');
            $table->string('phone_2')->nullable();
            $table->integer('apply_count')->default(0);
            $table->text('comment')->nullable();
            $table->tinyInteger('open_status')->default(1); // 0 for pending , 1 for open
            $table->tinyInteger('status')->default(0);
            $table->text('kitchen_address');
            $table->string('city_id')->nullable();
            $table->bigInteger('state_id');
            $table->bigInteger('country_id');
            $table->tinyInteger('type')->default(0); // 0 for chef , 1 for resturant
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('admin_id')->references('id')->on('users');
            $table->timestamps();
            $table->SoftDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('chefs');
    }
}
