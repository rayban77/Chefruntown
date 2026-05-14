<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDisplayNameToChefsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('chefs', function (Blueprint $table) {
            if(Schema::hasColumn('chefs', 'selfie')) {$table->rename("selfie" , "photo");}
            if(!Schema::hasColumn('chefs', 'photo')) {$table->string('photo')->nullable()->after("admin_id");}
            if(!Schema::hasColumn('chefs', 'selfie')) {$table->string('selfie')->nullable()->after("photo");}
            if(!Schema::hasColumn('chefs', 'display_name')) {$table->string('display_name')->nullable()->after("photo");}
            if(!Schema::hasColumn('chefs', 'rating_stars')) { $table->string('rating_stars')->default(0)->after("display_name");}
            if(!Schema::hasColumn('chefs', 'display_photo')) {$table->string('display_photo')->nullable()->after("display_name");}
            if(!Schema::hasColumn('chefs', 'open_status')) {$table->tinyInteger('open_status')->default(1)->after("comment");}
            if(!Schema::hasColumn('chefs', 'city_id')) {$table->string('city_id')->nullable()->after("kitchen_address");}
            if(!Schema::hasColumn('chefs', 'state_id')) {$table->bigInteger('state_id')->after("city_id");}
            if(!Schema::hasColumn('chefs', 'country_id')) {$table->bigInteger('country_id')->after("state_id");}
            if(!Schema::hasColumn('chefs', 'type')) {$table->tinyInteger('type')->default(0)->after("country_id");}
        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('chefs', function (Blueprint $table) {
            //
        });
    }
}
