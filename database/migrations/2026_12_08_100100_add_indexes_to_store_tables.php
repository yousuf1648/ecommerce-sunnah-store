<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIndexesToStoreTables extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->index('status', 'products_status_index');
            $table->index('category_id', 'products_category_id_index');
        });
        Schema::table('product_prices', function (Blueprint $table) {
            $table->index(['product_id', 'feature'], 'product_prices_product_feature_index');
        });
        Schema::table('product_units', function (Blueprint $table) {
            $table->index('product_id', 'product_units_product_id_index');
        });
        Schema::table('order_products', function (Blueprint $table) {
            $table->index('order_code', 'order_products_order_code_index');
            $table->index('product_id', 'order_products_product_id_index');
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->index('phone', 'orders_phone_index');
            $table->index('order_status', 'orders_order_status_index');
            $table->index('transaction_id', 'orders_transaction_id_index');
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_status_index');
            $table->dropIndex('products_category_id_index');
        });
        Schema::table('product_prices', function (Blueprint $table) {
            $table->dropIndex('product_prices_product_feature_index');
        });
        Schema::table('product_units', function (Blueprint $table) {
            $table->dropIndex('product_units_product_id_index');
        });
        Schema::table('order_products', function (Blueprint $table) {
            $table->dropIndex('order_products_order_code_index');
            $table->dropIndex('order_products_product_id_index');
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_phone_index');
            $table->dropIndex('orders_order_status_index');
            $table->dropIndex('orders_transaction_id_index');
        });
    }
}
