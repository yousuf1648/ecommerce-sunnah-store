<?php

namespace App\Http\Controllers\Admin;

use App\Order;
use App\Totalsale;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PurchaseController extends Controller
{
    public function purchase()
    {
    	// delete old data
    	Totalsale::truncate();

    	$from = null;
    	$to = null;

    	$title = 'Total product need to purchase';
    	$orders = Order::where('order_status','Confirmed')->select('edit_code')->get();

    	foreach ($orders as $key => $order) {
			foreach (order_products($order->edit_code) as $key => $orderp) {
				$available = Totalsale::where('product_id',$orderp->product_id)->where('variant',$orderp->title)->first();

				if (isset($available)) {
					$available->quantity = $available->quantity + $orderp->quantity;
					$available->save();
				} else {
					$totalsale = new Totalsale();
					$totalsale->product_id = $orderp->product_id;
					$totalsale->variant = $orderp->title;
					$totalsale->quantity = $orderp->quantity;
					$totalsale->save();
				}
			}    		
    	}

    	$reports = Totalsale::orderBy('quantity','desc')->orderBy('product_id','asc')->get();

    	return view('admin.order.purchase',compact('from','to','reports','title'));
    }

    public function purchase_search(Request $request)
    {
    	// delete old data
    	Totalsale::truncate();

    	$from = $request->from;
    	$to = $request->to;

    	$query = Order::query();
        $query = $query->where('order_status','Confirmed');
    	if ($from && $to) {
    	    $query = $query->whereBetween('created_at',[$from,$to]);
    	}
    	
    	$query = $query->select('edit_code')->get();
    	$orders = $query;


    	foreach ($orders as $key => $order) {
    		foreach (order_products($order->edit_code) as $key => $orderp) {
				$available = Totalsale::where('product_id',$orderp->product_id)->where('variant',$orderp->title)->first();

				if (isset($available)) {
					$available->quantity = $available->quantity + $orderp->quantity;
					$available->save();
				} else {
					$totalsale = new Totalsale();
					$totalsale->product_id = $orderp->product_id;
					$totalsale->variant = $orderp->title;
					$totalsale->quantity = $orderp->quantity;
					$totalsale->save();
				}
			}   
    		
    	}

    	$reports = Totalsale::orderBy('quantity','desc')->orderBy('product_id','asc')->get();
    	$title = 'Total product need to purchase';
    	return view('admin.order.purchase',compact('from','to','reports','title'));
    }
}
