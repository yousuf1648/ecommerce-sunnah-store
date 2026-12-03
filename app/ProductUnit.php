<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductUnit extends Model
{
    public function Unit()
    {
        return $this->belongsTo('App\Unit');
    }
}
