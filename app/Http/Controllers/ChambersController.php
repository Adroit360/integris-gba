<?php

namespace App\Http\Controllers;

use Auth;
use App\Chambers;
use Illuminate\Http\Request;
use App\Http\Requests\ChambersRequest;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Client;
use App\Mail\RenewChambers;
use Illuminate\Support\Facades\Mail;

class ChambersController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        abort(404);
    }
    public function create()
    {
        $user = Auth::user();
        $chambers = $user->chambers;
        if($chambers) return redirect()->route('chambers.show', $chambers);
        return view('chambers.renew', compact('user'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if (isset(modelName()[$request->type]))
            $chambers = modelName()[$request->type]::where('cert_number', str_replace(' ', '', $request->chamber_num ))->first();

        if (!isset($chambers)) return redirect()->back()->with('error', 'The Number and Type you entered are Invalid or do not match');

        $request->merge([
            'user_id'       =>  $user->id,
            'bar_number'    =>  $user->bar_number,
            'name'          =>  $chambers->name
        ]);

        $chambers = Chambers::create($request->except(['status', 'chamber_num']));
        return redirect()->action('ChambersController@show', $chambers)->with('status', 'Chambers Application Successful. Proceed to make payment.');
    }

    public function show(Chambers $chambers)
    {
        if ($chambers->status && !file_exists(public_path('certs/'.$chambers->id.'.jpg'))) {
            $this->createCert($chambers);
            // Mail::to($chambers->email)->send(new RenewChambers($chambers));
        }
        return view('chambers.show', compact('chambers'));
    }

    public function edit(Chambers $chambers)
    {
        if ($chambers->status) return redirect()->action('HomeController@index')->with('error', 'Cannot modify license. Already Paid!');
        $user = Auth::user();
        return view('chambers.edit_renew', compact('chambers', 'user'));
    }

    public function update(Request $request, Chambers $chambers)
    {
        $user = Auth::user();
        if (isset(modelName()[$request->type]))
            $chambers = modelName()[$request->type]::where('cert_number', str_replace(' ', '', $request->chamber_num ))->first();

        if (!isset($chambers)) return redirect()->back()->with('error', 'The Number and Type you entered are Invalid or do not match');

        $request->merge([
            'user_id'       =>  $user->id,
            'bar_number'    =>  $user->bar_number,
            'name'          =>  $chambers->name
        ]);
        $chambers = $user->chambers;
        $chambers->update($request->except(['status', 'chamber_num']));
        return redirect()->action('ChambersController@show', $chambers->id)->with('success', 'Chambers Request Updated Successfully. Proceed to make payment.');
    }

    public function pay(Chambers $chambers)
    {
        if ($chambers->status == 1) return goHome('success', 'Chambers Fees Paid');
        if ($chambers->url) return $this->verifyPay($chambers);
        $chambers->update(['url' => $this->makePayment($chambers->id, _amount('chambers'), '&type=chambers')]);

        return redirect($chambers->url);
    }

    public function payback(Request $request)
    {
        $chambers = Chambers::find($request->post_id);
        if ($chambers->status == 1) {
            $this->createCert($chambers);
            // Mail::to($chambers->email)->send(new RenewChambers($chambers));
        }
        return redirect()->action('ChambersController@show', $chambers)->with('status', 'Thank you. Chambers Applied/Renewed Successfully');
    }

    public function destroy(Chambers $chambers)
    {
        //
    }

    public function createCert($chambers)
    {
        $path = public_path('img/chambers_cert.png');
        $image = imagecreatefrompng($path);
        $color = imagecolorallocate($image, 0, 0, 0);
        $string = $chambers->name;
        $fontSize = 20;
        $font = public_path('fonts/arial.ttf');
        $text_box = imagettfbbox($fontSize,0,$font,$string);
        $text_width = abs($text_box[4] - $text_box[0]) + 10;

        $x = (imagesx($image)/2) - ($text_width/2);
        $y = 635;
        imagettftext($image, $fontSize, 0, $x, $y, $color, $font, $string);

        // day
        $x = 255; $y = 820;
        imagettftext($image, $fontSize, 0, $x, $y, $color, $font, date('d'));

        // month
        $x = 555; $y = 820;
        imagettftext($image, $fontSize, 0, $x, $y, $color, $font, date('M'));

        // year
        $x = 730; $y = 820;
        imagettftext($image, $fontSize, 0, $x, $y, $color, $font, date('y'));

        // serial_number
        $x = 680; $y = 140; $fontSize = 18;
        $serial_number = $chambers->type == 'chambers' ? 'ePP' : 'eLD';
        $serial_number .= substr("0000{$chambers->serial_number}", -5).'/19';
        
        $chambers->cert_number = $serial_number; $chambers->save(); //Insert serial# into db

        imagettftext($image, $fontSize, 0, $x, $y, $color, $font, $serial_number);

        // expiry
        // $x = 670; $y = 705; $fontSize = 18;
        // imagettftext($image, $fontSize, 0, $x, $y, $color, $font, 19);

        imagejpeg($image,  $fileName = public_path('certs/'.$chambers->id.'.jpg'), $quality = 80);

        return public_path('certs/'.$chambers->id.'.jpg');
    }
}
