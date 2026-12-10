<?php

namespace App\Http\Controllers;

use App\Product;
use App\Category;
use App\Colour;
use App\Size;
use App\Brand;
use App\Coupon;
use App\ProductUnit;
use App\ProductPrice;
use Illuminate\Http\Request;

class FilterController extends Controller
{
    public function all_brand()
    {
        $title = "All Brands";

        $brands = Brand::orderBy('serial','asc')->get();

        return view('all_brand',compact('title','brands'));
    }
    
    public function coupon_ajax_price(Request $request)
    {
        $coupon_code = $request->coupon;
        return coupon_discount($coupon_code);
    }
    
    
    public function vcode_to_ajax_price(Request $request)
    {
        $product_id = $request->product_id;
        $vcode = $request->vcode;
        $price = ProductPrice::where('product_id',$product_id)->where('code',$vcode)->orderBy('id','desc')->first();
        
        return $price;
    }

    // Multibyte-safe (বাংলা সহ) fuzzy LIKE pattern: "abc" => "a%b%c"
    private function search_pattern($text)
    {
        $text = preg_replace('/\s+/u', '', (string) $text);
        $chars = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);
        return implode('%', $chars ?: []);
    }

    public function ajax_search(Request $request)
    {
        if (!(empty($request->search))) {
            $queryText = $this->search_pattern($request->search);
           $product = Product::query()
               ->where('status','Active')
               ->where(function ($q) use ($queryText) {
                   $q->where('title','LIKE',"%{$queryText}%")
                     ->orWhere('eng','LIKE',"%{$queryText}%");
               })
               ->latest()->limit(50)->get();
           if ($product->count()!=0) {
               $result = null;
               $result.='<table class="table">';
               foreach ($product as $product) {
                $image = 'storage/product/cropped-'.$product->cover_photo;
                $url = route('product_details', $product->slug);
                   $result.='<tr style="cursor: pointer;" onclick="window.location.href=\''.e($url).'\'">
                               <td width="50px">
                                   <a href="'.e($url).'"><img src="'.asset($image).'" width="50px" height="50px" class="img-responsive"/></a>
                               </td>
                               <td><a href="'.e($url).'" style="color:inherit;text-decoration:none;display:block;">'.e($product->title).'</a></td>
                            </tr>';
               }
               $result.='</table>';
               echo $result;
           }
        }
    }

    public function search(Request $request)
    {
        $search = $request->search;

        $query = Product::query();
        $query = $query->where('status','Active');

        $queryText = $this->search_pattern($search);
        if (isset($search)) {
            $query = $query->where(function ($query) use ($queryText) {
                $query->where('title','LIKE',"%{$queryText}%")
                      ->orWhere('eng','LIKE',"%{$queryText}%");
            });
        }

        $query = $query->latest()->paginate(30);
        $query->withPath('?search='.urlencode($search));

        $products = $query;
        $title = $search;
        return view('search_product',compact('products','title'));
    }

    public function brand($slug)
    {
        $brand= Brand::where('slug',$slug)->first();
        $title = $brand->name;

        $products=Product::where('brand_id',$brand->id)->where('status','Active')->latest()->paginate(30);

        return view('search_product',compact('products','title'));
    }

    public function filter(Request $request)
    {
        // return $request;
        $m_cat = $request->cat;
        $fltr_unitv = $request->unitv;
        $fltr_brand = $request->brand;
        $min = $request->min;
        $max = $request->max;
        
        $path = null;
    	$path .= "&cat=".$m_cat;
        
        $cat= Category::find($m_cat);
        $title = $cat->name;
        $all_category = $this->get_category($cat->id);
        $all_product_id = Product::whereIn('category_id',$all_category)->where('status','Active')->distinct()->get(['id']);
        // for all unit
        $units = ProductUnit::whereIn('product_id',$all_product_id)->orderBy('unit_id','asc')->distinct()->get(['unit_id']);

        $other_unit_available = 0;
	    $query = Product::query();
	    $query = $query->whereIn('category_id',$all_category);
	    $query = $query->where('status','Active');

	    if (isset($fltr_brand)) {
	        $query = $query->where(function ($q) use ($fltr_brand) {
	                foreach ($fltr_brand as $brand) {
	                    $q->orWhere('brand_id',$brand);
	                }
	            });
	    }

	    $query = $query->select('id')->get();
	    $search_product_id = $query;
        

        // --------unit product----------
	    if ($units->count()>0) {
	    	$other_unit_available +=1;
	    	$query = ProductUnit::query();
    	    if ($search_product_id->count()>0) {
                $query = $query->whereIn('product_id',$search_product_id);
    	    } else {
    	    	$query = $query->where('product_id',0);
    	    }

            if ($fltr_unitv) {
                $query = $query->where(function ($q) use ($fltr_unitv,$path) {
	    			foreach ($fltr_unitv as $unit) {
	    				        $q->orWhere('value','LIKE','%'.$unit.'%');
	    				    }
	    	        
	    	    });
            }

	    	$query = $query->distinct()->get(['product_id']);
	    	$search_product_id = $query;

	    	// ------------for path--------------
            if ($fltr_unitv) {
                foreach ($fltr_unitv as $unit) {
                    $path .= "&unitv%5B%5D=".$unit;
                }
            }
	    }
        
        // --------price product----------
	    if ($min&&$max) {
	    	$other_unit_available +=1;
	    	$min = (float)$min;
	    	$max = (float)$max;
	    	$query = ProductPrice::query();

	    	if ($search_product_id->count()>0) {
	    		$query = $query->whereIn('product_id',$search_product_id);
	    	} else {
	    		$query = $query->where('product_id',0);
	    	}

	    	$query = $query->whereBetween('sale_price', [$min,$max]);
	    	$query = $query->distinct()->get(['product_id']);
	    	$search_product_id = $query;
	    }
        // ------------for url-----------
	    if (isset($fltr_brand)) {
	        foreach ($fltr_brand as $url_id) {
	            $path .= "&brand%5B%5D=".$url_id;
	        }
	    }

	    $path .= "&min=".$min;
	    $path .= "&max=".$max;

	    $url = trim($path,'&');

        // ---------final product---------
	    $query = Product::query();
	    if ($search_product_id->count()>0) {
	    	$query = $query->whereIn('id',$search_product_id);
	    } else {
	    	$query = $query->where('id',0);
	    }

	    $query = $query->where('status','Active')->latest()->paginate(24);
	    $query->withPath('?'.$url);
	    $products = $query;
        
        $pbrand_id = Product::whereIn('category_id',$all_category)->where('status','Active')->orderBy('brand_id','asc')->distinct()->get(['brand_id']);

        $sub_cat = Category::where('parent_id',$cat->id)->select('id','name','slug')->orderBy('serial','ASC')->get();
        $brands = Brand::whereIn('id',$pbrand_id)->select('name','id')->orderBy('id','ASC')->get();
        
        return view('filter_product',compact('cat','title','products','units','sub_cat','brands','all_product_id','fltr_unitv','fltr_brand','min','max'));
    }

    private function get_category($cat_id)
    {
        $cat_ary=array();

        $cat_ary[]=$cat_id;
        // lavel-1
        $categorys=Category::where('parent_id',$cat_id)->select('id')->get();
        if ($categorys->count()>0) {
            foreach ($categorys as $key => $category) {
                $cat_ary[]=$category->id;
                // level-2
                $s_categorys=Category::where('parent_id',$category->id)->select('id')->get();
                if ($s_categorys->count()>0) {
                    foreach ($s_categorys as $key => $category) {
                        $cat_ary[]=$category->id;
                    }
                }
            }
        }

        return $cat_ary;

    }


}