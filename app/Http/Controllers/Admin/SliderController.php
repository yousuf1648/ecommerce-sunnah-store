<?php

namespace App\Http\Controllers\Admin;

use App\Slider;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $slider = Slider::latest()->get();
        $title = 'Slider';
        return view('admin.website.slider',compact('slider','title'));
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
            'link' => 'required',
            'image' => 'required',
        ]);

        // get form image
        $image = $request->file('image');
        if (isset($image))
        {
            // path
            $path = Storage::disk('public')->put('slider',$image);
        } else {
            $path = "default.png";
        }

        $slider = new Slider();
        $slider->link = $request->link;
        $slider->image = $path;
        $slider->save();

        Toastr::success('Slider Successfully Save' ,'Success');
        return redirect()->back();



    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Slider  $slider
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Slider $slider)
    {
        $this->validate($request,[
            'link' => 'required',
        ]);

        // get form image
        $image = $request->file('image');
        if (isset($image))
        {
            // delete old image
            if (Storage::exists('public/'.$slider->image))
            {
                Storage::delete('public/'.$slider->image);
            }
            // path
            $path = Storage::disk('public')->put('slider',$image);
        } else {
            $path = $slider->image;
        }

        $slider->link = $request->link;
        $slider->image = $path;
        $slider->save();

        Toastr::success('Slider Successfully Update !' ,'Success');
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Slider  $slider
     * @return \Illuminate\Http\Response
     */
    public function destroy(Slider $slider)
    {
        // delete old image
        if (Storage::exists('public/'.$slider->image))
        {
            Storage::delete('public/'.$slider->image);
        }

        $slider->delete();

        Toastr::success('Slider Successfully Delete' ,'Success');
        return redirect()->back();
    }
}
