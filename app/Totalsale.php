<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Totalsale extends Model
{
    public function Product()
    {
        return $this->belongsTo('App\Product');
    }

}
