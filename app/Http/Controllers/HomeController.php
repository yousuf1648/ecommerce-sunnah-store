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
use App\Review;
use App\Video;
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

        $feature_product = Product::where('featured',1)->where('status','Active')->orderBy('updated_at','desc')->limit(20)->get();
        $new_product = Product::orderBy('id','desc')->where('status','Active')->limit(10)->get();
        $bestselling_product = Product::where('best_seller',1)->latest()->where('status','Active')->limit(10)->get();
        $offer_product = Product::where('offer',1)->latest()->where('status','Active')->limit(10)->get();
        $sliders = Slider::get();

        $banners = Banner::orderBy('serial','asc')->limit(4)->get();
        $home_category = Category::where('home',1)->orderBy('serial','asc')->select('id','name','slug')->get();
        $brands = Brand::where('feature',1)->orderBy('serial','asc')->limit(14)->get();
        $reviews = Review::with(['User', 'Product'])->whereNotNull('opinion')->where('opinion', '!=', '')->latest()->limit(6)->get();
        $videos = Video::where('status', 1)->orderBy('serial', 'asc')->orderBy('id', 'desc')->limit(4)->get();

        return view('welcome',compact('top_category','feature_product','sliders','banners','new_product','bestselling_product','offer_product','home_category','brands','reviews','videos'));
    }

    public function video_gallery()
    {
        $videos = Video::where('status', 1)->orderBy('serial', 'asc')->orderBy('id', 'desc')->paginate(12);
        return view('video_gallery', compact('videos'));
    }

    public function product_type(Request $request, $slug)
    {
        $sort = $request->get('sort', '');
        $query = Product::where('status', 'Active');

        if ($slug == 'feature-product') {
            $title = "Feature Products";
            $query->where('featured', 1);
        } elseif ($slug == 'new-product') {
            $title = "New Arrival Products";
            $query->where('new', 1);
        } elseif ($slug == 'used-product') {
            $title = "Used Products";
            $query->where('condition', 'used');
        } elseif ($slug == 'best-seller-product') {
            $title = "Best Selling Products";
            $query->where('best_seller', 1);
        } elseif ($slug == 'trending-product') {
            $title = "Trending Products";
            $query->where('trending', 1);
        } elseif ($slug == 'offer-product') {
            $title = "Offer Products";
            $query->where('offer', 1);
        } else {
            $title = "All Products";
        }

        $products = $query->applySort($sort)->paginate(30)->appends($request->only('sort'));

        return view('product_type', compact('title', 'products'));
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
