<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Migrations\Migration;

/**
 * products, categories and brands were still MyISAM. MyISAM has no
 * transactions, so stock updates inside an order transaction fail on
 * MySQL servers with GTID consistency on, and a crash can corrupt them.
 */
class ConvertMyisamTablesToInnodb extends Migration
{
    private $tables = ['products', 'categories', 'brands'];

    public function up()
    {
        foreach ($this->tables as $table) {
            $row = DB::selectOne('SELECT ENGINE AS e FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?', [DB::getTablePrefix() . $table]);
            if ($row && strtoupper($row->e) !== 'INNODB') {
                DB::statement('ALTER TABLE `' . DB::getTablePrefix() . $table . '` ENGINE=InnoDB');
            }
        }
    }

    public function down()
    {
        // keep InnoDB: going back to MyISAM would bring the problem back
    }
}
