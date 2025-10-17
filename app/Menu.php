<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use Uuids;
	public $incrementing = false;
    protected $guarded = [];
}