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
use Carbon\Carbon;

function sms_send($number,$message)
{
	$url = "http://139.99.39.237/api/smsapi";
	$site = website();
	// admin > Website setting; the old hardcoded values are only a fallback until it is filled in
	$api_key = ($site && $site->sms_api_key) ? $site->sms_api_key : "2dmEVzi2dU62GauZdQ3ntss";
	$senderid = ($site && $site->sms_sender_id) ? $site->sms_sender_id : "88096176142156";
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
	// never let a slow gateway hang the page
	curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
	curl_setopt($ch, CURLOPT_TIMEOUT, 15);
	$response = curl_exec($ch);
	$error = curl_error($ch);
	$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
	curl_close($ch);

	if ($response === false || $status < 200 || $status >= 300) {
		\Log::warning('SMS send failed', ['number' => $number, 'status' => $status, 'error' => $error]);
		return false;
	}

	return true;
}

/**
 * Normalize a Bangladeshi mobile number to 01XXXXXXXXX
 * (accepts +8801..., 8801..., spaces and dashes). Returns the input trimmed if it does not look like one.
 */
function normalize_phone($phone)
{
	$digits = preg_replace('/\D+/', '', (string) $phone);
	if (strlen($digits) == 13 && substr($digits, 0, 3) == '880') {
		$digits = substr($digits, 2);
	}
	if (preg_match('/^01[3-9]\d{8}$/', $digits)) {
		return $digits;
	}
	return trim((string) $phone);
}

/**
 * Shop name used inside SMS text: admin > Website setting > SMS Title,
 * falling back to APP_NAME from .env.
 */
function sms_title()
{
	$site = website();
	if ($site && $site->sms_title) {
		return $site->sms_title;
	}
	return config('app.name');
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

/**
 * WhatsApp number for wa.me links (digits only, with 88 country code).
 * Uses the WhatsApp field from Website setting, falling back to the phone number.
 */
function whatsapp_number()
{
	$site = website();
	if (!$site) {
		return '';
	}
	$raw = $site->whatsapp ? $site->whatsapp : $site->phone;
	$digits = preg_replace('/[^0-9]/', '', (string) $raw);
	if ($digits === '') {
		return '';
	}
	return substr($digits, 0, 2) === '88' ? $digits : '88' . $digits;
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
	$coupon = Coupon::where('coupon_code',$coupon_code)->where('status','Active')->first();
	if (isset($coupon)) {
		foreach (session('cart') as $code => $value) {
			if ($coupon->product_id == "all") {
				$t_discount = variant($code)->sale_price * $value['quantity'];
				if ($coupon->type == "percent") {
					$discount += $t_discount*($coupon->discount/100);
				} else {
					$discount += $coupon->discount*$value['quantity'];
				}
			} else {
				if ($coupon->product_id == variant($code)->product_id) {
					$t_discount = variant($code)->sale_price * $value['quantity'];
					if ($coupon->type == "percent") {
						$discount += $t_discount*($coupon->discount/100);
					} else {
						$discount += $coupon->discount*$value['quantity'];
					}
				}
			}

		}
	}

	return $discount;

}

/**
 * Mobile banking accounts set in Website settings, keyed by the value stored in orders.advance_method.
 * Each: ['name' => 'bKash', 'bn' => 'বিকাশ', 'number' => '01..', 'type' => 'Personal'|'Merchant'].
 */
function payment_accounts()
{
	$site = website();
	$list = [
		'Bkash' => ['bKash', 'বিকাশ', 'bkash'],
		'Nagad' => ['Nagad', 'নগদ', 'nagad'],
		'Rocket' => ['Rocket', 'রকেট', 'rocket'],
	];
	$accounts = [];
	foreach ($list as $method => $meta) {
		$number = $site ? $site->{$meta[2].'_number'} : null;
		if ($number) {
			$type = $site->{$meta[2].'_type'} === 'Merchant' ? 'Merchant' : 'Personal';
			$accounts[$method] = ['name' => $meta[0], 'bn' => $meta[1], 'number' => $number, 'type' => $type];
		}
	}
	return $accounts;
}

/**
 * Delivery rates from Website settings: ['inside' => .., 'beside' => .., 'outside' => ..].
 */
function delivery_rates()
{
	$site = website();
	return [
		'inside' => $site ? (int) $site->delivery_inside : 0,
		'beside' => $site ? (int) $site->delivery_beside : 0,
		'outside' => $site ? (int) $site->delivery_outside : 0,
	];
}

/**
 * How many times the delivery rate applies for $qty chargeable items:
 * one charge per `delivery_item_limit` items (rounded up); limit 0 = once per order.
 */
function delivery_units($qty)
{
	$qty = (int) $qty;
	if ($qty < 1) {
		return 0;
	}
	$site = website();
	$limit = $site ? (int) $site->delivery_item_limit : 0;
	return $limit > 0 ? (int) ceil($qty / $limit) : 1;
}

/**
 * Delivery charge for every area for $qty chargeable items: ['inside' => .., 'beside' => .., 'outside' => ..].
 */
function delivery_charges($qty)
{
	$units = delivery_units($qty);
	$charges = [];
	foreach (delivery_rates() as $area => $rate) {
		$charges[$area] = $rate * $units;
	}
	return $charges;
}

/**
 * Cart delivery charge and advance: [inside, beside, outside, advance].
 * Rates come from Website settings; products marked free delivery are not counted.
 */
function shipping_charge()
{
	$advance = 0;
	$chargeable_qty = 0;

	$carts = session()->get('cart');
	if ($carts) {
		foreach ($carts as $code => $value) {
			$v = variant($code);
			if (!$v || !$v->Product) {
				continue;
			}
			$advance += $v->Product->advance * $value['quantity'];
			if (!$v->Product->free_delivery) {
				$chargeable_qty += (int) $value['quantity'];
			}
		}
	}

	$c = delivery_charges($chargeable_qty);
	return [$c['inside'], $c['beside'], $c['outside'], $advance];
}

function order_products($edit_code)
{
	return $orderproducts =  OrderProduct::where('edit_code',$edit_code)->get();

}

function policy_get($from,$to)
{
	return Policy::whereBetween('id',[$from,$to])->select('name','slug')->get();
}

/**
 * Staff (role 3) permission keys => label shown on the staff form.
 */
function staff_permissions()
{
	return [
		'orders' => 'অর্ডার দেখা ও স্ট্যাটাস বদলানো, কুরিয়ারে পাঠানো, Export',
		'order_delete' => 'অর্ডার মুছে ফেলা ও Merge করা',
		'products' => 'প্রোডাক্ট, ক্যাটাগরি, ব্র্যান্ড, ইউনিট, কুপন, রিভিউ, Landing page',
		'reports' => 'বিক্রির রিপোর্ট ও Purchase রিপোর্ট',
		'customers' => 'কাস্টমার, মেসেজ ও Blocked নম্বর',
		'website' => 'স্লাইডার, ব্যানার, ভিডিও, পলিসি, ডেলিভারি এলাকা (ওয়েবসাইট সেটিং শুধু Admin)',
	];
}

/**
 * Which permission an admin.* route needs.
 * null = every staff may open it, 'admin_only' = only the owner admin (role 1).
 */
function admin_route_permission($routeName)
{
	$name = preg_replace('/^admin\./', '', (string) $routeName);
	$map = [
		'admin_only' => ['staff.', 'courier_settings', 'courier_settings.save', 'website.'],
		'order_delete' => ['order_destroy', 'order_merge'],
		'orders' => ['all_order', 'pending_order', 'confirmed_order', 'processing_order', 'delivered_order',
			'successed_order', 'refund_order', 'canceled_order', 'order_view', 'order_status_change',
			'cash_memo', 'order_update', 'order_search', 'order_export', 'courier.'],
		'products' => ['category.', 'unit.', 'unit_value', 'value_post', 'value_update', 'brand.', 'coupon.',
			'product.', 'product_pricing', 'product_pricing_post', 'product_search', 'landing.', 'editor_image_upload',
			'editor_delete_image', 'review.', 'review_search'],
		'reports' => ['purchase', 'purchase_search', 'report'],
		'customers' => ['member', 'member_search', 'message.', 'fraud.'],
		'website' => ['besidecity.', 'slider.', 'policy.', 'banner.', 'video.'],
	];
	foreach ($map as $perm => $patterns) {
		foreach ($patterns as $p) {
			$isPrefix = substr($p, -1) === '.';
			if (($isPrefix && strpos($name, $p) === 0) || $name === $p) {
				return $perm;
			}
		}
	}
	return null;
}

/** Can the logged-in user use this permission? The owner admin (role 1) can do everything. */
function staff_can($perm)
{
	$user = auth()->user();
	if (!$user) {
		return false;
	}
	if ($user->role_id == 1) {
		return true;
	}
	if ($user->role_id != 3 || $perm === 'admin_only') {
		return false;
	}
	return $perm === null || in_array($perm, $user->permissionList());
}
