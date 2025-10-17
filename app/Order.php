<?php

namespace App;

use App\Pupil;
use Webpatser\Uuid\Uuid;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    // use Uuids;
	public $incrementing = false;

	protected $guarded = ['status'];

    protected $casts = [
        'desc'  =>  'array',
        'meta'  => 'array'
    ];

	public function product(){
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
    	return $this->belongsTo(User::class, 'bar_number', 'bar_number');
    }

    public function eReceipt()
    {
        return $this->hasOne(eReceipt::class);
    }

    public function orderTotal()
    {
        $sub_orders = $this->desc['orders'] ?? [];
        return $this->amount + array_sum(array_column($sub_orders, 'amount'));
    }

    public function orderItemNames()
    {
        $sub_orders = $this->desc['orders'] ?? [];
        $sub_names = '';
        foreach ($sub_orders as $sub_order) {
            $sub_names .= "; \r\n" . $sub_order['item'];
        }
        return $this->product->name . $sub_names;
    }

    protected static function boot()
    {
        parent::boot();

        Order::creating(function ($order) {
            $order->{$order->getKeyName()} = Uuid::generate()->string;
            $order->charges = (float) getAdminSetting('transactions', 'charges');
        });

        Order::updated(function ($order) {
            if ($order->post_type == 'pupilage' && $order->status == 1 && $order->cert_number) {
                Pupil::find($order->post_id)->update([
                    'cert_number' => $order->cert_number
                ]);
            }
        });

        Order::created(function ($order) {
            makeEReceipt($order->id);
        });
    }
}
