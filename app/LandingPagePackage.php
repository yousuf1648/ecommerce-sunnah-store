<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LandingPagePackage extends Model
{
    protected $guarded = ['id'];

    public function price()
    {
        return $this->belongsTo('App\ProductPrice', 'product_price_id');
    }
}
