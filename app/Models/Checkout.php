<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Checkout extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    public function item(){
        return $this->belongsTo(Item::class, 'item_id')->withDefault();
    }

    public function requestDetails(){
        return $this->belongsTo(Request::class, 'request_id')->withDefault();
    }
}
