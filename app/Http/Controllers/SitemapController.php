<?php

namespace App\Http\Controllers;

use App\Product;
use App\Category;
use App\Policy;
use App\Brand;
use Illuminate\Http\Request;

class SitemapController extends Controller
{
    public function index($value='')

    {
        $categorys = Category::select('slug','updated_at')->latest()->get();
        $products = Product::select('slug','updated_at')->latest()->get();
        $policys = Policy::select('slug','updated_at')->latest()->get();
        $brands = Brand::select('slug','updated_at')->latest()->get();

        return response()->view('sitemap', [

            'categorys' => $categorys,
            'products' => $products,
            'brands' => $brands,
            'policys' => $policys

        ])->header('Content-Type', 'text/xml');

    }
}
