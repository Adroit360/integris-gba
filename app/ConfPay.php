<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ConfPay extends Model
{
    use Uuids;
	public $incrementing = false;
	
	protected $guarded = ['status'];

	public function user(){
        return $this->belongsTo(User::class);
    }

	public function conference(){
        return $this->belongsTo(Conference::class);
    }
}