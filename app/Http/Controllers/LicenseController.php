<?php

namespace App\Http\Controllers;

use Auth;
use App\License;
use App\Transaction;
use GuzzleHttp\Client;
use App\Mail\RenewLicense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\LicenseRequest;
use GuzzleHttp\Exception\GuzzleException;

class LicenseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = request()->user();
        $license2020 = $user->licenses->where('status', 1)->first();
        $licenses = $user->userLicense();
        return view('license.index', compact('licenses', 'user', 'license2020'));
    }

    public function create()
    {
        $user = Auth::user();
        if ($user->chamber_name == '') return redirect()->action('ProfileController@edit')->with('info', 'You are required to first update your profile');
        if (inBlackList() or !inGreenList() or isPupil()) return redirect()->route('home')->with('error', 'You are not allowed to apply for / renew license');
        if($user->licenses->isNotEmpty()) return redirect()->back()->with('status', 'You have already applied or have a pending application!');
        return view('license.create', compact('user'));
    }

    public function store(LicenseRequest $request)
    {
        $user = Auth::user();
        if (inBlackList() or !inGreenList() or isPupil()) return redirect()->route('home')->with('error', 'You are not allowed to renew license');
        $request->merge([
            'user_id'       =>  $user->id,
            'bar_number'    =>  $user->bar_number,
            'code'          =>  uniqid(),
            'amount'        =>  gbaFees()['solicitors']['amount']
        ]);
        $license = License::create($request->except(['status']));
        return redirect()->action('LicenseController@show', $license)->with('status', 'License Application Successful. Proceed to make payment.');
    }

    public function show(License $license)
    {
        if ($license->status && !file_exists(public_path('certs/'.$license->id.'.jpg'))) {
        // dd($license);
            $this->makeCert($license, $license->name, $license->cert_number, 'certificate', 20);
            // $this->createCert($license);
            // Mail::to($license->email)->send(new RenewLicense($license));
        }
        return view('license.show', compact('license'));
    }

    public function edit(License $license)
    {
        if ($license->status) return redirect()->action('HomeController@index')->with('error', 'Cannot modify license. Already Paid!');
        $user = Auth::user();
        return view('license.edit', compact('license', 'user'));
    }

    public function update(LicenseRequest $request, License $license)
    {
        if (inBlackList() or !inGreenList() or isPupil()) return redirect()->route('home')->with('error', 'You are not allowed to renew license');
        $license->update($request->except(['status']));
        return redirect()->action('LicenseController@show', $license->id)->with('success', 'License Request Updated Successfully. Proceed to make payment.');
    }

    public function pay(License $license)
    {
        if (inBlackList() or !inGreenList() or isPupil()) return goHome('error', 'You are not allowed to renew license');
        if ($license->status == 1) return goHome('success', 'License Fees Paid');
        if ($license->url) return $this->verifyPay($license);

        $transaction = Transaction::where('name', 'solicitors')->first();
        $fees = gbaFees()['solicitors'];

        $license->update(['url' => $this->makePayment($license->id, $fees['f_amount'], '&type=license', $transaction->description), 'transaction_id' => $transaction->id, 'amount' => $fees['amount']]);

        return redirect($license->url);
    }

    public function payback(Request $request)
    {
        $license = License::find($request->post_id);
        if ($license->status = 1) {
            $this->createCert($license);
            Mail::to($license->email)->send(new RenewLicense($license));
        }
        return redirect()->action('LicenseController@show', $license)->with('status', 'Thank you. License Applied/Renewed Successfully');
    }

    public function destroy(License $license)
    {
        //
    }

    public function createCert(License $license)
    {
        return $this->makeCert($license, $license->name, 'e'.ghRegionsAbbr()[$license->region], 'certificate', 20);
    }
}
