<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tour extends Model
{
	use SoftDeletes;
    protected $guarded = [];
	protected $dates = ['deleted_at'];
}
