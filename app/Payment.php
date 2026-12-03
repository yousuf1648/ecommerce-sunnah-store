<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    public function User()
    {
        return $this->belongsTo('App\User');
    }

    public function Employee()
    {
        return $this->belongsTo('App\User','employee_id','id');
    }
}
