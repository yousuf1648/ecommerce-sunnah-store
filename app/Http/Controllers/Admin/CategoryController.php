<?php

namespace App\Http\Controllers\Admin;

use App\Category;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categorys = Category::orderBy('serial','desc')->paginate(15);
        $title = "Categories";
        $parent_cat = Category::orderBy('serial','asc')->get();  
        return view('admin.category',compact('title','categorys','parent_cat'));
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
            'name' => 'required|max:80',
            'slug' => 'required|unique:categories|max:80',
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
            //check category dir is exists
            if (!Storage::disk('public')->exists('category'))
            {
                Storage::disk('public')->makeDirectory('category');
            }
            // resize image for category and upload
            $resize_image = Image::make($image)->resize(80,80,function ($constraint) {
                                                            $constraint->aspectRatio();
                                                        })->stream();
            Storage::disk('public')->put('category/'.$imagename,$resize_image);

        } else {
            $imagename = "default.png";
        }


        $category = new Category();
        $category->parent_id = $request->parent_id;
        $category->name = $request->name;
        $category->slug = str_slug($request->slug);
        $category->short_description = $request->short_description;
        $category->long_description = $request->long_description;
        $category->serial = $request->serial;
        $category->icon = $request->icon;
        if ($request->menu) {
            $category->menu = $request->menu;
        }else {
            $category->menu = 0;
        }

        if ($request->feature) {
            $category->feature = $request->feature;
        }else {
            $category->feature = 0;
        }

        if ($request->home) {
            $category->home = $request->home;
        }else {
            $category->home = 0;
        }
        
        $category->image = $imagename;
        $category->save();

        // ------api-----------
        $url = "https://accounts.rainbowgadget.com.bd/api/category-add";
        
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

        // ------api end-----------


        Toastr::success('Category successfully save.' ,'Success');
        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Category $category)
    {
        $this->validate($request,[
            'name' => 'required|max:80',
            'slug' => 'required|max:80',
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
            //check category dir is exists
            if (!Storage::disk('public')->exists('category'))
            {
                Storage::disk('public')->makeDirectory('category');
            }

            //delete old image
            if (Storage::disk('public')->exists('category/'.$category->image))
            {
               Storage::disk('public')->delete('category/'.$category->image);
            }
            
            // resize image for category and upload
            $resize_image = Image::make($image)->resize(80,80,function ($constraint) {
                                                            $constraint->aspectRatio();
                                                        })->stream();
            Storage::disk('public')->put('category/'.$imagename,$resize_image);

        } else {
            $imagename = $category->image;
        }


        $category->parent_id = $request->parent_id;
        $category->name = $request->name;
        $category->slug = str_slug($request->slug);
        $category->short_description = $request->short_description;
        $category->long_description = $request->long_description;
        $category->serial = $request->serial;
        $category->icon = $request->icon;
        if ($request->menu) {
            $category->menu = $request->menu;
        }else {
            $category->menu = 0;
        }

        if ($request->feature) {
            $category->feature = $request->feature;
        }else {
            $category->feature = 0;
        }

        if ($request->home) {
            $category->home = $request->home;
        }else {
            $category->home = 0;
        }
        
        $category->image = $imagename;
        $category->save();

        Toastr::success('Category successfully update.' ,'Success');
        return redirect()->back();
    }

}
