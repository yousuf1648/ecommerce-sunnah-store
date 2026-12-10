<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * - Payment numbers get a type (Personal / Merchant).
 * - Delivery charge moves from each product to Website settings, charged once per order.
 *   A product can still be marked free delivery.
 * The old product columns (inside, beside, outside, item_amount) are kept, unused, so the data is not lost.
 */
class MoveDeliveryChargeToSettings extends Migration
{
    public function up()
    {
        Schema::table('websites', function (Blueprint $table) {
            $table->string('bkash_type', 10)->default('Personal')->after('bkash_number');
            $table->string('nagad_type', 10)->default('Personal')->after('nagad_number');
            $table->string('rocket_type', 10)->default('Personal')->after('rocket_number');
            $table->unsignedInteger('delivery_inside')->default(0)->after('rocket_type');
            $table->unsignedInteger('delivery_beside')->default(0)->after('delivery_inside');
            $table->unsignedInteger('delivery_outside')->default(0)->after('delivery_beside');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->tinyInteger('free_delivery')->default(0)->after('item_amount');
        });

        // products that charged nothing anywhere were effectively free delivery
        DB::table('products')->where('inside', 0)->where('beside', 0)->where('outside', 0)
            ->update(['free_delivery' => 1]);

        // start the settings from the rates most products already use
        $common = DB::table('products')
            ->select('inside', 'beside', 'outside', DB::raw('count(*) as c'))
            ->where('free_delivery', 0)
            ->groupBy('inside', 'beside', 'outside')
            ->orderBy('c', 'desc')
            ->first();
        if ($common) {
            DB::table('websites')->update([
                'delivery_inside' => $common->inside,
                'delivery_beside' => $common->beside,
                'delivery_outside' => $common->outside,
            ]);
        }
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('free_delivery');
        });

        Schema::table('websites', function (Blueprint $table) {
            $table->dropColumn([
                'bkash_type', 'nagad_type', 'rocket_type',
                'delivery_inside', 'delivery_beside', 'delivery_outside',
            ]);
        });
    }
}
