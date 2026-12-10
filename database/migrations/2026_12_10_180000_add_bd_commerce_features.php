<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Courier (Steadfast), fake-order protection, stock quantity,
 * landing-page order tracking and staff permissions.
 */
class AddBdCommerceFeatures extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            // where the order came from
            $table->string('source', 20)->default('website')->after('comments');
            $table->unsignedInteger('landing_page_id')->nullable()->after('source');
            // fake-order signals
            $table->string('ip', 45)->nullable()->after('landing_page_id');
            $table->string('user_agent', 255)->nullable()->after('ip');
            $table->unsignedSmallInteger('risk_score')->default(0)->after('user_agent');
            $table->text('risk_flags')->nullable()->after('risk_score');
            // stock bookkeeping: 1 while this order's quantities are taken out of stock
            $table->boolean('stock_deducted')->default(0)->after('risk_flags');
            // courier
            $table->string('courier', 30)->nullable()->after('stock_deducted');
            $table->string('consignment_id', 50)->nullable()->after('courier');
            $table->string('tracking_code', 50)->nullable()->after('consignment_id');
            $table->string('courier_status', 50)->nullable()->after('tracking_code');
            $table->timestamp('courier_sent_at')->nullable()->after('courier_status');

            $table->index('landing_page_id', 'orders_landing_page_id_index');
            $table->index('ip', 'orders_ip_index');
            $table->index('created_at', 'orders_created_at_index');
            $table->index('consignment_id', 'orders_consignment_id_index');
        });

        Schema::table('products', function (Blueprint $table) {
            // null = stock not tracked (old behaviour: only In stock / Out of stock)
            $table->integer('stock')->nullable()->after('availability');
        });

        Schema::table('websites', function (Blueprint $table) {
            $table->string('steadfast_api_key', 191)->nullable();
            $table->string('steadfast_secret_key', 191)->nullable();
            // max orders one phone number may place in 24 hours (0 = no limit)
            $table->unsignedSmallInteger('fraud_phone_limit')->default(3);
        });

        Schema::table('users', function (Blueprint $table) {
            // staff (role 3) permission keys, JSON array
            $table->text('permissions')->nullable();
        });

        Schema::create('blocked_numbers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('phone', 20)->nullable()->index();
            $table->string('ip', 45)->nullable()->index();
            $table->string('reason', 255)->nullable();
            $table->unsignedInteger('blocked_by')->nullable();
            $table->timestamps();
        });

        // earlier landing-page orders only noted the slug in comments
        $pages = DB::table('landing_pages')->pluck('id', 'slug');
        foreach ($pages as $slug => $id) {
            DB::table('orders')->where('comments', 'Landing page: ' . $slug)
                ->update(['source' => 'landing', 'landing_page_id' => $id]);
        }

        // goods of orders already shipped left the shelf before stock was tracked
        DB::table('orders')->whereIn('order_status', ['Delivered', 'Successed'])->update(['stock_deducted' => 1]);

        // the old editor role becomes the staff role
        DB::table('roles')->where('id', 3)->update(['name' => 'Staff']);
    }

    public function down()
    {
        Schema::dropIfExists('blocked_numbers');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('permissions');
        });

        Schema::table('websites', function (Blueprint $table) {
            $table->dropColumn(['steadfast_api_key', 'steadfast_secret_key', 'fraud_phone_limit']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('stock');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_landing_page_id_index');
            $table->dropIndex('orders_ip_index');
            $table->dropIndex('orders_created_at_index');
            $table->dropIndex('orders_consignment_id_index');
            $table->dropColumn([
                'source', 'landing_page_id', 'ip', 'user_agent', 'risk_score', 'risk_flags',
                'stock_deducted', 'courier', 'consignment_id', 'tracking_code', 'courier_status', 'courier_sent_at',
            ]);
        });

        DB::table('roles')->where('id', 3)->update(['name' => 'Editor']);
    }
}
