<?php

namespace App\Http\Controllers\Admin;

use App\Brand;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $brands = Brand::latest()->paginate(15);
        $title = "Brands";
        return view('admin.unit.brand',compact('title','brands'));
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
            'name' => 'required|max:100',
            'slug' => 'required|unique:brands|max:100',
            'serial' => 'required|numeric',
            'image' => 'nullable|mimes:jpeg,webp,gif,png,jpg',
        ]);

        // get form image
        $image = $request->file('image');
        $slug = str_slug($request->slug);
        if (isset($image))
        {
            //make unique name for image
            $currentDate = Carbon::now()->toDateString();
            $imagename = $slug.'-'.$currentDate.'-'.uniqid().'.'.$image->getClientOriginalExtension();
            //check brand dir is exists
            if (!Storage::disk('public')->exists('brand'))
            {
                Storage::disk('public')->makeDirectory('brand');
            }
            // resize image for brand and upload
            $resize_image = Image::make($image)->resize(234,130,function ($constraint) {
                                                            $constraint->aspectRatio();
                                                        })->stream();
            Storage::disk('public')->put('brand/'.$imagename,$resize_image);

        } else {
            $imagename = "default.png";
        }


        $brand = new Brand();        
        $brand->name = $request->name;
        $brand->slug = str_slug($request->slug);
        $brand->serial = $request->serial;
        if ($request->feature) {
            $brand->feature = $request->feature;
        }else {
            $brand->feature = 0;
        }
        
        $brand->image = $imagename;
        $brand->save();

        // -------for software api ----
        $url = "https://accounts.rainbowgadget.com.bd/api/brand-add";
        
        $data = [
            "name" => $request->name
        ];
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($ch);
        curl_close($ch);
        // -------for software api end ----

        Toastr::success('Brand successfully save.' ,'Success');
        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Brand  $brand
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Brand $brand)
    {
        $this->validate($request,[
            'name' => 'required|max:100',
            'slug' => 'required|max:100',
            'serial' => 'required|numeric',
            'image' => 'nullable|mimes:jpeg,webp,gif,png,jpg',
        ]);

        // get form image
        $image = $request->file('image');
        $slug = str_slug($request->slug);
        if (isset($image))
        {
            //make unique name for image
            $currentDate = Carbon::now()->toDateString();
            $imagename = $slug.'-'.$currentDate.'-'.uniqid().'.'.$image->getClientOriginalExtension();
            //check brand dir is exists
            if (!Storage::disk('public')->exists('brand'))
            {
                Storage::disk('public')->makeDirectory('brand');
            }

            //delete old image
            if (Storage::disk('public')->exists('brand/'.$brand->image))
            {
               Storage::disk('public')->delete('brand/'.$brand->image);
            }
            
            // resize image for brand and upload
            $resize_image = Image::make($image)->resize(234,130,function ($constraint) {
                                                            $constraint->aspectRatio();
                                                        })->stream();
            Storage::disk('public')->put('brand/'.$imagename,$resize_image);

        } else {
            $imagename = $brand->image;
        }

        $brand->name = $request->name;
        $brand->slug = str_slug($request->slug);
        $brand->serial = $request->serial;
        if ($request->feature) {
            $brand->feature = $request->feature;
        }else {
            $brand->feature = 0;
        }
        
        $brand->image = $imagename;
        $brand->save();

        Toastr::success('Brand successfully update.' ,'Success');
        return redirect()->back();
    }

}
