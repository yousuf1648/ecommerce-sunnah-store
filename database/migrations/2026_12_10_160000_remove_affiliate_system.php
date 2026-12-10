<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class RemoveAffiliateSystem extends Migration
{
    /**
     * Drop everything the removed affiliate program stored.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('payments');

        if (Schema::hasColumn('orders', 'aff_discount')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('aff_discount');
            });
        }

        foreach (['user_id', 'affiliate_discount', 'aff_dis_type'] as $column) {
            if (Schema::hasColumn('coupons', $column)) {
                Schema::table('coupons', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }

        // Former affiliates become normal customers, then the role goes.
        $role = DB::table('roles')->where('slug', 'affiliate')->first();
        if ($role) {
            DB::table('users')->where('role_id', $role->id)->update(['role_id' => 2]);
            DB::table('roles')->where('id', $role->id)->delete();
        }
    }

    /**
     * Restore the columns and table (data is not restored).
     *
     * @return void
     */
    public function down()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('user_id');
            $table->float('amount', 12, 2);
            $table->string('method', 50);
            $table->string('bank_name', 100)->nullable();
            $table->string('branch', 100)->nullable();
            $table->string('account_name', 100)->nullable();
            $table->string('account_number', 100)->nullable();
            $table->string('comment', 500)->nullable();
            $table->string('status', 12)->default('Pending');
            $table->integer('employee_id')->nullable();
            $table->timestamps();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->float('aff_discount', 12, 2)->default(0);
        });

        Schema::table('coupons', function (Blueprint $table) {
            $table->integer('user_id')->nullable();
            $table->float('affiliate_discount', 12, 2)->nullable();
            $table->string('aff_dis_type', 15)->nullable();
        });

        DB::table('roles')->insert(['name' => 'Affiliate', 'slug' => 'affiliate']);
    }
}
