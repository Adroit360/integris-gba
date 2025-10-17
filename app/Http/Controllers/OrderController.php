<?php

namespace App\Http\Controllers;

use Auth;
use App\Order;
use App\Pupil;
use App\Product;
use App\eChambers;
use App\SubProduct;
use App\FlightBooking;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'has_profile']);
    }

    public function index()
    {
        $orders = Auth::user()->orders;
        return view('orders.index', compact('orders'));
    }

    public function store(Request $request)
    {
        $user = request()->user();
        $p_type = $request->post_type;

        if (inBlackList($user->bar_number) && $p_type == 'license')
            return goHome('error', 'Sorry, you cannot perform this action at this time. Please contact the General Legal Council');

        if (!whichChambers($user->bar_number) && !in_array($p_type, chambersBeforeOrder())) {
            return redirect()->back()->with('info', 'You must belong to a Chambers / Legal Department in order to perform this action.');
        }

        if (!inGoodStanding() && in_array($p_type, ['conference', 'hotel'])) {
            return redirect()->back()->with('info', 'You must be in Good Standing to proceed.');
        }

        $p_region = $user->primaryRegion();

        $product = Product::find($request->product_id);
        if (in_array($p_type, ['dues', 'chambers', 'conference', 'license', 'regdues', 'hotel'])) {
            $this->$p_type($request);
        }

        $request->merge(['bar_number' => $user->bar_number, 'year' => $product->year ]);

        $order = Order::updateOrCreate([
            'post_type'  => $request->post_type,
            'post_id'  => $request->post_id ?? null,
            'product_id' => $request->product_id,
            'bar_number' => $user->bar_number,
            'meta'  => is_null($request->meta) ? null : json_encode($request->meta)
        ], $request->except('status', 'region'));

        $order_msg = $this->freeOrder($order) ? 'Order Successful.' : 'Proceed to make payment.';
        return redirect()->action('OrderController@show', $order)->with('status', $order_msg);
    }

    public function show(Order $order)
    {
        $user = request()->user();
        $p_region = $user->primaryRegion();
        $sub_orders = $order->desc['orders'] ?? [];
        $total = $this->orderTotal($order);
        if ($this->freeOrder($order)) {
            return view('orders.show', compact('order', 'user', 'sub_orders', 'total'))->with('success', 'Order Successful');
        } else {
            return view('orders.show', compact('order', 'user', 'sub_orders', 'total'));
        }
    }

    public function update(Request $request, Order $order)
    {
        //
    }

    public function manual(Order $order)
    {
        $order->update(['initiated' => 1]);
        return goHome('info', "Kindly Proceed to make manual Payment at the GhBar Secretariat. Thank You");
    }

    public function pay(Order $order)
    {
        $order->update(['initiated' => 1]);

        if ($order->post_type == 'hotel') {
            $sub = SubProduct::find($order->post_id);
            if (!isHotelAvailable($order->post_id)) {
                return goHome('error', 'Sorry we have run out of stock. Make a different request');
            }
        }

        if ($order->post_type == 'flight') {
            if (!canBookFlight($order->post_id)) {
                return goHome('error', 'Sorry. Some or all flight schedules not available');
            }
        }

        if ($order->url) return $this->verifyPay($order, '', 'order Registration');
        $plus_charges = 1 + ($order->charges/100);
        $order_total = $this->orderTotal($order) * $plus_charges;
        $order->update([
            'url' => $this->makePayment($order->id, $order_total, '&type=orders', $order->product->name . ' - ' . $order->bar_number)
        ]);
        return redirect($order->url);
    }

    public function payback(Request $request)
    {
        $order = Order::find($request->post_id);
        $back_action = $order->post_type . 'Back';
        // if order->post_type requires a backorder.
        if (in_array($order->post_type, backOrders())) $this->$back_action($order);
        if ($order->status && in_array($order->post_type, certOrders())) $this->getCert($order);
        return redirect()->action('OrderController@show', $order)->with('status', 'Thank you. Payment Successful');
    }

    public function regdues($request)
    {
        $product = Product::find($request->product_id);
        $amount = $product->meta['regional'][$request->region];
        return $request->merge([
            'amount' => $amount,
            'meta' => [
                'region' => $request->region
            ]
        ])->except('region');
    }

    public function hotel($request)
    {
        return $request->merge([
            'amount' => SubProduct::find($request->post_id)->amount,
        ]);
    }

    public function dues($request)
    {
        $product = Product::find($request->product_id);
        $year = request()->user()->doc()->diffInYears($product->start_date);

        if ($year <= 4) {
            $amount = $product->meta['national']['dues_one'];
        } elseif ($year <= 9) {
            $amount = $product->meta['national']['dues_two'];
        } else {
            $amount = $product->meta['national']['dues_three'];
        }
        return $request->merge([
            'amount' => $amount ?? 0.00,
        ]);
    }

    public function chambers($request)
    {
        $ch = eChambers::find($request->post_id);
        $sub_type = $ch->exp_date ? 'renewal' : 'application';

        $request->merge([
            'amount'    =>  Product::find($request->product_id)->meta[$sub_type],
            'sub_type'  =>  $sub_type,
            'post_id'   =>  $request->post_id,
        ]);

        if ($ch->renewal == 0 && $ch->add_amount > 0) {
            $request->merge([
                'desc' => [
                    'orders' => [
                        [
                            'item' => 'Additional Charges',
                            'amount' => $ch->add_amount
                        ],
                    ]
                ],
            ]);
        }
        return $request;
    }

    public function conference($request)
    {
        $exempted = request()->user()->confExempt();
        return $request->merge([
            'amount' => $exempted ? 0.00 : confAmount(null, Product::find($request->product_id)),
            'notes' => $exempted ? 'Conference Exempt' : ''
        ]);
    }

    public function license($request)
    {
        return $request->merge([
            'amount' => Product::find($request->product_id)->amount
        ]);
    }

    public function cert(Order $order)
    {
        $user = Auth::user();
        if (!in_array($order->post_type, certOrders())) return goHome('error', 'This order does not have certificates');
        if (!$order->status) return redirect()->back()->with('error', 'You must first make payment for this service.');

        if ($order->post_type == 'pupilage') {
            $pup = Pupil::find($order->post_id);
            if (($pup->status ?? null) != 6) return goHome('error', 'Sorry, your pupilage request is pending approval.');
        }

        $this->getCert($order);

        return view('orders.cert', compact('order'));
    }

    public function getCert(Order $order)
    {
        $user = Auth::user();

        if (!file_exists(public_path('certs/'.$order->id.'.jpg'))) {
            $prefix = '';
            $c_name = $order->user->fullName();
            $c_img = $order->product->meta['cert_img'] ?? 'certificate';
            $y_suffix = substr($order->product->year, -2);
            $c_date = now();
            $cert_action = $order->post_type . 'Cert';
            // $cert_date = \Carbon\Carbon::parse($order->date_paid);

            // $this->createCert($license);
            // Mail::to($license->email)->send(new RenewLicense($license));
            extract($this->$cert_action($order, $user));
            $c_serial = 'e'.$prefix . substr("0000{$order->serial_number}", -5) .'/'. $y_suffix;
            $this->makeCert($order, $c_name, $c_serial, $c_img, $y_suffix, $c_date);
        }

        return true;
    }

    public function orderTotal($order)
    {
        $sub_orders = $order->desc['orders'] ?? [];
        return $order->amount + array_sum(array_column($sub_orders, 'amount'));
    }

    public function pupilageCert($order, $user)
    {
        $pupil = Pupil::find($order->post_id);
        return [
            'prefix'    => ghRegionsAbbr()[$pupil->region],
        ];
    }

    public function licenseCert($order, $user)
    {
        return [
            'prefix'    => ghRegionsAbbr()[$user->primaryRegion()],
        ];
    }

    public function chambersCert($order, $user)
    {
        $ch = eChambers::find($order->post_id);
        return [
            'prefix'    => $ch->type == 'chambers' ? 'PP' : 'LD',
            'c_name'    => $c_name = $ch->name,
            'c_date'    => $c_date = $ch->exp_date->subYear(),
            'y_suffix'  => $c_date->format('y')

        ];
    }

    public function freeOrder($order)
    {
        if(!$this->orderTotal($order) && !$order->status) {
            $order->status = 1;
            $order->method = 0;
            $order->date_paid = NOW();
            $order->notes = $order->notes ?? 'Zero Total Order Value';
            $order->save();
            return true;
        } return false;
    }

    public function hotelBack($order)
    {
        SubProduct::find($order->post_id)->decrement('qty',1);
        return true;
    }
}
