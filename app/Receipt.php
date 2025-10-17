<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    use Uuids;
	public $incrementing = false;
    protected $guarded = [];
}
