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
            Toastr::error('Please select a product first.' ,'Error');
            return redirect()->back();
        }

        $vcode = $product_id.'-'.$vcode;

        // return $varient;
        if ($request->submit=='buy_now') {
            $cart = session()->get('cart');
        
            // if cart is empty then this the first product
            if(!$cart) {
            
                $cart = [
                        $vcode => [
                            "quantity" => $request->quantity
                        ]
                ];
            
                session()->put('cart', $cart);
                
                return redirect()->route('checkout');
            }
            
            // if cart not empty then check if this product exist then increment quantity
            if(isset($cart[$vcode])) {
    
                $cart[$vcode]["quantity"] = $request->quantity;
    
                session()->put('cart', $cart);
            
                return redirect()->route('checkout');
            
            }
            
            // if item not exist in cart then add to cart with quantity = 1
            $cart[$vcode] = [
                "quantity" => $request->quantity
            ];
            
            session()->put('cart', $cart);
            
            return redirect()->route('checkout');

        } else {
            $cart = session()->get('cart');
        
            // if cart is empty then this the first product
            if(!$cart) {
            
                $cart = [
                        $vcode => [
                            "quantity" => $request->quantity
                        ]
                ];
            
                session()->put('cart', $cart);
                
                $link = '<a href="'.route('cart').'" style="text-transform: uppercase;color: white;border-bottom: 2px solid white;padding-bottom: 2px;">View Cart</a>';
                $link2 = '<a href="'.route('cart').'" style="color: white;">Product has added to cart successfully.</a>';
                Toastr::success($link2,$link);
                return redirect()->back();
            }
            
            // if cart not empty then check if this product exist then increment quantity
            if(isset($cart[$vcode])) {
    
                $cart[$vcode]["quantity"] = $request->quantity;
    
                session()->put('cart', $cart);
            
                 $link = '<a href="'.route('cart').'" style="text-transform: uppercase;color: white;border-bottom: 2px solid white;padding-bottom: 2px;">View Cart</a>';
                 $link2 = '<a href="'.route('cart').'" style="color: white;">Update product has added to cart successfully.</a>';
    
                Toastr::success($link2,$link);
                return redirect()->back();
            
            }
            
            // if item not exist in cart then add to cart with quantity = 1
            $cart[$vcode] = [
                "quantity" => $request->quantity
            ];
            
            session()->put('cart', $cart);
            
            $link = '<a href="'.route('cart').'" style="text-transform: uppercase;color: white;border-bottom: 2px solid white;padding-bottom: 2px;">View Cart</a>';
            
            $link2 = '<a href="'.route('cart').'" style="color: white;">Product added to cart successfully.</a>';
            Toastr::success($link2,$link);
            return redirect()->back();
        }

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
            
            $link = '<a href="'.route('cart').'" style="text-transform: uppercase;color: white;border-bottom: 2px solid white;padding-bottom: 2px;">View Cart</a>';
            $link2 = '<a href="'.route('cart').'" style="color: white;">Product has added to cart successfully.</a>';
            Toastr::success($link2,$link);
            return redirect()->back();
        }
        
        // if cart not empty then check if this product exist then increment quantity
        if(isset($cart[$vcode])) {

            $cart[$vcode]["quantity"] = $cart[$vcode]["quantity"] + 1;

            session()->put('cart', $cart);
        
             $link = '<a href="'.route('cart').'" style="text-transform: uppercase;color: white;border-bottom: 2px solid white;padding-bottom: 2px;">View Cart</a>';
             $link2 = '<a href="'.route('cart').'" style="color: white;">Update product has added to cart successfully.</a>';

            Toastr::success($link2,$link);
            return redirect()->back();
        
        }
        
        // if item not exist in cart then add to cart with quantity = 1
        $cart[$vcode] = [
            "quantity" => 1
        ];
        
        session()->put('cart', $cart);
        
        $link = '<a href="'.route('cart').'" style="text-transform: uppercase;color: white;border-bottom: 2px solid white;padding-bottom: 2px;">View Cart</a>';
        
        $link2 = '<a href="'.route('cart').'" style="color: white;">Product added to cart successfully.</a>';
        Toastr::success($link2,$link);
        return redirect()->back();
	}

	public function cart_update(Request $request)
    {
        // return $request;
        foreach ($request->code as $key => $vcode) {
            if($vcode and $request->quantity[$key]){
                $cart = session()->get('cart');
            
                $cart[$vcode]["quantity"] = $request->quantity[$key];
            
                session()->put('cart', $cart);
            
            }
        }

        Toastr::success('Cart updated successfully.','Success');
        return redirect()->back();
    }
	 
    public function cart_remove($vcode)
    {
        if($vcode) {
 
            $cart = session()->get('cart');
 
            if(isset($cart[$vcode])) {
 
                unset($cart[$vcode]);
 
                session()->put('cart', $cart);
            }
 
            Toastr::success('Item has removed from cart successfully.','Success');
            return redirect()->back();
        }
    }


}
