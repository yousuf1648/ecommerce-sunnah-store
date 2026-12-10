<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);

        // rebuild sitemap.xml as soon as any public content changes
        $models = [\App\Product::class, \App\Category::class, \App\Brand::class, \App\Policy::class, \App\LandingPage::class];
        foreach ($models as $model) {
            $model::saved(function () { \App\Http\Controllers\SitemapController::clearCache(); });
            $model::deleted(function () { \App\Http\Controllers\SitemapController::clearCache(); });
        }
    }
}
