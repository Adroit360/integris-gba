<?php

namespace App;

use App\ProductCollection;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use Uuids;
	public $incrementing = false;

	protected $guarded = [];

	protected $casts = [
		'meta' => 'array'
	];

	public function started() {
		return \Carbon\Carbon::now()->greaterThan($this->start_date);
	}

	public function expired() {
		return \Carbon\Carbon::now()->greaterThan($this->end_date);
	}

	public function orders(){
        return $this->hasMany(Order::class);
    }

	public function userOrder($bar_number){
        return $this->orders->where('bar_number', $bar_number)->first();
    }

    public function newCollection(array $models = [])
    {
        return new ProductCollection($models);
    }

	public function chambersOrder($post_id){
        return $this->orders->where('post_id', $post_id)->first();
    }

	public function userOrders($bar_number, $post_type = null, $status = null){
		$orders = $this->orders->where('bar_number', $bar_number);
		if ($post_type) $orders = $orders->whereIn('post_type', $post_type);
		if ($status || $status === 0) $orders = $orders->where('status', $status);
        return $orders;
    }

    public function regDues($b_num, $reg_id)
    {
        return $this->orders->where([
            'bar_number' => $b_num,
            'meta->region' => $reg_id
        ])->get();
    }

    public function confOption($b_num)
    {
        return ConfOption::where('product_id', $this->id)->where('bar_number', $b_num)->first();
    }

    public function subProducts()
    {
    	return $this->hasMany(SubProduct::class)->orderBy('name');
    }
}
