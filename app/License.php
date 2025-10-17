<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class License extends BaseModel
{
	use Uuids;
	public $incrementing = false;
	
	protected $guarded = ['status', 'serial_number'];
	
    public function user(){
        return $this->belongsTo(User::class);
    }

    public function transaction(){
        return $this->belongsTo(Transaction::class);
    }
}
