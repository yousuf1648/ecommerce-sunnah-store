<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddMoreSocialLinksToWebsites extends Migration
{
    public function up()
    {
        Schema::table('websites', function (Blueprint $table) {
            $table->string('youtube', 255)->nullable()->after('facebook');
            $table->string('twitter', 255)->nullable()->after('youtube'); // X
            $table->string('instagram', 255)->nullable()->after('twitter');
            $table->string('tiktok', 255)->nullable()->after('instagram');
        });
    }

    public function down()
    {
        Schema::table('websites', function (Blueprint $table) {
            $table->dropColumn(['youtube', 'twitter', 'instagram', 'tiktok']);
        });
    }
}
