<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->increments('id');
            $table->string('category_id',5);
            $table->string('brand_id',5)->nullable();
            $table->string('title',150);
            $table->string('eng',200)->nullable();
            $table->string('slug',150)->unique();
            $table->string('product_code',12);
            
            $table->integer('inside')->default(0);
            $table->integer('beside')->default(0);
            $table->integer('outside')->default(0);
            $table->integer('item_amount')->default(1);
            $table->integer('advance')->default(0);

            $table->text('short_description')->nullable();
            $table->text('long_description')->nullable();
            $table->string('availability',13);
            $table->string('condition',5)->default('new');
            $table->tinyInteger('featured')->default(0);
            $table->tinyInteger('new')->default(0);
            $table->tinyInteger('trending')->default(0);
            $table->tinyInteger('best_seller')->default(0);
            $table->tinyInteger('offer')->default(0);
            $table->text('meta_description')->nullable();
            $table->text('meta_keyword')->nullable();
            $table->string('status',8)->default('Inactive');
            $table->string('cover_photo',150)->nullable();
            $table->text('others_photo')->nullable();
            $table->string('user_id',5);
            $table->tinyInteger('star')->default(0);

            $table->string('sku',100)->nullable();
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
        Schema::dropIfExists('products');
    }
}
