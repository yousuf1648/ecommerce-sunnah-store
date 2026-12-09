<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LandingPageRelated extends Model
{
    protected $table = 'landing_page_related';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function Product()
    {
        return $this->belongsTo('App\Product');
    }
}
