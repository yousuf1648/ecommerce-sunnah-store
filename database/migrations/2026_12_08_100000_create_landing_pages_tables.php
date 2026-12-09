<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLandingPagesTables extends Migration
{
    public function up()
    {
        Schema::create('landing_pages', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('product_id')->unique();
            $table->string('slug', 150)->unique();
            $table->string('banner_text', 255)->nullable();
            $table->string('headline', 255);
            $table->string('subheadline', 500)->nullable();
            $table->string('hero_image', 150)->nullable();
            $table->string('video_url', 500)->nullable();
            $table->string('video_id', 32)->nullable();
            $table->text('description')->nullable();
            $table->text('features')->nullable();      // one point per line
            $table->text('benefits')->nullable();      // one point per line
            $table->string('phone', 30)->nullable();
            $table->string('button_text', 100)->default('অর্ডার করতে চাই');
            $table->string('shipping_note', 255)->nullable();
            $table->tinyInteger('show_related')->default(1);
            $table->string('status', 8)->default('Active');
            $table->integer('views')->default(0);
            $table->timestamps();

            $table->index('status');
        });

        Schema::create('landing_page_images', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('landing_page_id');
            $table->string('type', 10); // gallery | review
            $table->string('path', 150);
            $table->integer('serial')->default(0);
            $table->timestamps();

            $table->index(['landing_page_id', 'type']);
        });

        Schema::create('landing_page_packages', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('landing_page_id');
            $table->unsignedBigInteger('product_price_id');
            $table->string('label', 150)->nullable();
            $table->string('badge', 60)->nullable();
            $table->integer('serial')->default(0);
            $table->timestamps();

            $table->unique(['landing_page_id', 'product_price_id'], 'lp_pkg_unique');
            $table->index('product_price_id');
        });

        Schema::create('landing_page_related', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('landing_page_id');
            $table->integer('product_id');
            $table->integer('serial')->default(0);

            $table->unique(['landing_page_id', 'product_id'], 'lp_rel_unique');
            $table->index('product_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('landing_page_related');
        Schema::dropIfExists('landing_page_packages');
        Schema::dropIfExists('landing_page_images');
        Schema::dropIfExists('landing_pages');
    }
}
