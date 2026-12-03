<?php

namespace App\Http\Controllers\Api;

use App\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ApiController extends Controller
{
    public function software_sale_confirm(Request $request)
    {
    	$request->validate([
            'order_code' => 'required',
        ]);

    	$order_code = $request->order_code;
    	$order = Order::where('order_code',$order_code)->first();
    	$order->software_sale = 'Sale in software';
    	$order->save();

        return [
            "status" => 1,
            "data" => $order
        ];
    }
}
