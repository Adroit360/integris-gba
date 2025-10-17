<?php

namespace App\Http\Controllers;

use Auth;
use Hash;
use App\Greenlist;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function clei()
    {
        if (!inGoodStanding(auth()->user()->bar_number)) {
            abort(403);
        }
        return view('clei');
    }

    public function index()
    {
        $user = Auth::user();
        foreach (\App\ConfPay::where(['bar_number' => $user->bar_number, 'user_id' => 0])->get() as $conf_pay) {
            $conf_pay->user_id = $user->id;
            $conf_pay->save();
        };
        $biometric = request()->user()->biometric;
        $dues = $user->dues->first();
        $licenses = $user->licenses;
        $chambers = $user->chambers;
        $echambers = $user->echambers;
        $pupil = $user->pupil ?? null;
        $passchange = Hash::check($user->username, $user->password);
        if (request()->has('manual')) {
            return goHome('info', "Kindly Proceed to make manual Payment at the GhBar Secretariat. Thank You");
        }
        return view('home', compact('licenses', 'passchange', 'user', 'dues', 'chambers', 'pupil', 'echambers', 'biometric'));
    }

    public function resources()
    {
        return view('files');
    }

    public function changePass()
    {
        return view('auth.changepass');
    }

    public function settings()
    {
        return view('loc_settings');
    }

    public function upSettings(Request $request)
    {
        $us = $request->except('_token');
        $settings = [];

        foreach ($us as $k => $v) {
            foreach (locatorSettings() as $key) {
                $settings[$k][$key] = in_array($key, array_keys($v));
            }
        }

        // Old Settings
        // foreach (locatorSettings() as $key) {
        //     $settings[$key] = in_array($key, array_keys($us));
        // }

        request()->user()->settings()->apply($settings);
        return goHome('success', "Settings Updated Successfully");
    }

    public function simplePassChange(Request $request)
    {
        if(Auth::user()->username == $request->password){
            return redirect()->back()->with("error","The password should not be same as username.");
        }
        $validatedData = $request->validate([
            'password' => 'required|string|min:6',
        ]);
        $user = Auth::user();
        $user->password = bcrypt($request->password);
        $user->save();
        return redirect()->back()->with("success","Password changed successfully !");
    }

    public function changePassword(Request $request)
    {
        if (!(Hash::check($request->get('current-password'), Auth::user()->password))) {
            // The passwords matches
            return redirect()->back()->with("error","Your current password does not matches with the password you provided. Please try again.");
        }
        if(strcmp($request->get('current-password'), $request->get('new-password')) == 0){
            //Current password and new password are same
            return redirect()->back()->with("error","New Password cannot be same as your current password. Please choose a different password.");
        }
        $validatedData = $request->validate([
            'current-password' => 'required',
            'new-password' => 'required|string|min:6|confirmed',
        ]);
        //Change Password
        $user = Auth::user();
        $user->password = bcrypt($request->get('new-password'));
        $user->save();
        return redirect()->back()->with("success","Password changed successfully !");
    }
}
