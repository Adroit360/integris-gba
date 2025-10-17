<?php

namespace App;

use App\Uuids;
use Illuminate\Database\Eloquent\Model;

class FlightBooking extends Model
{
    use Uuids;
	public $incrementing = false;
    protected $guarded = [];

    public function order(){
        return $this->hasOne(Order::class, 'post_id', 'id');
    }
}
