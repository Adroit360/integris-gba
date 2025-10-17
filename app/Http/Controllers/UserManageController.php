<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserManageController extends Controller
{
    public function index()
    {
        return view('manage.users');
    }

    public function create()
    {
        return view('tenders.create');
    }

    public function store(Request $request)
    {
        if(_isAgent()) $request->merge(['agency_id' => _agencyId()]);
        return Tender::create($request->all());
    }

    public function getTender()
    {
        return Tender::find(request()->id);
    }

    public function update(Request $request, Tender $tender)
    {
        if(_isAgent()) $request->merge(['agency_id' => _agencyId()]);
        $tender->update($request->all());
        return '';
    }
}
