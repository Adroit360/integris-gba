<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    protected $guarded = [];

    public function dues($product)
    {
    	return Product::find($product)->meta['regions'][$this->id] ?? null;
    }
}
