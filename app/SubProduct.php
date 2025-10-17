<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubProduct extends Model
{
    use Uuids, SoftDeletes;
	public $incrementing = false;

	protected $dates = ['deleted_at'];

	protected $guarded = [];
}
