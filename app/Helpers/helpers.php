<?php
use App\Unit;
use App\Website;
use App\UnitValue;
use App\ProductUnit;
use App\ProductPrice;
use App\Category;
use App\Product;
use App\Besidecity;
use App\OrderProduct;
use App\Order;
use App\Coupon;
use App\Policy;
use App\Payment;
use Carbon\Carbon;

function sms_send($number,$message)
{
	$url = "http://139.99.39.237/api/smsapi";
	$api_key = "2dmEVzi2dU62GauZdQ3nts";
	$senderid = "88096176142156";
	$number = $number;
	$message = $message;
	
	$data = [
	    "api_key" => $api_key,
	    "senderid" => $senderid,
	    "number" => $number,
	    "message" => $message
	];
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	$response = curl_exec($ch);
	curl_close($ch);
}

function format_ev($date)
{
	return Carbon::parse($date);
}

function units()
{
	return $units = Unit::where('status','Active')->get();
}

function unit_values($id)
{
	return $values = UnitValue::where('unit_id',$id)->get();
}

function pu_val($id)
{
	return UnitValue::find($id);
}

function product_unit($pid)
{
	return ProductUnit::where('product_id',$pid)->orderBy('id','asc')->get();
}

function product_unit_arr($pid,$uid)
{
	$punit = ProductUnit::where('product_id',$pid)->where('unit_id',$uid)->orderBy('id','asc')->first();
	$unit_arr = null;
	if ($punit) {
		$unit_arr = explode(",",$punit->value);
	}
	return $unit_arr;
}

function price($pid)
{
	$sale_price = null;
	$old_price = null;
	$discount = 0;
	$default = null;
	$code = null;

	$price = ProductPrice::where('product_id',$pid)->where('feature',1)->orderBy('id','asc')->first();
	if (!$price) {
		$price = ProductPrice::where('product_id',$pid)->orderBy('id','asc')->first();
	}

	if ($price) {
		$code = $price->code;
		$sale_price = $price->sale_price;
		if ($price->old_price) {
			$old_price = $price->old_price;

			$diff = $old_price - $sale_price;
			$discount = ($diff/$old_price)*100;
		}

		$default = explode(",",$price->variant_code);
		
	}
	return [$sale_price,$old_price,$discount,$default,$code];
}

function website()
{
	return Website::first();
}

function category_tproducts($catid)
{
	$cat_ary=array();

	$cat_ary[]=$catid;
	// lavel-1
	$getcategorys=Category::where('parent_id',$catid)->select('id')->get();
	if ($getcategorys->count()>0) {
		foreach ($getcategorys as $i => $totalcat) {
			$cat_ary[]=$totalcat->id;
			// level-2
			$s_categorys=Category::where('parent_id',$totalcat->id)->select('id')->get();
			if ($s_categorys->count()>0) {
				foreach ($s_categorys as $j => $totalcat) {
					$cat_ary[]=$totalcat->id;
				}
			}
		}
	}

	$all_category = $cat_ary;

	$tprodcut = Product::whereIn('category_id', $all_category)->where('status','Active')->count();
	return $tprodcut;
}

function category_tproducts_get($catid)
{
	$cat_ary=array();

	$cat_ary[]=$catid;
	// lavel-1
	$getcategorys=Category::where('parent_id',$catid)->select('id')->get();
	if ($getcategorys->count()>0) {
		foreach ($getcategorys as $i => $totalcat) {
			$cat_ary[]=$totalcat->id;
			// level-2
			$s_categorys=Category::where('parent_id',$totalcat->id)->select('id')->get();
			if ($s_categorys->count()>0) {
				foreach ($s_categorys as $j => $totalcat) {
					$cat_ary[]=$totalcat->id;
				}
			}
		}
	}

	$all_category = $cat_ary;

	return Product::whereIn('category_id', $all_category)->where('status','Active')->orderBy('id','desc')->limit(10)->get();
}

function main_category()
{
	return Category::where('parent_id',null)->where('menu',1)->orderBy('serial','asc')->select('id','name','slug')->get();
}

function sub_category($cat_id)
{
	return Category::where('parent_id',$cat_id)->where('menu',1)->orderBy('serial','asc')->select('id','name','slug')->get();

}

function filter_unit_val($all_product_id,$unit_id)
{
	$units = ProductUnit::whereIn('product_id',$all_product_id)->where('unit_id',$unit_id)->get();

	$data = array();
	foreach ($units as $key => $unval) {
		$a2 = explode(',',$unval->value);
		$data = array_merge($data,$a2);
	}
	$result= array_unique($data);
	asort($result);

	$valus = UnitValue::whereIn('id',$result)->get();
	return $valus;

}

function variant($vcode)
{
	$code_ex = explode("-",$vcode);
	$product_id = $code_ex[0];
	$code = $code_ex[1];
	return ProductPrice::where('product_id',$product_id)->where('code',$code)->orderBy('id','desc')->first();

}

function citys()
{
	return Besidecity::orderBy('name','asc')->get();

}

function coupon_discount($coupon_code)
{
	$discount = 0;
	$aff_discount = 0;
	$coupon = Coupon::where('coupon_code',$coupon_code)->where('status','Active')->first();
	if (isset($coupon)) {
		foreach (session('cart') as $code => $value) {
			if ($coupon->product_id == "all") {
				$t_discount = variant($code)->sale_price * $value['quantity'];
				if ($coupon->type == "percent") {
					$discount += $t_discount*($coupon->discount/100);

					if ($coupon->user_id && $coupon->affiliate_discount && $coupon->aff_dis_type == "percent") {
						$aff_discount += $t_discount*($coupon->affiliate_discount/100);
					}
					if ($coupon->user_id && $coupon->affiliate_discount && $coupon->aff_dis_type == "tk") {
						$aff_discount += $coupon->affiliate_discount*$value['quantity'];
					}

				} else {
					$discount += $coupon->discount*$value['quantity'];

					if ($coupon->user_id && $coupon->affiliate_discount && $coupon->aff_dis_type == "percent") {
						$aff_discount += $t_discount*($coupon->affiliate_discount/100);
					}
					if ($coupon->user_id && $coupon->affiliate_discount && $coupon->aff_dis_type == "tk") {
						$aff_discount += $coupon->affiliate_discount*$value['quantity'];
					}
				}               
			} else {
				if ($coupon->product_id == variant($code)->product_id) {
					$t_discount = variant($code)->sale_price * $value['quantity'];
					if ($coupon->type == "percent") {
						$discount += $t_discount*($coupon->discount/100);

						if ($coupon->user_id && $coupon->affiliate_discount && $coupon->aff_dis_type == "percent") {
							$aff_discount += $t_discount*($coupon->affiliate_discount/100);
						}
						if ($coupon->user_id && $coupon->affiliate_discount && $coupon->aff_dis_type == "tk") {
							$aff_discount += $coupon->affiliate_discount*$value['quantity'];
						}
					} else {
						$discount += $coupon->discount*$value['quantity'];

						if ($coupon->user_id && $coupon->affiliate_discount && $coupon->aff_dis_type == "percent") {
							$aff_discount += $t_discount*($coupon->affiliate_discount/100);
						}
						if ($coupon->user_id && $coupon->affiliate_discount && $coupon->aff_dis_type == "tk") {
							$aff_discount += $coupon->affiliate_discount*$value['quantity'];
						}
					}
				}
			}
			
		}
	}
	
	return [$discount,$aff_discount];

}

function affi_tcommission($user_id)
{
	$coupon_code = Coupon::where('user_id',$user_id)->select('coupon_code')->get();
    return Order::whereIn('coupon',$coupon_code)->where('order_status','Successed')->sum('aff_discount');
}

function affi_com_painding($user_id)
{
	$coupon_code = Coupon::where('user_id',$user_id)->select('coupon_code')->get();
    return Order::whereIn('coupon',$coupon_code)->whereIn('order_status',["Confirmed","Delivered"])->sum('aff_discount');
}

function affi_tpayment($user_id)
{
    return Payment::where('user_id',$user_id)->where('status','!=','Cancel')->sum('amount');
}

function affi_balance($user_id)
{
	$tsale = affi_tcommission($user_id);
	$tpayment = affi_tpayment($user_id);
	$balance = $tsale - $tpayment;
    return $balance;
}

function total_payment_due()
{
	$tsale = Order::where('order_status','Successed')->sum('aff_discount');;
	$tpayment = Payment::where('status','!=','Cancel')->sum('amount');
	$balance = $tsale - $tpayment;
    return $balance;
}

function pending_payment()
{
	return Payment::where('status','Pending')->count();
}

function shipping_charge()
{
	$inside = 0;
	$beside = 0;
	$outside = 0;
	$advance = 0;
	$pcodes = array();
	$pid = array();
	$qty = array();

	$carts = session()->get('cart');
	if ($carts) {
		foreach ($carts as $code => $value) {
			$advance += variant($code)->Product->advance* $value['quantity'];

			if (false !== $key = array_search(variant($code)->product_id, $pid)) {
				$qty[$key] = $qty[$key] + $value['quantity'];
			} else {
				$pcodes[] = $code;
				$pid[] = variant($code)->product_id;
				$qty[] = $value['quantity'];
			}
			
		}

		foreach ($pcodes as $i => $pcode) {
			$inside += variant($pcode)->Product->inside * ceil($qty[$i]/variant($pcode)->Product->item_amount);
			$beside += variant($pcode)->Product->beside * ceil($qty[$i]/variant($pcode)->Product->item_amount);
			$outside += variant($pcode)->Product->outside * ceil($qty[$i]/variant($pcode)->Product->item_amount);
		}
	}

	return [$inside,$beside,$outside,$advance];

}

function order_products($edit_code)
{
	return $orderproducts =  OrderProduct::where('edit_code',$edit_code)->get();

}

function policy_get($from,$to)
{
	return Policy::whereBetween('id',[$from,$to])->select('name','slug')->get();
}