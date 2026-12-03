<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('user_id');
            $table->float('amount',12,2);
            $table->string('method',50);
            $table->string('bank_name',100)->nullable();
            $table->string('branch',100)->nullable();
            $table->string('account_name',100)->nullable();
            $table->string('account_number',100)->nullable();
            $table->string('comment',500)->nullable();
            $table->string('status',12)->default('Pending');
            $table->integer('employee_id')->nullable();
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
        Schema::dropIfExists('payments');
    }
}
