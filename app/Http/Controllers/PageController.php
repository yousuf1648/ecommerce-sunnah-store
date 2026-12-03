<?php

namespace App\Http\Controllers;

use App\Product;
use App\Category;
use App\ProductUnit;
use App\Brand;
use App\Review;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class PageController extends Controller
{
    // for porduct details
    public function product_details($slug)
    {
        $product = Product::where('slug',$slug)->first();
        $punits = ProductUnit::where('product_id',$product->id)->orderBy('id','asc')->get();
        // return price($product->id)[3];
        $related_product = Product::where('id','!=',$product->id)->where('status','Active')->where('category_id',$product->category_id)->inRandomOrder()->limit(6)->get();

        $reviews= Review::where('product_id',$product->id)->where('opinion','!=',null)->latest()->get();
        $five_star= Review::where('product_id',$product->id)->where('rating',5)->latest()->count();
        $four_star= Review::where('product_id',$product->id)->where('rating',4)->latest()->count();
        $thr_star= Review::where('product_id',$product->id)->where('rating',3)->latest()->count();
        $two_star= Review::where('product_id',$product->id)->where('rating',2)->latest()->count();
        $one_star= Review::where('product_id',$product->id)->where('rating',1)->latest()->count();
        $total=Review::where('product_id',$product->id)->sum('rating');


        $search =null;
        return view('product_details',compact('product','related_product','search','reviews','five_star','four_star','thr_star','two_star','one_star','total','punits'));
    }

    public function category(Request $request, $slug)
    {
        $cat= Category::where('slug',$slug)->first();

        $title = $cat->name;
        $all_category = $this->get_category($cat->id);
        $sort = $request->get('sort', '');

        $products=Product::whereIn('category_id',$all_category)->where('status','Active')->applySort($sort)->paginate(24)->appends($request->only('sort'));
        $pbrand_id = Product::whereIn('category_id',$all_category)->where('status','Active')->orderBy('brand_id','asc')->distinct()->get(['brand_id']);
        $all_product_id = Product::whereIn('category_id',$all_category)->where('status','Active')->distinct()->get(['id']);

        // for all unit
        $units = ProductUnit::whereIn('product_id',$all_product_id)->orderBy('unit_id','asc')->distinct()->get(['unit_id']);

        $sub_cat = Category::where('parent_id',$cat->id)->select('id','name','slug')->orderBy('serial','ASC')->get();
        $brands = Brand::whereIn('id',$pbrand_id)->select('name','id')->orderBy('id','ASC')->get();
        
        return view('product',compact('cat','title','products','units','sub_cat','brands','all_product_id'));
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
