<?php

namespace App\Http\Controllers\Admin;

use App\Website;
use Brian2694\Toastr\Facades\Toastr;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class WebsiteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {   
        $website = Website::latest()->first();
        return view('admin.website.edit',compact('website'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Website  $website
     * @return \Illuminate\Http\Response
     */
    public function edit(Website $website)
    {
        return view('admin.website.edit',compact('website'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Website  $website
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Website $website)
    {
        $this->validate($request,[
            'title' => 'required',
            'email' => 'required',
            'address' => 'required',
            'phone' => 'required',
            
        ]);

        // get form favicon
        $favicon = $request->file('favicon');
        $slug = 'favicon';
        if (isset($favicon))
        {
            //make unique name for favicon
            $currentDate = Carbon::now()->toDateString();
            $fav_icon = $slug.'-'.$currentDate.'-'.uniqid().'.'.$favicon->getClientOriginalExtension();
            //check logo/favicon dir is exists
            if (!Storage::disk('public')->exists('logo/favicon'))
            {
                Storage::disk('public')->makeDirectory('logo/favicon');
            }

            // delete old image
            if (Storage::disk('public')->exists('logo/favicon/'.$website->favicon))
            {
              Storage::disk('public')->delete('logo/favicon/'.$website->favicon);
            }
            //resize favicon for logo/favicon and upload
            $logo_favicon = Image::make($favicon)->stream();
            Storage::disk('public')->put('logo/favicon/'.$fav_icon,$logo_favicon);


        } else {
            $fav_icon = $website->favicon;
        }

        // for logo 
        $logo = $request->file('logo');
        $slug_1 = 'logo';
        if (isset($logo))
        {
            // make unique name for image
            $currentDate = Carbon::now()->toDateString();
            $logo_image = $slug_1.'-'.$currentDate.'-'.uniqid().'.'.$logo->getClientOriginalExtension();
            //check doctor dir is exists
            if (!Storage::disk('public')->exists('logo'))
            {
                Storage::disk('public')->makeDirectory('logo');
            }
            //delete old image
            if (Storage::disk('public')->exists('logo/'.$website->logo))
            {
                Storage::disk('public')->delete('logo/'.$website->logo);
            }
            //resize image for logo and upload
            $categoryimage = Image::make($logo)->stream();
            Storage::disk('public')->put('logo/'.$logo_image,$categoryimage);
        } else {
            $logo_image = $website->logo;
        }

        // for buy now
        // get form image
        $image = $request->file('buy_now');
        if (isset($image))
        {
            // delete old image
            if (Storage::exists('public/'.$website->buy_now))
            {
                Storage::delete('public/'.$website->buy_now);
            }
            // path
            $path = Storage::disk('public')->put('website',$image);
        } else {
            $path = $website->buy_now;
        }

        // get form image
        $image = $request->file('popup_image');
        if (isset($image))
        {
            // delete old image
            if (Storage::exists('public/'.$website->popup_image))
            {
                Storage::delete('public/'.$website->popup_image);
            }
            // path
            $popup_image = Storage::disk('public')->put('website',$image);
        } else {
            $popup_image = $website->popup_image;
        }

        // get form image
        $image = $request->file('popup_mobile');
        if (isset($image))
        {
            // delete old image
            if (Storage::exists('public/'.$website->popup_mobile))
            {
                Storage::delete('public/'.$website->popup_mobile);
            }
            // path
            $popup_mobile = Storage::disk('public')->put('website',$image);
        } else {
            $popup_mobile = $website->popup_mobile;
        }

        $icon =trim(implode("|",$request->icon),"|");
        $link =trim(implode("|",$request->link),"|");

        $website->title = $request->title;
        $website->description = $request->description;
        $website->meta_keyword = $request->meta_keyword;
        $website->meta_tag = $request->meta_tag;
        $website->b_code = $request->b_code;
        $website->email = $request->email;
        $website->address = $request->address;
        $website->phone = $request->phone;
        $website->favicon = $fav_icon;
        $website->logo = $logo_image;
        $website->buy_now = $path;
        $website->popup_image = $popup_image;
        $website->popup_mobile = $popup_mobile;
        if ($request->popup_switch) {
            $website->popup_switch = $request->popup_switch;
        }else {
            $website->popup_switch = 0;
        }
        $website->popup_link = $request->popup_link;
        $website->twitter_api = $request->twitter_api;
        $website->google_map = $request->google_map;
        $website->header_extra_code = $request->header_extra_code;
        $website->body_extra_code = $request->body_extra_code;
        $website->icon = $icon;
        $website->link = $link;
        $website->save();

        Toastr::success('Website Information Successfully Update!' ,'Success');
        return redirect()->back();
    }


}
