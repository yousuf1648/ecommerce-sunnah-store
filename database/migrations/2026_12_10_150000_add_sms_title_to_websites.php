<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSmsTitleToWebsites extends Migration
{
    public function up()
    {
        Schema::table('websites', function (Blueprint $table) {
            // shop name shown inside customer SMS (e.g. "Altusbd.com")
            $table->string('sms_title', 100)->nullable()->after('sms_sender_id');
        });
    }

    public function down()
    {
        Schema::table('websites', function (Blueprint $table) {
            $table->dropColumn('sms_title');
        });
    }
}
