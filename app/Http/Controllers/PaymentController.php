<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Client;

class PaymentController extends Controller
{
	public function __construct()
    {
        $this->middleware('auth');
    }

    public function payCall(Request $request)
    {
        $type = '';
        extract((array)$request->all());
        if ($status == -2 ) return goHome('error', 'Try Again. Transaction was Cancelled');
        if ($status == -1 ) return goHome('error', 'We had challenges. Try again in a bit');
        if ($status ==  0 ) {
            if (array_key_exists($type, payCall())) {
                $desc = array_key_exists($type, payDesc()) ? payDesc()[$type] : null;
                return $this->verifyPay(payCall()[$type]::find($post_id), $type, $desc);
            }
    	}
    }

    public function payCaller(Request $request)
    {
        $checkPStack = $this->checkPayStack($request->reference);
        $payStatus = $checkPStack['status'];
        $type = $checkPStack['type'];
        $post_id = $checkPStack['post_id'];

        if ($payStatus == 'success') {
            if (array_key_exists($checkPStack['type'], payCall())) {
                $desc = array_key_exists($type, payDesc()) ? payDesc()[$type] : null;
                return $this->verifyPay(payCall()[$type]::find($post_id), $type, $desc);
            }
        }
    }
}