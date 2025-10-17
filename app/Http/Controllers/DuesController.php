<?php

namespace App\Http\Controllers;

use Auth;
use App\Dues;
use App\WhiteList;
use App\Transaction;
use Illuminate\Http\Request;

class DuesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = request()->user();
        $dues = $user->userDues();
        return view('dues.index', compact('dues', 'user'));
    }

    public function rdues()
    {
        # code...
    }

    public function pay()
    {
        $user = Auth::user();
        $year = $user->age();

        if ($year <= 4) {
            $transaction = Transaction::where('name', 'dues_one')->first();
        } elseif ($year <= 9) {
            $transaction = Transaction::where('name', 'dues_two')->first();
        } else {
            $transaction = Transaction::where('name', 'dues_three')->first();
        }

        $amount = $transaction->amount * 1.031;
        
        if ($dues = $user->dues->first()) {
            if ($dues->status == 1) return goHome('success', 'Dues Paid');
            if ($dues && $dues->url) return $this->verifyPay($dues);
        } else {
            $dues = Dues::create([
                'user_id'           =>  $user->id,
                'bar_number'        =>  $user->bar_number,
                'amount'            =>  $amount,
                'transaction_id'    =>  $transaction->id
            ]);
            // if(\App\Exempt::where('bar_number', $user->bar_number)->exists()) {
            //     $dues->status = 1; $dues->save();
            //     return goHome('success', 'Dues Payment Activated. You are exempted from paying dues');
            // }
        }
        $dues->update(['url' => $this->makePayment($dues->id, $amount, '&type=dues', $transaction->description)]);

        return redirect($dues->url);
    }

    public function show(Dues $dues)
    {
        if (!$dues->status) redirect()->action('DuesController@pay');
        return view('payment.receipt')->with(['post' => $dues]);
    }
}