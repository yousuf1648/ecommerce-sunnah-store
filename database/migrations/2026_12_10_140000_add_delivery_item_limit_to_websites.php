<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddDeliveryItemLimitToWebsites extends Migration
{
    public function up()
    {
        Schema::table('websites', function (Blueprint $table) {
            // one delivery charge covers up to this many items; 0 = one charge for the whole order
            $table->unsignedInteger('delivery_item_limit')->default(2)->after('delivery_outside');
        });
    }

    public function down()
    {
        Schema::table('websites', function (Blueprint $table) {
            $table->dropColumn('delivery_item_limit');
        });
    }
}
