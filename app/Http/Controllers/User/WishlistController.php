<?php

namespace App\Http\Controllers\user;

use App\Wishlist;
use App\Review;
use App\Product;
use Auth;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class WishlistController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // for header
        $title = 'Wishlist';
        $wishlists = Wishlist::where('user_id',Auth::id())->latest()->paginate(10);

        return view('user.wishlist',compact('title','wishlists'));
    }

    public function review_form($pid)
    {
        $title = 'Write Review';
        $product = Product::find($pid);
        $total=Review::where('product_id',$product->id)->sum('rating');
        
        $five_star= Review::where('product_id',$product->id)->where('rating',5)->latest()->count();
        $four_star= Review::where('product_id',$product->id)->where('rating',4)->latest()->count();
        $thr_star= Review::where('product_id',$product->id)->where('rating',3)->latest()->count();
        $two_star= Review::where('product_id',$product->id)->where('rating',2)->latest()->count();
        $one_star= Review::where('product_id',$product->id)->where('rating',1)->latest()->count();
        $t_star = $five_star+$four_star+$thr_star+$two_star+$one_star;

        return view('user.review',compact('title','product','total','t_star'));
    }

    public function review(Request $request)
    {
        $this->validate($request,[
            'opinion' => 'nullable|max:1000',
        ]);

        $review = new Review();
        $review->product_id = $request->product_id;
        $review->opinion = $request->opinion;
        $review->rating = $request->rating;
        $review->user_id = Auth::id();
        $review->save();

        $t_star = $request->old_t_str+$request->rating;
        $t_riv_num = $request->old_n_riv+1;
        $rating = $t_star/$t_riv_num;

        $product = Product::find($request->product_id);
        $product->star = $rating;
        $product->save();

        Toastr::success('Review successfully complete.' ,'Success');
        return redirect()->route('product_details',$product->slug);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'product_id' => 'required',
        ]);

        $product = Wishlist::where('user_id',Auth::id())->where('product_id',$request->product_id)->first();

        if ($product) {
            Toastr::error('This item already added to wishlist.' ,'Error');
            return redirect()->back();
        } else {
            $wishlist = new Wishlist();
            $wishlist->product_id = $request->product_id;
            $wishlist->user_id = Auth::id();
            $wishlist->save();

            Toastr::success('This item successfully added to wishlist.' ,'Success');
            return redirect()->back();
        }
        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Wishlist  $wishlist
     * @return \Illuminate\Http\Response
     */
    public function destroy(Wishlist $wishlist)
    {
        if ($wishlist->user_id==Auth::id()) {
            $wishlist->delete();

            Toastr::success('Wishlist Successfully Deleted!','Success');
            return redirect()->back();
        } else {
           Toastr::error('You are not parmited to delete this!' ,'Error');
           return redirect()->back();
        }
    }
}
