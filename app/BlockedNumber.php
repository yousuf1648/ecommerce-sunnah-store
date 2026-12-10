<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BlockedNumber extends Model
{
    protected $guarded = ['id'];

    public function blocker()
    {
        return $this->belongsTo('App\User', 'blocked_by');
    }
}
