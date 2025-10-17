<?php

namespace App;

use Illuminate\Support\Facades\URL;
use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    protected $guarded = [];

    // public function getPhotoAttribute( $value ) {
    // 	return URL::asset('shopimgs/'.$value);
    // }
}
