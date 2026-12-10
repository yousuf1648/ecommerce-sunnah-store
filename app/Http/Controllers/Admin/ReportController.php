<?php

namespace App\Http\Controllers\Admin;

use App\LandingPage;
use App\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class ReportController extends Controller
{
    /** statuses that are not a sale */
    const NOT_SALE = ['Canceled', 'Refund', 'Return'];

    public function index(Request $request)
    {
        $title = 'Sales Report';

        // range: preset or custom dates (default: this month)
        $range = $request->range ?: 'this_month';
        list($from, $to) = $this->rangeDates($range, $request->from, $request->to);

        $inRange = function () use ($from, $to) {
            return Order::whereBetween('orders.created_at', [$from, $to]);
        };

        $summary = $inRange()->selectRaw("
                COUNT(*) as orders,
                COALESCE(SUM(CASE WHEN order_status NOT IN ('Canceled','Refund','Return') THEN total END),0) as sales,
                COALESCE(SUM(CASE WHEN order_status NOT IN ('Canceled','Refund','Return') THEN 1 END),0) as valid_orders,
                COALESCE(SUM(CASE WHEN order_status = 'Successed' THEN total END),0) as collected,
                COALESCE(SUM(CASE WHEN order_status = 'Successed' THEN 1 END),0) as successed,
                COALESCE(SUM(CASE WHEN order_status IN ('Canceled','Refund','Return') THEN 1 END),0) as lost,
                COALESCE(SUM(CASE WHEN order_status NOT IN ('Canceled','Refund','Return') THEN advance END),0) as advance,
                COALESCE(SUM(CASE WHEN order_status NOT IN ('Canceled','Refund','Return') THEN shipping_charge END),0) as shipping,
                COALESCE(SUM(CASE WHEN risk_score >= 50 THEN 1 END),0) as risky
            ")->first();

        $byStatus = $inRange()->selectRaw('order_status, COUNT(*) as c, COALESCE(SUM(total),0) as t')
            ->groupBy('order_status')->get()->keyBy('order_status');

        $bySource = $inRange()->selectRaw('source, COUNT(*) as c, COALESCE(SUM(total),0) as t')
            ->whereNotIn('order_status', self::NOT_SALE)->groupBy('source')->get();

        // per-day sales for the chart (max 92 days shown)
        $daily = $inRange()->whereNotIn('order_status', self::NOT_SALE)
            ->selectRaw('DATE(created_at) as d, COUNT(*) as c, COALESCE(SUM(total),0) as t')
            ->groupBy('d')->pluck('t', 'd');
        $countDaily = $inRange()->whereNotIn('order_status', self::NOT_SALE)
            ->selectRaw('DATE(created_at) as d, COUNT(*) as c')->groupBy('d')->pluck('c', 'd');
        $days = [];
        $cursor = $from->copy()->startOfDay();
        $limit = 0;
        while ($cursor <= $to && $limit++ < 92) {
            $key = $cursor->toDateString();
            $days[$key] = [
                'total' => isset($daily[$key]) ? (float) $daily[$key] : 0,
                'count' => isset($countDaily[$key]) ? (int) $countDaily[$key] : 0,
            ];
            $cursor->addDay();
        }
        $maxDay = $days ? max(array_column($days, 'total')) : 0;

        $topProducts = DB::table('order_products')
            ->join('orders', 'orders.edit_code', '=', 'order_products.edit_code')
            ->whereBetween('orders.created_at', [$from, $to])
            ->whereNotIn('orders.order_status', self::NOT_SALE)
            ->selectRaw('order_products.product_id, MAX(order_products.title) as title, SUM(order_products.quantity) as qty, SUM(order_products.sub_total) as amount')
            ->groupBy('order_products.product_id')
            ->orderByDesc('qty')->limit(10)->get();

        // landing page performance (views are all-time; orders/sales in range)
        $landingOrders = $inRange()->whereNotNull('landing_page_id')
            ->selectRaw("landing_page_id, COUNT(*) as c,
                COALESCE(SUM(CASE WHEN order_status NOT IN ('Canceled','Refund','Return') THEN total END),0) as t,
                COALESCE(SUM(CASE WHEN order_status = 'Successed' THEN 1 END),0) as s")
            ->groupBy('landing_page_id')->get()->keyBy('landing_page_id');
        $landingPages = LandingPage::with('Product')->orderByDesc('views')->get();

        return view('admin.report.index', compact(
            'title', 'range', 'from', 'to', 'summary', 'byStatus', 'bySource', 'days', 'maxDay',
            'topProducts', 'landingOrders', 'landingPages'
        ));
    }

    private function rangeDates($range, $from, $to)
    {
        $now = Carbon::now();
        switch ($range) {
            case 'today':
                return [$now->copy()->startOfDay(), $now->copy()->endOfDay()];
            case 'yesterday':
                return [$now->copy()->subDay()->startOfDay(), $now->copy()->subDay()->endOfDay()];
            case '7_days':
                return [$now->copy()->subDays(6)->startOfDay(), $now->copy()->endOfDay()];
            case '30_days':
                return [$now->copy()->subDays(29)->startOfDay(), $now->copy()->endOfDay()];
            case 'last_month':
                return [$now->copy()->subMonthNoOverflow()->startOfMonth(), $now->copy()->subMonthNoOverflow()->endOfMonth()];
            case 'custom':
                try {
                    $f = Carbon::parse($from ?: $now)->startOfDay();
                    $t = Carbon::parse($to ?: $now)->endOfDay();
                    return $f <= $t ? [$f, $t] : [$t->copy()->startOfDay(), $f->copy()->endOfDay()];
                } catch (\Exception $e) {
                    // fall through to this month
                }
            default:
                return [$now->copy()->startOfMonth(), $now->copy()->endOfDay()];
        }
    }
}
