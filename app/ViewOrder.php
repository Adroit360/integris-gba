<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ViewOrder extends Model
{
	// protected $dates = ['date_paid'];

    public function getDatePaidAttribute( $value ) {
    	return theDate($value);
    }

    public function getAmountAttribute( $value ) {
    	return $this->order->orderTotal();
    }

    // public function getTransactionAttribute( $value ) {
    // 	return $this->order->orderItemNames();
    // }

    public function getRegionAttribute($value)
    {
        return $this->post_type == 'Shop' ? '' : $value;
    }


    public function order(){
        return $this->belongsTo(Order::class, 'uuid', 'id');
    }

    public function getPostTypeAttribute( $value ) {
    	return ucfirst($value);
    }

    public function scopeProduct($query, $product_id)
    {
        return $query->where('product_id', $product_id);
    }
}
