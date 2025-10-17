<?php

namespace App\Http\Controllers;

use App\Receipt;
use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    public function index()
    {
        $user = request()->user();
        $receipts = $user->receipts;
        return view('receipts.index', compact('user', 'receipts'));
    }

    public function frand($min, $max, $decimals = 0) {
        $scale = pow(10, $decimals);
        return mt_rand($min * $scale, $max * $scale) / $scale;
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(Receipt $receipts)
    {
        return view('receipts.show', compact('receipts'));
    }

    public function edit(Receipt $receipt)
    {
        //
    }

    public function update(Request $request, Receipt $receipt)
    {
        //
    }

    public function destroy(Receipt $receipt)
    {
        //
    }
}
