<?php

namespace App\Http\Controllers\Admin;

use App\LandingPage;
use App\LandingPageImage;
use App\LandingPagePackage;
use App\LandingPageRelated;
use App\Product;
use App\ProductPrice;
use App\Video;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use App\Http\Controllers\Controller;

class LandingPageController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Landing Pages';
        $search = trim((string) $request->search);
        $status = in_array($request->status, ['Active', 'Inactive']) ? $request->status : '';

        $query = LandingPage::with('Product')->withCount('orders')->orderBy('id', 'desc');
        if ($search !== '') {
            $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $search) . '%';
            $query->where(function ($q) use ($like) {
                $q->where('slug', 'like', $like)
                  ->orWhere('headline', 'like', $like)
                  ->orWhereHas('Product', function ($p) use ($like) {
                      $p->where('title', 'like', $like)->orWhere('product_code', 'like', $like);
                  });
            });
        }
        if ($status) {
            $query->where('status', $status);
        }

        $pages = $query->paginate(30)->appends(['search' => $search, 'status' => $status]);
        return view('admin.landing.index', compact('title', 'pages', 'search', 'status'));
    }

    public function edit(Product $product)
    {
        $page = LandingPage::where('product_id', $product->id)->first();
        $prices = ProductPrice::where('product_id', $product->id)->orderBy('id', 'asc')->get();
        $products = Product::where('id', '!=', $product->id)
            ->where('status', 'Active')
            ->orderBy('title', 'asc')
            ->get(['id', 'title']);

        $selectedPackages = [];
        $selectedRelated = [];
        if ($page) {
            $selectedPackages = $page->packages->keyBy('product_price_id');
            $selectedRelated = $page->relatedLinks->pluck('product_id')->all();
        }

        $title = 'Landing Page: ' . $product->title;
        return view('admin.landing.form', compact('title', 'product', 'page', 'prices', 'products', 'selectedPackages', 'selectedRelated'));
    }

    public function save(Request $request, Product $product)
    {
        $page = LandingPage::where('product_id', $product->id)->first();

        // only rows ticked in "Use" are packages
        $request->merge(['packages' => array_filter((array) $request->packages, function ($row) {
            return !empty($row['use']);
        })]);

        $this->validate($request, [
            'slug' => 'required|max:150|unique:landing_pages,slug' . ($page ? ',' . $page->id : ''),
            'headline' => 'required|max:255',
            'subheadline' => 'nullable|max:500',
            'banner_text' => 'nullable|max:255',
            'video_url' => 'nullable|max:500',
            'button_text' => 'nullable|max:100',
            'shipping_note' => 'nullable|max:255',
            'hero_image' => 'nullable|mimes:jpeg,jpg,png,gif,webp|max:5120',
            'gallery_images.*' => 'nullable|mimes:jpeg,jpg,png,gif,webp|max:5120',
            'review_images.*' => 'nullable|mimes:jpeg,jpg,png,gif,webp|max:5120',
            'packages' => 'required|array|min:1',
        ], [
            'packages.required' => 'কমপক্ষে একটি প্যাকেজ (প্রাইস) সিলেক্ট করুন।',
        ]);

        $videoId = null;
        if ($request->filled('video_url')) {
            $videoId = Video::extractYoutubeId($request->video_url);
            if (!$videoId) {
                Toastr::error('Please enter a valid YouTube video URL.', 'Invalid URL');
                return redirect()->back()->withInput();
            }
        }

        $slug = str_slug($request->slug);
        if ($slug === '') {
            Toastr::error('Slug must contain letters or numbers.', 'Invalid slug');
            return redirect()->back()->withInput();
        }
        if (LandingPage::where('slug', $slug)->where('id', '!=', $page ? $page->id : 0)->exists()) {
            Toastr::error('This slug is already used.', 'Duplicate');
            return redirect()->back()->withInput();
        }

        // Only prices of this product may be used as packages.
        $validPriceIds = ProductPrice::where('product_id', $product->id)->pluck('id')->all();
        $packageIds = array_values(array_intersect(array_keys($request->packages), $validPriceIds));
        if (!count($packageIds)) {
            Toastr::error('Select at least one package of this product.', 'Error');
            return redirect()->back()->withInput();
        }

        DB::transaction(function () use ($request, $product, &$page, $slug, $videoId, $packageIds) {
            if (!$page) {
                $page = new LandingPage();
                $page->product_id = $product->id;
            }
            $page->slug = $slug;
            $page->banner_text = $request->banner_text;
            $page->headline = $request->headline;
            $page->subheadline = $request->subheadline;
            $page->video_url = $request->video_url;
            $page->video_id = $videoId;
            $page->first_media = $request->first_media === 'video' ? 'video' : 'image';
            $page->description = $request->description;
            $page->features = $request->features;
            $page->benefits = $request->benefits;
            $page->button_text = $request->button_text ?: 'অর্ডার করতে চাই';
            $page->shipping_note = $request->shipping_note;
            $page->show_related = $request->has('show_related') ? 1 : 0;
            $page->status = $request->status === 'Inactive' ? 'Inactive' : 'Active';

            if ($request->hasFile('hero_image')) {
                $this->deleteFile($page->hero_image);
                $page->hero_image = $this->storeImage($request->file('hero_image'), $slug, 900);
            }
            $page->save();

            // packages
            $keep = [];
            foreach ($packageIds as $priceId) {
                $row = $request->packages[$priceId];
                $pkg = LandingPagePackage::firstOrNew([
                    'landing_page_id' => $page->id,
                    'product_price_id' => $priceId,
                ]);
                $pkg->label = isset($row['label']) ? $row['label'] : null;
                $pkg->badge = isset($row['badge']) ? $row['badge'] : null;
                $pkg->serial = isset($row['serial']) ? (int) $row['serial'] : 0;
                $pkg->save();
                $keep[] = $pkg->id;
            }
            LandingPagePackage::where('landing_page_id', $page->id)->whereNotIn('id', $keep)->delete();

            // related products
            $validRelated = Product::whereIn('id', (array) $request->related)->where('id', '!=', $product->id)->pluck('id')->all();
            LandingPageRelated::where('landing_page_id', $page->id)->delete();
            foreach ($validRelated as $i => $pid) {
                LandingPageRelated::create([
                    'landing_page_id' => $page->id,
                    'product_id' => $pid,
                    'serial' => $i,
                ]);
            }

            // gallery & review screenshots
            foreach ((array) $request->file('gallery_images') as $file) {
                LandingPageImage::create([
                    'landing_page_id' => $page->id,
                    'type' => 'gallery',
                    'path' => $this->storeImage($file, $slug, 900),
                ]);
            }
            foreach ((array) $request->file('review_images') as $file) {
                LandingPageImage::create([
                    'landing_page_id' => $page->id,
                    'type' => 'review',
                    'path' => $this->storeImage($file, $slug, 700),
                ]);
            }
        });

        Toastr::success('Landing page saved', 'Success');
        return redirect()->route('admin.landing.edit', $product->id);
    }

    public function destroyImage($id)
    {
        $img = LandingPageImage::findOrFail($id);
        $this->deleteFile($img->path);
        $img->delete();
        Toastr::success('Image deleted', 'Success');
        return redirect()->back();
    }

    public function destroy($id)
    {
        $page = LandingPage::findOrFail($id);
        foreach ($page->images as $img) {
            $this->deleteFile($img->path);
        }
        $this->deleteFile($page->hero_image);
        LandingPageImage::where('landing_page_id', $page->id)->delete();
        LandingPagePackage::where('landing_page_id', $page->id)->delete();
        LandingPageRelated::where('landing_page_id', $page->id)->delete();
        $page->delete();

        Toastr::success('Landing page deleted', 'Success');
        return redirect()->route('admin.landing.index');
    }

    private function storeImage($file, $slug, $width)
    {
        if (!Storage::disk('public')->exists('landing')) {
            Storage::disk('public')->makeDirectory('landing');
        }
        // every upload is converted to WebP (smaller, faster page load)
        $name = $slug . '-' . uniqid() . '.webp';
        $img = Image::make($file)->orientate()->resize($width, null, function ($c) {
            $c->aspectRatio();
            $c->upsize();
        })->encode('webp', 85)->getEncoded();
        Storage::disk('public')->put('landing/' . $name, $img);
        return $name;
    }

    private function deleteFile($name)
    {
        if ($name && Storage::disk('public')->exists('landing/' . $name)) {
            Storage::disk('public')->delete('landing/' . $name);
        }
    }
}
