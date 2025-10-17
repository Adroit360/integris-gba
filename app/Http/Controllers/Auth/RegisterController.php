<?php

namespace App\Http\Controllers\Auth;

use App\User;
use App\WhiteList;
use App\BarredList;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'username' => ['required', 'string', 'max:30', 'unique:users'],
            'bar_number' => ['required', 'string', 'unique:users', 'exists:white_lists,bar_number', function ($attribute, $value, $fail) {
                if (BarredList::where('bar_number',$value)->first() !== null) {
                    $fail('Sorry, we are unable to grant you access to this portal. Kindly contact the GLC!');
                }
            }],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\User
     */
    protected function create(array $data)
    {
        $whitelist = WhiteList::where('bar_number', $data['bar_number'])->first();
        return User::create([
            'email' => $data['email'],
            'username' => $data['username'],
            'bar_number' => $data['bar_number'],
            'password' => Hash::make($data['password']),
        ]);
    }
}
