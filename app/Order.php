<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public function Coupon()
    {
        return $this->belongsTo('App\Coupon','coupon','coupon_code');
    }
}
