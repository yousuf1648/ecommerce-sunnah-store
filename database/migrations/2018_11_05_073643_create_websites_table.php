<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateWebsitesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('websites', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('meta_keyword')->nullable();
            $table->text('meta_tag')->nullable();
            $table->string('b_code')->nullable();
            $table->string('email')->nullable();
            $table->text('address');
            $table->string('phone');
            $table->string('favicon')->nullable();
            $table->string('logo')->nullable();
            $table->string('buy_now',100)->nullable();
            $table->string('popup_image',100)->nullable();
            $table->string('popup_mobile',100)->nullable();
            $table->string('popup_link',150)->nullable();
            $table->tinyInteger('popup_switch')->default(0);
            $table->text('twitter_api')->nullable();
            $table->text('google_map')->nullable();
            $table->text('header_extra_code')->nullable();
            $table->text('body_extra_code')->nullable();
            $table->text('icon')->nullable();
            $table->text('link')->nullable();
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
        Schema::dropIfExists('websites');
    }
}
