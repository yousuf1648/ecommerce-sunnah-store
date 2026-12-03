<?php

namespace App\Http\Controllers\Admin;

use App\Review;
use App\Product;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $reviews = Review::orderBy('id','desc')->paginate(100);
        $search = null;
        $title = "Reviews";
        return view('admin.product.review',compact('reviews','search','title'));
    }

    public function review_search(Request $request)
    {

        $search = $request->search;

        $query = Product::query();
        if (isset($search)) {
            $query = $query->where('product_code',$search);
            $query = $query->orWhere('title','LIKE','%'.$search.'%');
        }
        $product_id = $query->select('id')->get();
        
        
        $query = Review::query();
        $query = $query->whereIn('product_id',$product_id);
        $query = $query->orderBy('id','desc')->paginate(100);
        $query->withPath('?search='.$search);
        $reviews = $query;

        $title = "Reviews";
        
        return view('admin.product.review',compact('reviews','search','title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Review  $review
     * @return \Illuminate\Http\Response
     */
    public function show(Review $review)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Review  $review
     * @return \Illuminate\Http\Response
     */
    public function edit(Review $review)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Review  $review
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Review $review)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Review  $review
     * @return \Illuminate\Http\Response
     */
    public function destroy(Review $review)
    {
        $review->delete();

        Toastr::success('Review has deleted Successfully' ,'Success');
        return redirect()->back();
    }
}
