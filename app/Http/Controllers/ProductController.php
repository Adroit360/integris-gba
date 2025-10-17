<?php

namespace App\Http\Controllers;

use Auth;
use App\Order;
use App\Product;
use App\ConfOption;
use App\FlightBooking;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use Spatie\Dropbox\Client as DBoxClient;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'has_profile']);
    }

    public function index()
    {
        //
    }

    public function regDues(Product $product)
    {
        $user = request()->user();
        $bar_number = $user->bar_number;
        return view('products.regdues', compact('product', 'user'));
    }

    public function conFiles(Product $product)
    {
        $dbox = $this->dboxConfig();
        $confiles = $dbox->listFolder($product->meta['resources'])['entries'];
        return view('products.confiles', compact('product', 'confiles', 'dbox'));
    }

    // public function dboxdown(Request $request)
    // {
    //     $dfile = $this->dboxConfig()->getTemporaryLink($request->file);
    //     return response()->download($dfile, $request->name );
    // }

    public function dboxConfig($value='')
    {
        $dbox_auth = '66-G9DIyotAAAAAAAAAADiiuVKitVdms107EizVa--DeT3UHo_K5SdhFQsySUDfg';
        $user = request()->user();
        return $dbox = new DBoxClient(env('DROPBOX_AUTH', $dbox_auth));
    }

    public function sub(Product $product)
    {
        $user = request()->user();
        $hotels = $product->subProducts;
        $paid_hotel = false;
        foreach ($hotels as $hotel) {
            if (Order::where('post_id', $hotel->id)->where('bar_number', $user->bar_number)->where('status', 1)->first()) {
                $hotels = null;
                $hotels[] = $hotel; $paid_hotel = 1;
            }
        }
        return view('products.sub', compact('product', 'user', 'hotels', 'paid_hotel'));
    }

    public function show(Product $product)
    {
        $rdues = $product->meta['regions'];
        $user = request()->user();
        return view('products.show', compact('rdues', 'product', 'user'));
    }

    public function coptions(Product $product)
    {
        $user = request()->user();
        $menu = ConfOption::whereProductIdAndBarNumber($product->id, $user->bar_number)->first();
        return view('products.c_option', compact('menu', 'product'));
    }

    public function flight(Product $product)
    {
        $user = request()->user();
        $flight = $user->getFlight($product->id);
        if ($flight->status) return redirect()->back()->with('error', 'You have already paid for your flight.');
        return view('products.cflight', compact('flight', 'product', 'user'));
    }

    public function flightUpdate(Request $request, Product $product)
    {
        $user = request()->user();
        $flight = FlightBooking::updateOrCreate(
            [
                'bar_number' => $user->bar_number,
                'product_id' => $product->id
            ], $request->except(['_token', '_method'])
        );

        $order = Order::updateOrCreate([
            'bar_number' => $user->bar_number,
            'product_id' => $product->id,
            'post_type' => 'flight',
            'post_id' => $flight->id,
        ], [
            'year' => 2021,
            'amount' => 1200,
        ]);

        return redirect()->action('OrderController@show', $order)->with('success', 'Flight Preference Selected. Proceed to make Payment');
    }

    public function coptionsUpdate(Request $request, Product $product)
    {
        $user = request()->user();
        ConfOption::updateOrCreate(
            [
                'bar_number' => $user->bar_number,
                'product_id' => $product->id
            ],['meta' => $request->except(['_token', '_method'])]
        );
        return redirect()->action('ConferenceController@index', $product->id)->with('success', 'Preferences Updated Successfully');
    }
}
