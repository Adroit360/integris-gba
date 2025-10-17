<?php

namespace App\Http\Controllers;

use App\Biometric;
use Illuminate\Http\Request;

class BiometricController extends Controller
{
    public function index()
    {
        $biometric = request()->user()->biometric;
        return view('biometric.schedule', compact('biometric'));
    }

    public function store(Request $request)
    {
        $user = request()->user();
        
        $request->merge([
            'bar_number'    => $user->bar_number,
            'user_id'       => $user->id,
            'amount'        => bioAmount(),
        ]);
        if ($biometric = $user->biometric) {
            $biometric->update($request->all());
        } else {
            $biometric = Biometric::create($request->all());
        }

        if ($biometric->status) {
            return goHome('success', 'Biometric Slot Updated');
        }
        
        if ($biometric->url) return $this->verifyPay($biometric, '', 'Biometric Registration');
        
        $biometric->update(['url' => $this->makePayment($biometric->id, bioAmount(), '&type=biometric', 'Biometric Registration' )]);

        return redirect($biometric->url);
    }
}