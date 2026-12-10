<?php

namespace App\Http\Controllers;

use App\Product;
use App\Category;
use App\Policy;
use App\Brand;
use App\LandingPage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SitemapController extends Controller
{
    // sitemap is rebuilt at most once per hour (cache key below)
    const CACHE_KEY = 'sitemap_xml';
    const CACHE_SECONDS = 3600;

    public function index()
    {
        $xml = Cache::remember(self::CACHE_KEY, self::CACHE_SECONDS, function () {
            return view('sitemap', ['urls' => $this->urls()])->render();
        });

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots()
    {
        $lines = [
            'User-agent: *',
            'Disallow:',
            '',
            'Sitemap: ' . route('sitemap'),
        ];

        return response(implode("\n", $lines) . "\n", 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    /**
     * Every public URL of the store, as arrays of loc/lastmod/changefreq/priority/image.
     */
    protected function urls()
    {
        $urls = [];

        $latestProduct = Product::where('status', 'Active')->max('updated_at');
        $now = Carbon::now();

        // static pages
        $urls[] = $this->url(route('home'), $latestProduct ?: $now, 'daily', '1.0');
        $urls[] = $this->url(route('all_brand'), $now, 'weekly', '0.6');
        $urls[] = $this->url(route('video_gallery'), $now, 'weekly', '0.5');
        $urls[] = $this->url(route('contact'), $now, 'yearly', '0.4');
        $urls[] = $this->url(route('track_order'), $now, 'yearly', '0.3');

        // product type listing pages (see HomeController@product_type)
        $types = ['all-product', 'feature-product', 'new-product', 'best-seller-product', 'trending-product', 'offer-product'];
        foreach ($types as $type) {
            $urls[] = $this->url(route('product_type', $type), $latestProduct ?: $now, 'daily', '0.7');
        }

        foreach (Category::select('slug', 'updated_at')->orderBy('serial')->get() as $category) {
            $urls[] = $this->url(route('category', $category->slug), $category->updated_at, 'weekly', '0.8');
        }

        foreach (Brand::select('slug', 'updated_at')->orderBy('serial')->get() as $brand) {
            $urls[] = $this->url(route('brand', $brand->slug), $brand->updated_at, 'weekly', '0.6');
        }

        $products = Product::select('slug', 'title', 'cover_photo', 'updated_at')
            ->where('status', 'Active')
            ->latest('updated_at')
            ->get();
        foreach ($products as $product) {
            $image = $product->cover_photo
                ? Storage::disk('public')->url('product/' . $product->cover_photo)
                : null;
            $urls[] = $this->url(route('product_details', $product->slug), $product->updated_at, 'weekly', '0.9', $image, $product->title);
        }

        foreach (LandingPage::select('slug', 'updated_at')->where('status', 'Active')->get() as $page) {
            $urls[] = $this->url(route('landing.show', $page->slug), $page->updated_at, 'weekly', '0.7');
        }

        foreach (Policy::select('slug', 'updated_at')->get() as $policy) {
            $urls[] = $this->url(route('policy', $policy->slug), $policy->updated_at, 'yearly', '0.3');
        }

        return $urls;
    }

    protected function url($loc, $lastmod, $changefreq, $priority, $image = null, $imageTitle = null)
    {
        $lastmod = $lastmod ? Carbon::parse($lastmod) : Carbon::now();

        return [
            'loc' => $loc,
            'lastmod' => $lastmod->tz('UTC')->toAtomString(),
            'changefreq' => $changefreq,
            'priority' => $priority,
            'image' => $image,
            'image_title' => $imageTitle,
        ];
    }

    /**
     * Call after product/category/brand/policy/landing page changes to rebuild immediately.
     */
    public static function clearCache()
    {
        Cache::forget(self::CACHE_KEY);
    }
}
