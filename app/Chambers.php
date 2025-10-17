<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Chambers extends BaseModel
{
    use Uuids;
	public $incrementing = false;
	protected $guarded = ['status'];
}
