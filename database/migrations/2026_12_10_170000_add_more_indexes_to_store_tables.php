<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Indexes for the columns the app filters/sorts on that the earlier
 * 2026_12_08_100100_add_indexes_to_store_tables migration did not cover.
 */
class AddMoreIndexesToStoreTables extends Migration
{
    /**
     * table => [index name => columns]
     */
    private $indexes = [
        // helpers.php + admin all_order view look up items per order by edit_code
        'order_products' => [
            'order_products_edit_code_index' => ['edit_code'],
        ],
        // user dashboard: my orders
        'orders' => [
            'orders_user_id_index' => ['user_id'],
        ],
        // product page: reviews + star counts per product
        'reviews' => [
            'reviews_product_rating_index' => ['product_id', 'rating'],
        ],
        // wishlist list + "already in wishlist" check
        'wishlists' => [
            'wishlists_user_product_index' => ['user_id', 'product_id'],
        ],
        // purchase report lookup
        'totalsales' => [
            'totalsales_product_id_index' => ['product_id'],
        ],
        // admin customer list / dashboard counts, registration email check
        'users' => [
            'users_role_id_index' => ['role_id'],
            'users_email_index' => ['email'],
        ],
        // brand pages, product code lookup, homepage sections
        'products' => [
            'products_brand_id_index' => ['brand_id'],
            'products_product_code_index' => ['product_code'],
            'products_status_featured_index' => ['status', 'featured'],
            'products_status_best_seller_index' => ['status', 'best_seller'],
            'products_status_offer_index' => ['status', 'offer'],
        ],
        // variant price lookup by product + variant code
        'product_prices' => [
            'product_prices_product_code_index' => ['product_id', 'code'],
        ],
        // category tree (sub-categories) and menu ordering
        'categories' => [
            'categories_parent_id_index' => ['parent_id'],
            'categories_serial_index' => ['serial'],
        ],
        'unit_values' => [
            'unit_values_unit_id_index' => ['unit_id'],
        ],
        'product_units' => [
            'product_units_unit_id_index' => ['unit_id'],
        ],
    ];

    public function up()
    {
        foreach ($this->indexes as $tableName => $indexes) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }
            foreach ($indexes as $name => $columns) {
                if ($this->indexExists($tableName, $name)) {
                    continue;
                }
                Schema::table($tableName, function (Blueprint $table) use ($name, $columns) {
                    $table->index($columns, $name);
                });
            }
        }
    }

    public function down()
    {
        foreach ($this->indexes as $tableName => $indexes) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }
            foreach ($indexes as $name => $columns) {
                if (!$this->indexExists($tableName, $name)) {
                    continue;
                }
                Schema::table($tableName, function (Blueprint $table) use ($name) {
                    $table->dropIndex($name);
                });
            }
        }
    }

    private function indexExists($table, $name)
    {
        $rows = DB::select(
            'SELECT 1 FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ? LIMIT 1',
            [DB::getTablePrefix() . $table, $name]
        );
        return count($rows) > 0;
    }
}
