<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ViewEChambers extends Model
{
    protected $casts = [
    	'members' => 'array',
    	'juniors' => 'array',
    	'pupils' => 'array'
    ];

    // public function getMembersAttribute($value)
    // {
    //     return $value;
    // }

    public function expired()
    {
    	$exp_date = new Carbon($this->exp_date);
    	return $exp_date->lessThanOrEqualTo(now());
    }
}
