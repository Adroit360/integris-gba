<?php

namespace App\Http\Controllers;

use App\Shop;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        $products = Shop::all();
        // return view('shop.new.index', compact('products'));
        return view('shop.index', compact('products'));
    }

    public function cart()
    {
        return view('shop.mycart');
        return view('shop.cart');
    }

    public function addToCart($id)
    {
        $product = Shop::find($id);
        if(!$product) {
            abort(404);
        }
        $cart = session()->get('cart');
        
        // if cart is empty then this the first product
        if(!$cart) {
            $cart = [
                $id => [
                    "item" => $product->item,
                    "qty" => 1,
                    "price" => $product->price,
                    "photo" => $product->photo
                ]
            ];

            session()->put('cart', $cart);
            $htmlCart = view('shop.header_cart')->render();
            return response()->json(['msg' => 'Product added to cart successfully!', 'data' => $htmlCart]);
            //return redirect()->back()->with('success', 'Product added to cart successfully!');
        }

        // if cart not empty then check if this product exist then increment qty
        if(isset($cart[$id])) {
            $cart[$id]['qty']++;
            session()->put('cart', $cart);
            $htmlCart = view('shop.header_cart')->render();
            return response()->json(['msg' => 'Product added to cart successfully!', 'data' => $htmlCart]);
            //return redirect()->back()->with('success', 'Product added to cart successfully!');

        }

        // if item not exist in cart then add to cart with qty = 1
        $cart[$id] = [
            "item" => $product->item,
            "qty" => 1,
            "price" => $product->price,
            "photo" => $product->photo
        ];

        session()->put('cart', $cart);
        $htmlCart = view('shop.header_cart')->render();
        return response()->json(['msg' => 'Product added to cart successfully!', 'data' => $htmlCart]);
        //return redirect()->back()->with('success', 'Product added to cart successfully!');
    }

    public function update(Request $request)
    {
        if($request->id and $request->qty)
        {
            $cart = session()->get('cart');
            $cart[$request->id]["qty"] = $request->qty;
            session()->put('cart', $cart);
            $subTotal = $cart[$request->id]['qty'] * $cart[$request->id]['price'];
            $total = $this->getCartTotal();
            $htmlCart = view('shop.header_cart')->render();
            return response()->json(['msg' => 'Cart updated successfully', 'data' => $htmlCart, 'total' => $total, 'subTotal' => $subTotal]);

            //session()->flash('success', 'Cart updated successfully');
        }
    }

    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }

            $total = $this->getCartTotal();
            $htmlCart = view('shop.header_cart')->render();
            return response()->json(['msg' => 'Product removed successfully', 'data' => $htmlCart, 'total' => $total]);
            //session()->flash('success', 'Product removed successfully');
        }
    }

    private function getCartTotal()
    {
        $total = 0;
        $cart = session()->get('cart');
        foreach($cart as $id => $details) {
            $total += $details['price'] * $details['qty'];
        }
        return number_format($total, 2);
    }

    public function submit(Request $request)
    {
        $cart = session()->get('cart');
        foreach ($cart as $k => $c) {
            $cart[$k]['amount'] = $c['qty'] * $c['price'];
        }
        $order = new \App\Order;
        $order->desc = ['orders' => array_values($cart)];
        $order->post_type = 'shop';
        $order->product_id = '563139f0-2d79-11ea-95fc-51dc1e3506bd';
        $order->bar_number = request()->user()->bar_number;
        $order->save();
        $request->session()->forget('cart');
        return redirect()->action('OrderController@show', $order)->with('status', 'Proceed to make payment.');
    }
}
