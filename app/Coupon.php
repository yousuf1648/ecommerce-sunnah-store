<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    public function Product()
    {
        return $this->belongsTo('App\Product');
    }
}
