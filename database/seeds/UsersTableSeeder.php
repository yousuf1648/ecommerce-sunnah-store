<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
            'role_id' => '1',
            'name' => 'Md.Yousuf Hossain',
            'phone' => '01775004576',
            'email' => 'yousuf1648@gmail.com',
            'address' => 'Mohammadpur',
            'password' => bcrypt('123456'),
        ]);

        DB::table('users')->insert([
            'role_id' => '1',
            'name' => 'Admin',
            'phone' => '01877866175 ',
            'email' => 'admin.info@altusbd.com',
            'address' => 'Mirpur',
            'password' => bcrypt('123456'),
        ]);
    }
}
