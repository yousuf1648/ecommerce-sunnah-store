<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->increments('id');
            $table->string('order_code',20)->unique();
            $table->string('edit_code',150)->unique();

            $table->float('subtotal',12,2);
            $table->string('shipping_charge',5);
            $table->string('coupon',50)->nullable();
            $table->float('discount',12,2)->default(0);
            $table->float('total',12,2);
            $table->float('aff_discount',12,2)->default(0);

            $table->string('payment_method',100);
            $table->string('transaction_id')->nullable();
            $table->string('status',22)->default('Pending');
            $table->string('order_status',22)->default('Pending');
            $table->float('advance',12,2)->nullable();
            $table->string('advance_method',100)->nullable();
            $table->string('ac_no',100)->nullable();
            $table->string('adv_trans_id',100)->nullable();
            $table->string('paymentID',200)->nullable();

            $table->string('name',100);
            $table->string('phone',100);
            $table->string('address',2000);
            $table->string('comments',2000)->nullable();
            $table->integer('user_id')->nullable();
            
            $table->string('software_sale',50)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
