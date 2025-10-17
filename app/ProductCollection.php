<?php

namespace App;

use Illuminate\Database\Eloquent\Collection;

class ProductCollection extends Collection
{
    public function getPaid($user)
    {
        return $this->filter(function($product) use($user) {
            $order = $product->userOrder($user->bar_number);
            return $order ? $order->status == 1 : null;
        });
    }
}
