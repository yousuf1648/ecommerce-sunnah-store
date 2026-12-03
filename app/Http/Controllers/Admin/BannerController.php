<?php

namespace App\Http\Controllers\Admin;

use App\Banner;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $banners = Banner::get();
        $title = 'Banners';
        return view('admin.website.banner',compact('banners','title'));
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
            'position' => 'required',
            'serial' => 'required|numeric',
            'image' => 'required',
        ]);

        // get form image
        $image = $request->file('image');
        if (isset($image))
        {
            // path
            $path = Storage::disk('public')->put('banner',$image);
        } else {
            $path = "default.png";
        }

        $banner = new Banner();
        $banner->link = $request->link;
        $banner->position = $request->position;
        $banner->serial = $request->serial;
        $banner->image = $path;
        $banner->save();

        Toastr::success('Banner Successfully Save' ,'Success');
        return redirect()->back();
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Banner  $banner
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Banner $banner)
    {
        $this->validate($request,[
            'position' => 'required',
            'serial' => 'required|numeric',
        ]);

        // get form image
        $image = $request->file('image');
        if (isset($image))
        {
            // delete old image
            if (Storage::exists('public/'.$banner->image))
            {
                Storage::delete('public/'.$banner->image);
            }
            // path
            $path = Storage::disk('public')->put('banner',$image);
        } else {
            $path = $banner->image;
        }

        $banner->link = $request->link;
        $banner->position = $request->position;
        $banner->serial = $request->serial;
        $banner->image = $path;
        $banner->save();

        Toastr::success('banner Successfully Update !' ,'Success');
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Banner  $banner
     * @return \Illuminate\Http\Response
     */
    public function destroy(Banner $banner)
    {
        // delete old image
        if (Storage::exists('public/'.$banner->image))
        {
            Storage::delete('public/'.$banner->image);
        }

        $banner->delete();

        Toastr::success('banner Successfully Delete' ,'Success');
        return redirect()->back();
    }
}
