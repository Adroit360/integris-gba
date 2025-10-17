<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Dues extends BaseModel
{
    use Uuids;
	public $incrementing = false;
	
	protected $guarded = [];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function transaction(){
        return $this->belongsTo(Transaction::class);
    }
}
