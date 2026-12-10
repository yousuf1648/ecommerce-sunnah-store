<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateContactPaymentSmsFieldsOnWebsites extends Migration
{
    public function up()
    {
        Schema::table('websites', function (Blueprint $table) {
            $table->string('whatsapp', 30)->nullable()->after('phone');
            $table->string('facebook', 255)->nullable()->after('whatsapp');
            $table->string('bkash_number', 30)->nullable()->after('facebook');
            $table->string('nagad_number', 30)->nullable()->after('bkash_number');
            $table->string('rocket_number', 30)->nullable()->after('nagad_number');
            $table->string('sms_api_key', 191)->nullable()->after('rocket_number');
            $table->string('sms_sender_id', 50)->nullable()->after('sms_api_key');
        });

        // keep the footer Facebook link: it used the first value of the old `link` column
        foreach (DB::table('websites')->get() as $row) {
            $first = trim(explode('|', (string) $row->link)[0]);
            if (preg_match('#^https?://#i', $first)) {
                DB::table('websites')->where('id', $row->id)->update(['facebook' => $first]);
            }
        }

        Schema::table('websites', function (Blueprint $table) {
            $table->dropColumn(['icon', 'link']);
        });
    }

    public function down()
    {
        Schema::table('websites', function (Blueprint $table) {
            $table->text('icon')->nullable();
            $table->text('link')->nullable();
        });

        foreach (DB::table('websites')->get() as $row) {
            DB::table('websites')->where('id', $row->id)->update(['link' => $row->facebook]);
        }

        Schema::table('websites', function (Blueprint $table) {
            $table->dropColumn([
                'whatsapp', 'facebook', 'bkash_number', 'nagad_number',
                'rocket_number', 'sms_api_key', 'sms_sender_id',
            ]);
        });
    }
}
