<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ViewShop extends Model
{
    public function getItemsAttribute($items)
    {
        $orders = json_decode($items, true)['orders'];
        $text = '';
        if ($orders) {
	        foreach ($orders as $order) {
	        	$text .= "$order[item] ($order[qty]), ";
	        }
        }
        return $text;
    }

    public function getAmountAttribute( $value ) {
    	return $this->order->orderTotal();
    }

    public function order(){
        return $this->belongsTo(Order::class, 'uuid', 'id');
    }
}
