<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LandingPage extends Model
{
    protected $guarded = ['id'];

    public function Product()
    {
        return $this->belongsTo('App\Product');
    }

    public function images()
    {
        return $this->hasMany('App\LandingPageImage')->orderBy('serial')->orderBy('id');
    }

    public function galleryImages()
    {
        return $this->images()->where('type', 'gallery');
    }

    public function reviewImages()
    {
        return $this->images()->where('type', 'review');
    }

    public function orders()
    {
        return $this->hasMany('App\Order', 'landing_page_id');
    }

    public function packages()
    {
        return $this->hasMany('App\LandingPagePackage')->orderBy('serial')->orderBy('id');
    }

    public function relatedLinks()
    {
        return $this->hasMany('App\LandingPageRelated')->orderBy('serial')->orderBy('id');
    }

    /** Split a one-point-per-line text column into an array. */
    public static function lines($text)
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $text))));
    }
}
