<?php

use App\Models\OrderItem;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUserIdToOrderItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_items', function (Blueprint $table) {
            if (!Schema::hasColumn('order_items', 'admin_id')) {
                $table->unsignedBigInteger('admin_id')->after("id")->nullable();
                $table->foreign('admin_id')->references('id')->on('users')->onDelete('null');
            }
            if (!Schema::hasColumn('order_items', 'user_id')) {
                $table->unsignedBigInteger('user_id')->after("id");
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            }
            if (!Schema::hasColumn('order_items', 'delivery_agent_id')) {
                $table->unsignedBigInteger('delivery_agent_id')->after("user_id")->nullable();
                $table->foreign('delivery_agent_id')->references('id')->on('delivery_agents')->onDelete("null");
            }
            if (!Schema::hasColumn('order_items', 'reference_no')) $table->string("reference_no" , 50)->unique();
            if (!Schema::hasColumn('order_items', 'pickup_date')) $table->string("pickup_date")->nullable();
            if (!Schema::hasColumn('order_items', 'pickup_metadata')) $table->string("pickup_metadata")->nullable();
            if (!Schema::hasColumn('order_items', 'delivery_date')) $table->string("delivery_date")->nullable();
            if (!Schema::hasColumn('order_items', 'delivery_metadata')) $table->string("delivery_metadata")->nullable();
            if (!Schema::hasColumn('order_items', 'turn_around_time')) $table->string("turn_around_time")->nullable();
            if (!Schema::hasColumn('order_items', 'late_delivery')) $table->tinyInteger("late_delivery")->nullable();
            if (!Schema::hasColumn('order_items', 'delivery_confirm_date')) $table->string("delivery_confirm_date")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_items', function (Blueprint $table) {
            //
        });
    }
}
