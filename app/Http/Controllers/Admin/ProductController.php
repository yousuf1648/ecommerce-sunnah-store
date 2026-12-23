<?php

namespace App\Http\Controllers\Admin;

use App\Product;
use App\Category;
use App\Brand;
use App\ProductUnit;
use App\ProductPrice;
use App\LandingPagePackage;
use Auth;
use Brian2694\Toastr\Facades\Toastr;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use Intervention\Image\ImageManagerStatic;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $products = Product::latest()->paginate(30);
        $search = null;
        $title = "Products";
        return view('admin.product.index',compact('products','search','title'));
    }

    public function product_search(Request $request)
    {

        $search = $request->search;

        $query = Product::query();
        if (isset($search)) {
            $query = $query->where('product_code','LIKE','%'.$search.'%');
            $query = $query->orWhere('title', 'LIKE', '%'.$search.'%');
            $query = $query->orWhere('eng', 'LIKE', '%'.$search.'%');
        }

        $query = $query->latest()->paginate(15);
        $query->withPath('?search='.$search);

        $products = $query;
        $title = "Products";
        return view('admin.product.index',compact('products','search','title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categorys = Category::where('parent_id',null)->orderBy('serial','asc')->get();
        $brands = Brand::select('id','name')->get();
        $title = "Product Posting";
        return view('admin.product.create',compact('categorys','brands','title'));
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
            'category_id' => 'required',
            'title' => 'required|max:150',
            'eng' => 'nullable|max:200',
            'slug' => 'required|max:150|unique:products',
            'availability' => 'required',
            'stock' => 'nullable|integer|min:0',
            'condition' => 'required',
            'cover_photo' => 'nullable|mimes:jpeg,webp,gif,png,jpg',
        ]);
        // $a = 1;
        // return $request->input('unit_'.$a);
        // return $request;

        // for cover photo
        $cover_photo = $request->file('cover_photo');
        $slug = str_slug($request->slug);
        if (isset($cover_photo))
        {
            //make unique name for cover_photo
            $currentDate = Carbon::now()->toDateString();
            $cimagename = $slug.'-'.$currentDate.'-'.uniqid().'.webp';
            //check product dir is exists
            if (!Storage::disk('public')->exists('product'))
            {
                Storage::disk('public')->makeDirectory('product');
            }
            // resize cover_photo for product and upload
            $resize_image = Image::make($cover_photo)->resize(560, 700, function ($constraint) {
                                                            $constraint->aspectRatio();
                                                        })->resizeCanvas(560, 700, "center", false, "#ffffff")->stream('webp', 80);
            Storage::disk('public')->put('product/'.$cimagename,$resize_image);

            // resize image for product and upload
            $resize_image = Image::make($cover_photo)->resize(255, 319, function ($constraint) {
                                                            $constraint->aspectRatio();
                                                        })->resizeCanvas(255, 319, "center", false, "#ffffff")->stream('webp', 80);
            Storage::disk('public')->put('product/xxsmall-'.$cimagename,$resize_image);

            // resize image for product and upload
            $resize_image = Image::make($cover_photo)->resize(180, 225, function ($constraint) {
                                                            $constraint->aspectRatio();
                                                        })->resizeCanvas(180, 225, "center", false, "#ffffff")->stream('webp', 80);
            Storage::disk('public')->put('product/cropped-'.$cimagename,$resize_image);

        } else {
            $cimagename = "default.png";
        }

        // others photo
        $images = $request->file('others_photo');
        if (isset($images))
        {
            foreach ($images as $key => $image) {
                // make unique name for image
                $currentDate = Carbon::now()->toDateString();
                $imagename = $slug.'-'.$currentDate.'-'.uniqid().'.webp';
                $img_arr[$key] =$imagename;
                //check product dir is exists
                if (!Storage::disk('public')->exists('product'))
                {
                    Storage::disk('public')->makeDirectory('product');
                }
                // resize image for product and upload
                $resize_image = Image::make($image)->resize(560, 700, function ($constraint) {
                                                            $constraint->aspectRatio();
                                                        })->resizeCanvas(560, 700, "center", false, "#ffffff")->stream('webp', 80);
                Storage::disk('public')->put('product/'.$imagename,$resize_image);


                // resize image for product and upload
                $resize_image = Image::make($image)->resize(255, 319, function ($constraint) {
                                                            $constraint->aspectRatio();
                                                        })->resizeCanvas(255, 319, "center", false, "#ffffff")->stream('webp', 80);
                Storage::disk('public')->put('product/xxsmall-'.$imagename,$resize_image);

                // resize image for product and upload
                $resize_image = Image::make($image)->resize(180, 225, function ($constraint) {
                                                            $constraint->aspectRatio();
                                                        })->resizeCanvas(180, 225, "center", false, "#ffffff")->stream('webp', 80);
                Storage::disk('public')->put('product/cropped-'.$imagename,$resize_image);

            }

            $others_photo =trim(implode("|",$img_arr),"|");

        }else {
          $others_photo = null;
        }

        $last_ac = Product::orderby('id','desc')->select('id')->first();

        if (isset($last_ac)) {
            $code = website()->b_code.sprintf('%04d',$last_ac->id+1);
        }else {
            $code = website()->b_code.sprintf('%04d',1);
        }

        $product = new Product();
        $product->product_code = $code;
        $product->category_id = $request->category_id;
        $product->brand_id = $request->brand_id;
        $product->title = $request->title;
        $product->eng = $request->eng;
        $product->sku = $request->sku;
        $product->slug = str_slug($request->slug);

        $product->short_description = $request->short_description;
        $product->long_description = $request->long_description;
        $product->availability = $request->availability;
        // stock quantity: empty = not tracked; when tracked, availability follows it
        $product->stock = $request->filled('stock') ? (int) $request->stock : null;
        if ($product->stock !== null) {
            $product->availability = $product->stock > 0 ? 'In stock' : 'Out of stock';
        }
        if ($request->offer) {
            $product->offer = $request->offer;
        }else {
            $product->offer = 0;
        }

        if ($request->featured) {
            $product->featured = $request->featured;
        }else {
            $product->featured = 0;
        }

        if ($request->new) {
            $product->new = $request->new;
        }else {
            $product->new = 0;
        }

        if ($request->trending) {
            $product->trending = $request->trending;
        }else {
            $product->trending = 0;
        }

        if ($request->best_seller) {
            $product->best_seller = $request->best_seller;
        }else {
            $product->best_seller = 0;
        }

        $product->meta_description = $request->meta_description;
        $product->meta_keyword = $request->meta_keyword;
        $product->condition = $request->condition;
        $product->cover_photo = $cimagename;
        $product->others_photo = $others_photo;
        $product->user_id = Auth::user()->id;
        $product->save();

        $product = Product::where('product_code',$code)->orderBy('id','desc')->first();

        foreach (units() as $unit) {
            // return $unit;
            if ($request->input('unit_'.$unit->id)) {
                $value =trim(implode(",",$request->input('unit_'.$unit->id)),",");

                $punit = new ProductUnit();
                $punit->product_id = $product->id;
                $punit->unit_id = $unit->id;
                $punit->value = $value;
                $punit->save();
            }
        }

        Toastr::success('Product information has uploaded successfully.' ,'Success');
        return redirect()->route('admin.product_pricing',$product->id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function edit(Product $product)
    {
        $categorys = Category::where('parent_id',null)->orderBy('serial','asc')->get();
        $brands = Brand::select('id','name')->get();
        $title = "Product Update";
        return view('admin.product.edit',compact('product','brands','categorys','title'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Product $product)
    {
        $this->validate($request,[
            'category_id' => 'required',
            'title' => 'required|max:150',
            'eng' => 'nullable|max:200',
            'slug' => 'required|max:150',
            'availability' => 'required',
            'stock' => 'nullable|integer|min:0',
            'condition' => 'required',
            'cover_photo' => 'nullable|mimes:jpeg,webp,gif,png,jpg',
        ]);

        // for cover photo
        $cover_photo = $request->file('cover_photo');
        $slug = str_slug($request->slug);
        if (isset($cover_photo))
        {
            //make unique name for cover_photo
            $currentDate = Carbon::now()->toDateString();
            $cimagename = $slug.'-'.$currentDate.'-'.uniqid().'.webp';
            //check product dir is exists
            if (!Storage::disk('public')->exists('product'))
            {
                Storage::disk('public')->makeDirectory('product');
            }

            //delete old cover_photo
            if (Storage::disk('public')->exists('product/'.$product->cover_photo))
            {
               Storage::disk('public')->delete('product/'.$product->cover_photo);
            }

            if (Storage::disk('public')->exists('product/xxsmall-'.$product->cover_photo))
            {
               Storage::disk('public')->delete('product/xxsmall-'.$product->cover_photo);
            }

            if (Storage::disk('public')->exists('product/cropped-'.$product->cover_photo))
            {
               Storage::disk('public')->delete('product/cropped-'.$product->cover_photo);
            }

            // resize cover_photo for product and upload
            $resize_image = Image::make($cover_photo)->resize(560, 700, function ($constraint) {
                                                            $constraint->aspectRatio();
                                                        })->resizeCanvas(560, 700, "center", false, "#ffffff")->stream('webp', 80);
            Storage::disk('public')->put('product/'.$cimagename,$resize_image);

            // resize image for product and upload
            $resize_image = Image::make($cover_photo)->resize(255, 319, function ($constraint) {
                                                            $constraint->aspectRatio();
                                                        })->resizeCanvas(255, 319, "center", false, "#ffffff")->stream('webp', 80);
            Storage::disk('public')->put('product/xxsmall-'.$cimagename,$resize_image);

            // resize image for product and upload
            $resize_image = Image::make($cover_photo)->resize(180, 225, function ($constraint) {
                                                            $constraint->aspectRatio();
                                                        })->resizeCanvas(180, 225, "center", false, "#ffffff")->stream('webp', 80);
            Storage::disk('public')->put('product/cropped-'.$cimagename,$resize_image);

        } else {
            $cimagename = $product->cover_photo;
        }

        // others photo
        $images = $request->file('others_photo');
        if (isset($images))
        {
            $post_image = explode("|",$product->others_photo);
            foreach ($post_image as $key => $image) {
                //delete old image
                if (Storage::disk('public')->exists('product/'.$image))
                {
                   Storage::disk('public')->delete('product/'.$image);
                }

                if (Storage::disk('public')->exists('product/xxsmall-'.$image))
                {
                   Storage::disk('public')->delete('product/xxsmall-'.$image);
                }

                if (Storage::disk('public')->exists('product/cropped-'.$image))
                {
                   Storage::disk('public')->delete('product/cropped-'.$image);
                }
            }

            foreach ($images as $key => $image) {
                // make unique name for image
                $currentDate = Carbon::now()->toDateString();
                $imagename = $slug.'-'.$currentDate.'-'.uniqid().'.webp';
                $img_arr[$key] =$imagename;
                //check product dir is exists
                if (!Storage::disk('public')->exists('product'))
                {
                    Storage::disk('public')->makeDirectory('product');
                }

                // resize image for product and upload
                $resize_image = Image::make($image)->resize(560, 700, function ($constraint) {
                                                            $constraint->aspectRatio();
                                                        })->resizeCanvas(560, 700, "center", false, "#ffffff")->stream('webp', 80);
                Storage::disk('public')->put('product/'.$imagename,$resize_image);


                // resize image for product and upload
                $resize_image = Image::make($image)->resize(255, 319, function ($constraint) {
                                                            $constraint->aspectRatio();
                                                        })->resizeCanvas(255, 319, "center", false, "#ffffff")->stream('webp', 80);
                Storage::disk('public')->put('product/xxsmall-'.$imagename,$resize_image);

                // resize image for product and upload
                $resize_image = Image::make($image)->resize(180, 225, function ($constraint) {
                                                            $constraint->aspectRatio();
                                                        })->resizeCanvas(180, 225, "center", false, "#ffffff")->stream('webp', 80);
                Storage::disk('public')->put('product/cropped-'.$imagename,$resize_image);

            }

            $others_photo =trim(implode("|",$img_arr),"|");

        }else {
          $others_photo = $product->others_photo;
        }


        $product->category_id = $request->category_id;
        $product->brand_id = $request->brand_id;
        $product->title = $request->title;
        $product->eng = $request->eng;
        $product->sku = $request->sku;
        $product->slug = str_slug($request->slug);

        $product->short_description = $request->short_description;
        $product->long_description = $request->long_description;
        $product->availability = $request->availability;
        // stock quantity: empty = not tracked; when tracked, availability follows it
        $product->stock = $request->filled('stock') ? (int) $request->stock : null;
        if ($product->stock !== null) {
            $product->availability = $product->stock > 0 ? 'In stock' : 'Out of stock';
        }
        if ($request->offer) {
            $product->offer = $request->offer;
        }else {
            $product->offer = 0;
        }

        if ($request->featured) {
            $product->featured = $request->featured;
        }else {
            $product->featured = 0;
        }

        if ($request->new) {
            $product->new = $request->new;
        }else {
            $product->new = 0;
        }

        if ($request->trending) {
            $product->trending = $request->trending;
        }else {
            $product->trending = 0;
        }

        if ($request->best_seller) {
            $product->best_seller = $request->best_seller;
        }else {
            $product->best_seller = 0;
        }
        $product->meta_description = $request->meta_description;
        $product->meta_keyword = $request->meta_keyword;
        $product->condition = $request->condition;
        $product->cover_photo = $cimagename;
        $product->others_photo = $others_photo;
        $product->user_id = Auth::user()->id;
        $product->save();


        // -------delete old porduct unit----------
        ProductUnit::where('product_id',$product->id)->delete();
        foreach (units() as $unit) {
            // return $unit;
            if ($request->input('unit_'.$unit->id)) {
                $value =trim(implode(",",$request->input('unit_'.$unit->id)),",");

                $punit = new ProductUnit();
                $punit->product_id = $product->id;
                $punit->unit_id = $unit->id;
                $punit->value = $value;
                $punit->save();
            }
        }

        Toastr::success('Product information has updated successfully.' ,'Success');
        return redirect()->route('admin.product_pricing',$product->id);
    }

    public function product_pricing($id){
        $product = Product::find($id);
        $punits = ProductUnit::where('product_id',$product->id)->orderBy('id','asc')->get();
        $prices = ProductPrice::where('product_id',$product->id)->orderBy('id','asc')->get();
        $title = $product->title;
        return view('admin.product.pricing',compact('product','punits','title','prices'));
    }

    public function product_pricing_post(Request $request){
        $this->validate($request,[
            'product_id' => 'required',
            'status' => 'required',
        ]);
        // return $request;
        $product = Product::find($request->product_id);

        // Keep existing price rows (same id) and update them; delete only the rows removed from the form,
        // because cart codes and landing page packages point at these ids.
        $existing = ProductPrice::where('product_id',$product->id)->get()->keyBy('id');
        $keep_ids = array_values(array_filter(array_map('intval', (array) $request->pricing_id), function ($id) use ($existing) {
            return $id && $existing->has($id);
        }));
        $removed_ids = $existing->keys()->diff($keep_ids)->all();
        if ($removed_ids) {
            ProductPrice::whereIn('id',$removed_ids)->delete();
            LandingPagePackage::whereIn('product_price_id',$removed_ids)->delete();
        }

        $units = ProductUnit::where('product_id',$product->id)->orderBy('id','asc')->get();
        $seen_codes = [];

        foreach ((array) $request->pricing_id as $key => $pricing_id) {
            $code = null;
            $variant = null;
            $variant_code = null;
            $title = null;
            $title .= $product->title;
            $code .= $product->id;

            foreach ($units as $i => $unit) {
                $unit_no = $request->input('unit_'.$unit->id)[$key];
                if ($unit_no) {
                    $unit_name = pu_val($unit_no)->name;
                    $code .= $unit_no;

                    $title .= ', '.$unit_name;
                    $variant .= $unit->Unit->name.': '.$unit_name.'<br>';
                }

                $variant_code .= $unit_no.',';
            }

            $variant_code = trim($variant_code,',');


            // -----------pricing save----------
            $pricing_id = (int) $pricing_id;
            $price = in_array($pricing_id, $keep_ids) ? $existing->get($pricing_id) : null;

            // Same variant twice in the form: keep the first one only
            if (isset($seen_codes[$code])) {
                if ($price) {
                    $price->delete();
                    LandingPagePackage::where('product_price_id',$price->id)->delete();
                }
                continue;
            }
            $seen_codes[$code] = true;

            $is_new = !$price;
            if ($is_new) {
                $price = new ProductPrice();
                $price->product_id = $product->id;
            }
            $price->code = $code;
            $price->title = $title;
            $price->variant = $variant;
            $price->variant_code = $variant_code;
            $price->sale_price = $request->sale_price[$key];
            $price->old_price = $request->old_price[$key];
            $price->feature = $request->feature[$key];
            $price->save();

            // Only new variants are sent to the accounts software
            if ($is_new) {
                // -------for software api ----
                $category = Category::find($product->category_id);
                if($product->brand_id){
                    $brand = Brand::find($product->brand_id);
                    $brandname = $brand->name;
                } else {
                    $brandname = null;
                }
                $url = "https://accounts.rainbowgadget.com.bd/api/product-add";

                $data = [
                    "name" => $title,
                    "category" => $category->name,
                    "brand" => $brandname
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
            }
        }

        $product->free_delivery = $request->free_delivery ? 1 : 0;
        $product->advance = $request->advance;
        $product->status = $request->status;
        $product->save();

        Toastr::success('Product price has saved successfully.' ,'Success');
        return redirect()->back();
    }

    public function uploadImage(Request $request)
    {
        if ($request->hasFile('image')) {
            $file = $request->file('image');

            // ফাইলের একটি ইউনিক নাম তৈরি করা (WebP এক্সটেনশন দিয়ে)
            $filename = time() . '_' . uniqid() . '.webp';

            // Intervention Image দিয়ে ইমেজটিকে WebP-তে কনভার্ট করা এবং কোয়ালিটি ৮০% রাখা
            $img = Image::make($file)->encode('webp', 80);

            // ইমেজটিকে storage/app/public/editor ফোল্ডারে সেভ করা
            Storage::disk('public')->put('editor/' . $filename, $img);

            // ব্রাউজারে দেখানোর জন্য পাবলিক ইউআরএল (URL) পাঠানো
            return asset('storage/editor/' . $filename);
        }
    }

    public function deleteImage(Request $request)
    {
        $src = $request->src;

        // asset() ইউআরএল থেকে পাথের অংশটুকু আলাদা করা (যেমন: editor/filename.webp)
        $path = str_replace(asset('storage/'), '', $src);

        // স্টোরেজে ফাইলটি আছে কি না চেক করে ডিলিট করা
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
            return response()->json(['success' => 'ইমেজটি সফলভাবে মুছে ফেলা হয়েছে।']);
        }

        return response()->json(['error' => 'ফাইলটি খুঁজে পাওয়া যায়নি।'], 404);
    }
}
