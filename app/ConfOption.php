<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ConfOption extends Model
{
    protected $guarded = [];
    protected $casts = [
    	'meta' => 'array',
    ];
}
