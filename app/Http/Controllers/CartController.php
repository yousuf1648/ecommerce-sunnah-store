<?php

namespace App\Http\Controllers;

use App\ProductPrice;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class CartController extends Controller
{
	public function cart()
	{
		// for header
        $title = 'Cart';
        return view('cart',compact('title'));
	}

    // for cart add_to_cart_with_size_color
    public function add_to_cart_with_quentity(Request $request)
    {   
        // return $request;
        $product_id = $request->pid;
        $varient_arr = $request->varient;

        $vcode = null;
        $vcode .= $product_id;
        
        if ($varient_arr) {
            $varient_str = implode("", $varient_arr);
            $vcode .= $varient_str;
        }
        
        $varient = ProductPrice::where('product_id',$product_id)->where('code',$vcode)->orderBy('id','desc')->first();
        if (!$varient) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Please select a product first.'], 422);
            }
            Toastr::error('Please select a product first.' ,'Error');
            return redirect()->back();
        }

        $vcode = $product_id.'-'.$vcode;
        $quantity = max(1, (int) $request->quantity);

        // add the item, or set its quantity if it is already in the cart
        $cart = session()->get('cart', []);
        $cart[$vcode] = [
            "quantity" => $quantity
        ];
        session()->put('cart', $cart);

        if ($request->submit == 'buy_now') {
            return redirect()->route('checkout');
        }

        $message = 'পণ্যটি কার্টে যোগ হয়েছে।';
        if ($request->ajax()) {
            return response()->json(array_merge(['success' => true, 'message' => $message], $this->cart_summary()));
        }

        Toastr::success($message, 'Cart');
        return redirect()->back();
    }

    // cart count, total and mini-cart HTML, for updating the header after an AJAX add
    private function cart_summary($with_page = false)
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $code => $details) {
            $v = variant($code);
            if ($v) {
                $total += $v->sale_price * $details['quantity'];
            }
        }

        $data = [
            'count' => count($cart),
            'total' => number_format($total),
            'subtotal' => $total,
            'mini_cart' => view('layouts.frontend.partial.cart')->render(),
        ];
        if ($with_page) {
            $data['cart_page'] = view('layouts.frontend.partial.cart_page')->render();
        }
        return $data;
    }

     // for cart add_to_cart
	public function add_to_cart($product_id,$vcode)
	{
        $varient = ProductPrice::where('product_id',$product_id)->where('code',$vcode)->orderBy('id','desc')->first();
        if (!$varient) {
            Toastr::error('Please select a product first.' ,'Error');
            return redirect()->back();
        }

        $vcode = $product_id.'-'.$vcode;

        $cart = session()->get('cart');
        
        // if cart is empty then this the first product
        if(!$cart) {
        
            $cart = [
                    $vcode => [
                        "quantity" => 1
                    ]
            ];
        
            session()->put('cart', $cart);
            
            return redirect()->back();
        }
        
        // if cart not empty then check if this product exist then increment quantity
        if(isset($cart[$vcode])) {

            $cart[$vcode]["quantity"] = $cart[$vcode]["quantity"] + 1;

            session()->put('cart', $cart);
        

            return redirect()->back();
        
        }
        
        // if item not exist in cart then add to cart with quantity = 1
        $cart[$vcode] = [
            "quantity" => 1
        ];
        
        session()->put('cart', $cart);
        
        
        return redirect()->back();
	}

	public function cart_update(Request $request)
    {
        $cart = session()->get('cart', []);
        foreach ((array) $request->code as $key => $vcode) {
            $qty = isset($request->quantity[$key]) ? (int) $request->quantity[$key] : 0;
            if ($vcode && $qty > 0 && isset($cart[$vcode])) {
                $cart[$vcode]["quantity"] = $qty;
            }
        }
        session()->put('cart', $cart);

        Toastr::success('কার্ট আপডেট হয়েছে।', 'Cart');
        return redirect()->back();
    }

    // AJAX: set one item's quantity from the cart page +/- buttons
    public function cart_qty(Request $request)
    {
        $vcode = $request->code;
        $qty = min(999, max(1, (int) $request->quantity));

        $cart = session()->get('cart', []);
        if (!$vcode || !isset($cart[$vcode])) {
            return response()->json(array_merge(['success' => false, 'message' => 'Item not found in cart.'], $this->cart_summary(true)), 404);
        }

        $cart[$vcode]["quantity"] = $qty;
        session()->put('cart', $cart);

        return response()->json(array_merge(['success' => true, 'message' => 'কার্ট আপডেট হয়েছে।'], $this->cart_summary(true)));
    }

    public function cart_remove(Request $request, $vcode)
    {
        $cart = session()->get('cart', []);
        if ($vcode && isset($cart[$vcode])) {
            unset($cart[$vcode]);
            session()->put('cart', $cart);
        }

        $message = 'পণ্যটি কার্ট থেকে সরানো হয়েছে।';
        if ($request->ajax()) {
            return response()->json(array_merge(['success' => true, 'message' => $message], $this->cart_summary(true)));
        }

        Toastr::success($message, 'Cart');
        return redirect()->back();
    }

}
