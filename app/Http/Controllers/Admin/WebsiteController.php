<?php

namespace App\Http\Controllers\Admin;

use App\Website;
use Brian2694\Toastr\Facades\Toastr;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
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
        $serverIp = $this->serverIp();
        return view('admin.website.edit',compact('website','serverIp'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Website  $website
     * @return \Illuminate\Http\Response
     */
    public function edit(Website $website)
    {
        $serverIp = $this->serverIp();
        return view('admin.website.edit',compact('website','serverIp'));
    }

    /**
     * Server-এর public (outgoing) IP, যেটা SMS gateway-তে whitelist করতে হয়।
     * External service থেকে বের করে ৬ ঘণ্টা cache রাখা হয়; না পেলে local IP।
     */
    private function serverIp()
    {
        $ip = Cache::remember('server_public_ip', 21600, function () {
            foreach (['https://api.ipify.org', 'https://ifconfig.me/ip', 'https://icanhazip.com'] as $url) {
                try {
                    $res = (new \GuzzleHttp\Client(['timeout' => 3, 'connect_timeout' => 3]))->get($url);
                    $ip = trim((string) $res->getBody());
                    if (filter_var($ip, FILTER_VALIDATE_IP)) {
                        return $ip;
                    }
                } catch (\Exception $e) {
                    // পরের service চেষ্টা করো
                }
            }
            return null;
        });

        if (!$ip) {
            Cache::forget('server_public_ip');
            $ip = request()->server('SERVER_ADDR') ?: gethostbyname(gethostname());
        }

        return $ip;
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
            'whatsapp' => 'nullable|max:30',
            'facebook' => 'nullable|url|max:255',
            'youtube' => 'nullable|url|max:255',
            'twitter' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'tiktok' => 'nullable|url|max:255',
            'messenger' => 'nullable|url|max:255',
            'bkash_number' => 'nullable|max:30',
            'nagad_number' => 'nullable|max:30',
            'rocket_number' => 'nullable|max:30',
            'bkash_type' => 'nullable|in:Personal,Merchant',
            'nagad_type' => 'nullable|in:Personal,Merchant',
            'rocket_type' => 'nullable|in:Personal,Merchant',
            'delivery_inside' => 'required|integer|min:0',
            'delivery_beside' => 'required|integer|min:0',
            'delivery_outside' => 'required|integer|min:0',
            'delivery_item_limit' => 'required|integer|min:0',
            'sms_api_key' => 'nullable|max:191',
            'sms_sender_id' => 'nullable|max:50',
            'sms_title' => 'nullable|max:100',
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

        $website->title = $request->title;
        $website->description = $request->description;
        $website->meta_keyword = $request->meta_keyword;
        $website->meta_tag = $request->meta_tag;
        $website->b_code = $request->b_code;
        $website->email = $request->email;
        $website->address = $request->address;
        $website->phone = $request->phone;
        $website->whatsapp = $request->whatsapp;
        $website->facebook = $request->facebook;
        $website->youtube = $request->youtube;
        $website->twitter = $request->twitter;
        $website->instagram = $request->instagram;
        $website->tiktok = $request->tiktok;
        $website->messenger = $request->messenger;
        $website->bkash_number = $request->bkash_number;
        $website->nagad_number = $request->nagad_number;
        $website->rocket_number = $request->rocket_number;
        $website->bkash_type = $request->bkash_type ?: 'Personal';
        $website->nagad_type = $request->nagad_type ?: 'Personal';
        $website->rocket_type = $request->rocket_type ?: 'Personal';
        $website->delivery_inside = (int) $request->delivery_inside;
        $website->delivery_beside = (int) $request->delivery_beside;
        $website->delivery_outside = (int) $request->delivery_outside;
        $website->delivery_item_limit = (int) $request->delivery_item_limit;
        $website->sms_sender_id = $request->sms_sender_id;
        $website->sms_title = $request->sms_title;
        // keep the saved key when the field is left blank
        if ($request->filled('sms_api_key')) {
            $website->sms_api_key = $request->sms_api_key;
        }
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
        $website->save();

        Toastr::success('Website Information Successfully Update!' ,'Success');
        return redirect()->back();
    }


}
