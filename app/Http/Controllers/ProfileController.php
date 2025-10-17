<?php

namespace App\Http\Controllers;

use Auth;
use App\Profile;
use Illuminate\Http\Request;
use App\Http\Requests\ProfileRequest;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function edit()
    {
        $user = Auth::user();
        $u_practice_areas = $u_regions = $u_practice_regions = [];
        if(!is_null($user->practice_areas)){
            $u_practice_areas = (json_decode($user->practice_areas))->practice_areas;
        }
        if(!is_null($user->practice_regions)){
            $u_practice_regions = (json_decode($user->practice_regions))->practice_regions;
        }
        return view('profile.edit', compact('user', 'u_practice_areas', 'u_practice_regions'));
    }

    public function update(ProfileRequest $request)
    {
        $user = Auth::user();
        $request->merge([
            'practice_areas'      => json_encode([ 'practice_areas' => $request->practice_areas ]),
            'practice_regions'    => json_encode([ 'practice_regions' => $request->practice_regions ])
        ]);
        Profile::find($user->id)->update($request->all());
        return redirect()->route('home')->with('success', 'Profile updated successfully!');
    }

    public function uploadAvatar()
    {
        $user = Auth::user();
        return view('profile.avatar', compact('user'));
    }

    public function updateAvatar(Request $request)
    {
        $user = Auth::user();
        if ($request->avatar == '') return redirect()->back()->with('error', 'You failed to upload a new image. Please try again');
        $user->avatar = $this->newAvatar($request->avatar, $user->avatar);
        $user->save();
        return redirect()->route('home')->with('success', 'Profile Picture Update Successfully');
    }
}
