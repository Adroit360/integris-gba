<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Conference extends Model
{
    use Uuids;
	public $incrementing = false;
    public function scopeCurrent($query)
    {
        return $query->where('confirmed', 1)->orderBy('created_at', 'DESC')->first();
    }
    public function scopeCurrentPay($query)
    {
        return $query->current()->conf_pays->first();
    }
    public function conf_pays(){
        return $this->hasMany(ConfPay::class);
    }
}