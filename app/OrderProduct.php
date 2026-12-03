<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OrderProduct extends Model
{
    public function Size()
    {
        return $this->belongsTo('App\Size');
    }

    public function Colour()
    {
        return $this->belongsTo('App\Colour');
    }

    public function Product()
    {
        return $this->belongsTo('App\Product');
    }

}
