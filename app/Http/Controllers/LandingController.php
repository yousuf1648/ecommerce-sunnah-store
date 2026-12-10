<?php

namespace App\Http\Controllers;

use App\LandingPage;
use App\Order;
use App\OrderProduct;
use App\Product;
use App\ProductPrice;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\FraudGuard;
use App\Services\Stock;

class LandingController extends Controller
{
    public function show($slug)
    {
        $page = LandingPage::where('slug', $slug)->where('status', 'Active')->firstOrFail();
        $product = Product::findOrFail($page->product_id);

        $packages = $page->packages()->with('price')->get()->filter(function ($p) {
            return $p->price;
        })->values();

        $related = collect();
        if ($page->show_related) {
            $ids = $page->relatedLinks()->pluck('product_id')->all();
            if ($ids) {
                $related = Product::whereIn('id', $ids)->where('status', 'Active')->get()->sortBy(function ($p) use ($ids) {
                    return array_search($p->id, $ids);
                })->values();
                $landingSlugs = LandingPage::whereIn('product_id', $ids)->where('status', 'Active')->pluck('slug', 'product_id');
                $related->each(function ($p) use ($landingSlugs) {
                    $p->landing_slug = isset($landingSlugs[$p->id]) ? $landingSlugs[$p->id] : null;
                });
            }
        }

        LandingPage::where('id', $page->id)->increment('views');

        return view('landing', [
            'page' => $page,
            'product' => $product,
            'packages' => $packages,
            'cities' => citys(),
            'related' => $related,
            'gallery' => $page->galleryImages()->get(),
            'reviews' => $page->reviewImages()->get(),
            'title' => $page->headline,
        ]);
    }

    // same rule as checkout: Website setting rate x ceil(qty / delivery_item_limit), unless the product is free delivery
    private function shippingFor($product, $area, $qty)
    {
        if ($product->free_delivery) {
            return 0;
        }
        $charges = delivery_charges($qty);
        return isset($charges[$area]) ? $charges[$area] : 0;
    }

    public function order(Request $request, $slug)
    {
        $page = LandingPage::where('slug', $slug)->where('status', 'Active')->firstOrFail();

        // honeypot: bots fill this, humans never see it
        if ($request->filled('website_url')) {
            return redirect()->route('landing.show', $slug);
        }

        $this->validate($request, [
            'package' => 'required|integer',
            'quantity' => 'required|integer|min:1|max:20',
            'name' => 'required|max:100',
            'phone' => ['required', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/'],
            'address' => 'required|max:500',
            'shipping' => 'required|in:inside,beside,outside',
        ], [
            'phone.regex' => 'সঠিক মোবাইল নম্বর দিন (যেমন 01XXXXXXXXX)।',
        ]);

        $package = $page->packages()->where('product_price_id', $request->package)->first();
        $price = $package ? ProductPrice::where('id', $package->product_price_id)
            ->where('product_id', $page->product_id)->first() : null;
        if (!$price) {
            Toastr::error('Please select a package.', 'Error');
            return redirect()->back()->withInput();
        }

        $qty = (int) $request->quantity;
        $unit = (int) round($price->sale_price);
        $subtotal = $unit * $qty;
        $product = Product::findOrFail($page->product_id);
        $shipping = $this->shippingFor($product, $request->shipping, $qty);
        $total = $subtotal + $shipping;
        $phone = preg_replace('/^\+?88/', '', $request->phone);

        if ($error = Stock::shortage([$price->product_id => $qty])) {
            return redirect()->back()->withInput()->withErrors(['order' => $error]);
        }

        $fraud = FraudGuard::check($request, $phone, $request->name, $request->address);
        if ($fraud['blocked']) {
            return redirect()->back()->withInput()->withErrors(['order' => $fraud['message']]);
        }

        $order = null;
        DB::transaction(function () use ($request, $page, $price, $package, $qty, $unit, $subtotal, $shipping, $total, $phone, $fraud, &$order) {
            $bCode = website()->b_code;
            $last = Order::select('id')->orderBy('id', 'desc')->lockForUpdate()->first();
            $orderCode = $bCode . sprintf('%04d', $last ? $last->id + 1 : 1);
            $editCode = uniqid();

            $op = new OrderProduct();
            $op->order_code = $orderCode;
            $op->edit_code = $editCode;
            $op->product_id = $price->product_id;
            $op->title = $price->title;
            $op->variant = $price->variant;
            $op->sell_price = $unit;
            $op->quantity = $qty;
            $op->sub_total = $subtotal;
            $op->save();

            $order = new Order();
            $order->order_code = $orderCode;
            $order->edit_code = $editCode;
            $order->subtotal = $subtotal;
            $order->shipping_charge = $shipping;
            $order->discount = 0;
            $order->total = $total;
            $order->advance = 0;
            $order->payment_method = 'Cash';
            $order->name = $request->name;
            $order->phone = $phone;
            $order->address = $request->address;
            $order->comments = 'Landing page: ' . $page->slug;
            $order->transaction_id = $bCode . uniqid();
            $order->source = 'landing';
            $order->landing_page_id = $page->id;
            FraudGuard::stamp($order, $request, $fraud);
            $order->save();

            Stock::deduct($order);
        });

        return redirect('/success?code=' . $order->transaction_id);
    }
}
