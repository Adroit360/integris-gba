<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Response;
use App\WhiteList;
use App\BlackList;
use App\BarredList;
use App\PrivatePractice;
use App\LegalDepartment;
use App\ViewEChambers;

class SearchController extends Controller
{
    public function whiteList()
    {
        $whitelist = Whitelist::where('bar_number', request()->id)->first();
        if(!is_null($whitelist) && request()->ajax()){
            return Response::json(fullName($whitelist));
        }else{
            return Response::json('error');
        }
    }
    public function goodLawyers()
    {
        if (BlackList::where('bar_number', request()->id)->exists() || BarredList::where('bar_number', request()->id)->exists()) {
            return Response::json('badlawyer');
        }
        $whitelist = Whitelist::where('bar_number', request()->id)->first();
        if(!is_null($whitelist) && request()->ajax()){
            return Response::json(fullName($whitelist));
        }else{
            return Response::json('error');
        }
    }
    public function chambers()
    {
        $chambers = getChambers(request()->id);

        if(!is_null($chambers) && request()->ajax()){
            return Response::json($chambers->name);
        }else{
            return Response::json('error');
        }
    }
    public function pupchambers()
    {
        $pupchambers = ViewEChambers::where('cert_number', str_replace(' ', '', request()->id))->first();
        if(!is_null($pupchambers) && request()->ajax()){
            return Response::json($pupchambers->chambers);
        }else{
            return Response::json('error');
        }
    }
}
