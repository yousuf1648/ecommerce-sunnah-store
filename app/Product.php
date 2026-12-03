<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{

    public function Brand()
    {
        return $this->belongsTo('App\Brand');
    }

    public function Category()
    {
        return $this->belongsTo('App\Category');
    }
    public function User()
    {
        return $this->belongsTo('App\User');
    }
}
