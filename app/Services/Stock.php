<?php

namespace App\Services;

use App\Order;
use App\OrderProduct;
use App\Product;
use Illuminate\Support\Facades\DB;

/**
 * Product stock quantity. A product with stock = null is not tracked.
 * Each order takes its quantities out once (orders.stock_deducted) and
 * puts them back when it is canceled / returned / refunded / deleted.
 */
class Stock
{
    /**
     * Products that do not have enough stock for the wanted quantities.
     * @param array $wanted product_id => quantity
     * @return string|null error message, or null when everything is available
     */
    public static function shortage(array $wanted)
    {
        if (!$wanted) {
            return null;
        }
        $products = Product::whereIn('id', array_keys($wanted))->whereNotNull('stock')->get(['id', 'title', 'stock']);
        foreach ($products as $p) {
            if ($wanted[$p->id] > $p->stock) {
                return $p->stock > 0
                    ? '"' . $p->title . '" স্টকে আছে মাত্র ' . $p->stock . ' পিস।'
                    : '"' . $p->title . '" এখন স্টকে নেই।';
            }
        }
        return null;
    }

    public static function deduct(Order $order)
    {
        if ($order->stock_deducted) {
            return;
        }
        self::move($order, -1);
        $order->stock_deducted = 1;
        $order->save();
    }

    public static function restore(Order $order)
    {
        if (!$order->stock_deducted) {
            return;
        }
        self::move($order, 1);
        $order->stock_deducted = 0;
        $order->save();
    }

    /** Keep stock in step with a status change. */
    public static function syncWithStatus(Order $order)
    {
        if (in_array($order->order_status, Order::STOCK_RETURN_STATUSES)) {
            self::restore($order);
        } else {
            self::deduct($order);
        }
    }

    private static function move(Order $order, $sign)
    {
        $qty = OrderProduct::where('edit_code', $order->edit_code)
            ->selectRaw('product_id, SUM(quantity) as q')->groupBy('product_id')->pluck('q', 'product_id');

        foreach ($qty as $productId => $q) {
            DB::table('products')->where('id', $productId)->whereNotNull('stock')
                ->update(['stock' => DB::raw('stock + ' . ((int) $q * $sign))]);
            self::refreshAvailability($productId);
        }
    }

    /** Tracked products show "Out of stock" at 0 and "In stock" again when refilled. */
    public static function refreshAvailability($productId)
    {
        $p = Product::find($productId);
        if (!$p || $p->stock === null) {
            return;
        }
        $availability = $p->stock > 0 ? 'In stock' : 'Out of stock';
        if ($p->availability !== $availability) {
            $p->availability = $availability;
            $p->save();
        }
    }
}
