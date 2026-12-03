<?php

namespace App\Http\Controllers;

use App\Category;
use App\Product;
use App\Policy;
use App\Website;
use App\Contact_us;
use App\Brand;
use App\Banner;
use App\Slider;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function welcome()
    {

        $top_category = Category::where('feature',1)->orderBy('serial','asc')->select('id','name','slug','image')->get();

        $feature_product = Product::where('featured',1)->latest()->where('status','Active')->limit(10)->get();
        $new_product = Product::orderBy('id','desc')->where('status','Active')->limit(10)->get();
        $bestselling_product = Product::where('best_seller',1)->latest()->where('status','Active')->limit(10)->get();
        $sliders = Slider::get();

        $banners = Banner::orderBy('serial','asc')->limit(4)->get();
        $home_category = Category::where('home',1)->orderBy('serial','asc')->select('id','name','slug')->get();
        $brands = Brand::where('feature',1)->orderBy('serial','asc')->limit(14)->get();

        return view('welcome',compact('top_category','feature_product','sliders','banners','new_product','bestselling_product','home_category','brands'));
    }

    public function product_type($slug)
    {
        if ($slug=='feature-product') {
            $title = "Feature Products";
            $products=Product::where('featured',1)->where('status','Active')->latest()->paginate(30);
        } elseif ($slug=='new-product') {
            $title = "New Arrival Products";
            $products=Product::where('new',1)->where('status','Active')->latest()->paginate(30);
        } elseif ($slug=='used-product') {
            $title = "Used Products";
            $products=Product::where('condition','used')->where('status','Active')->latest()->paginate(30);
        } elseif ($slug=='best-seller-product') {
            $title = "Best Selling Products";
            $products=Product::where('best_seller',1)->where('status','Active')->latest()->paginate(30);
        } elseif ($slug=='trending-product') {
            $title = "Trending Products";
            $products=Product::where('trending',1)->where('status','Active')->latest()->paginate(30);
        } elseif ($slug=='offer-product') {
            $title = "Offer Products";
            $products=Product::where('offer',1)->where('status','Active')->latest()->paginate(30);
        } else {
            $title = "Others Products";
            $products=Product::where('status','Active')->latest()->paginate(30);
        }
        
        
        return view('product_type',compact('title','products'));
    }

    public function policy($slug)
    {
        $policy = Policy::where('slug',$slug)->first();
        $title = $policy->name;

        return view('policy',compact('title','policy'));
    }

    public function contact()
    {
        $title = 'Contact us';
        
        $website = Website::get()->first();

        return view('contuct',compact('title','website'));
    }

    public function contuct_form(Request $request)
    {
        $this->validate($request,[
            'name' => 'required',
            'phone' => 'required',
            'email' => 'nullable',
            'message' => 'required',
        ]);

        $contact_us = new Contact_us();
        $contact_us->name = $request->name;
        $contact_us->phone = $request->phone;
        $contact_us->email = $request->email;
        $contact_us->message = $request->message;
        $contact_us->save();

        Toastr::success('Messege successfully send.','Success');
        return redirect()->back();
    }

}
