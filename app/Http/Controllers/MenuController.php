<?php

namespace App\Http\Controllers;

use App\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
        if (!getCurrentConf()->exists()) return goHome('error', 'Conference Registration not Available');
        if (!getPaidConference()) return goHome('error', 'You have not paid for current conference');
        if (getUserMenu()) {
            return redirect()->action('MenuController@show', getUserMenu());
        }
        return view('conf.menu.create');
    }

    public function store(Request $request)
    {
        $user = request()->user();
        if (!getCurrentConf()->exists()) return goHome('error', 'Conference Registration not Available');
        if (!getPaidConference()) return goHome('error', 'You have not paid for current conference');
        $menu = Menu::create(
            $request->merge([
                'conference_id' => getCurrentConf()->id,
                'user_id'       => $user->id,
                'bar_number'    => $user->bar_number,
            ])->all()
        );
        return goHome('success', 'You have successfully submitted your menu');
    }

    public function show(Menu $menu)
    {
        return redirect()->action('MenuController@edit', $menu);
    }

    public function edit(Menu $menu)
    {
        if (!getCurrentConf()->exists()) return goHome('error', 'Conference Registration not Available');
        if (!getPaidConference()) return goHome('error', 'You have not paid for current conference');
        $user = request()->user();
        return view('conf.menu.edit', compact('menu', 'user'));
    }

    public function update(Request $request, Menu $menu)
    {
        if (!getCurrentConf()->exists()) return goHome('error', 'Conference Registration not Available');
        if (!getPaidConference()) return goHome('error', 'You have not paid for current conference');
        $user = request()->user();
        $menu->update(
            $request->merge([
                'conference_id' => getCurrentConf()->id,
                'user_id'       => $user->id,
                'bar_number'    => $user->bar_number,
            ])->all()
        );
        return goHome('success', 'You have updated your menu');
    }

    public function destroy($id)
    {
        //
    }
}