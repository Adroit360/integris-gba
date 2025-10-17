<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Pupil extends BaseModel
{
	use Uuids;
	public $incrementing = false;
	protected $guarded = ['status', 'submitted', 'approved', 'notified', 'completed'];
	
    public function user(){
        return $this->belongsTo(User::class);
    }	

    public function master(){
        return $this->hasOne(WhiteList::class, 'bar_number', 's_bar_number');
    }

    public function transaction(){
        return $this->belongsTo(Transaction::class);
    }

    public function completed()
    {
        return Order::where(['post_id' => $this->id, 'status' => 1])->first();
    }
}
