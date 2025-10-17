<?php

namespace App\Http\Controllers;

use Auth;
use App\Pupil;
use App\Product;
use App\Order;
use App\Transaction;
use App\WhiteList;
use App\LegalDepartment;
use App\Http\Requests\PupilageRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PupilageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('senior', ['only' => ['index']]);
    }

    public function index()
    {
        $user = Auth::user();
        $pupils = $user->pupils->where('status');
        return view('pupilage.index', compact('user', 'pupils'));
    }

    public function apply()
    {
        $user = Auth::user();
        if(!is_null($user->pupil)) return goHome('error', 'You have already Applied for Pupilage');
        return view('pupilage.create', compact('user'));
    }

    public function store(PupilageRequest $request)
    {
        $chambers = newChambers($request->chamber_num);
        if (!isChambersMember($chambers, $request->s_bar_number)) {
            return redirect()->back()->with('error', 'Senior is not a member of the specified Chambers/Legal Dept.');
        }
        $user = Auth::user();
        $request->merge([
            'user_id'       =>  $user->id,
            'bar_number'    =>  $user->bar_number,
            'chamber_name'  =>  $chambers->chambers ?? ''
        ]);
        $pupil = Pupil::create($request->except(['status']));
        return redirect()->action('PupilageController@show', $pupil);
    }
    
    public function show(Pupil $pupil)
    {
        $user = Auth::user();
        $lawyer = WhiteList::where('bar_number', $pupil->s_bar_number)->first();
        $order = $pupil->completed();
        return view('pupilage.show', compact('pupil', 'user', 'lawyer', 'order'));
    }

    public function edit(Pupil $pupil)
    {
        if ($pupil->status > 4) return goHome('error', 'Cannot Edit: Your Request is pending approval by the GLC');
        $user = Auth::user();
        return view('pupilage.edit', compact('user', 'pupil'));
    }

    public function update(PupilageRequest $request, Pupil $pupil)
    {
        if ($pupil->status > 4) return goHome('error', 'Cannot Edit: Your Request is pending approval by the GLC');
        $chambers = newChambers($request->chamber_num);
        if (!isChambersMember($chambers, $request->s_bar_number)) {
            return redirect()->back()->with('error', 'Senior is not a member of the specified Chambers/Legal Dept.');
        }
        $user = Auth::user();
        // $chambers = getChambers($request->chamber_num);
        $request->merge([
            'user_id'       =>  $user->id,
            'bar_number'    =>  $user->bar_number,
            'chamber_name'  =>  $chambers->chambers ?? ''
        ]);
        $pupil->update($request->except(['status']));
        return redirect()->action('PupilageController@show', $pupil)->with('status', 'Application Update Successful.');
    }

    public function submit(Pupil $pupil)
    {
        if ($pupil->status) return goHome('error', 'Already Applied for Pupilage');
        $pupil->status = 1; $pupil->save();
        return goHome('success', 'Successfully Applied for Pupilage');
    }

    public function complete(Request $request, Pupil $pupil)
    {
        if ($pupil->status != 3) return goHome('error', 'You cannot perform this action');
        $user = Auth::user();
        $request->merge(['start_date' => $pupil->start_date]);
        $request->validate(['end_date' => 'required|date|after:start_date']);
        $pupil->end_date = $request->end_date; $pupil->save();
        $product = Product::where(['post_type' => 'pupilage', 'year' => date('Y')])->first();

        $order = Order::firstOrCreate([
            'bar_number' => $user->bar_number,
            'product_id' => $product->id,
            'post_id'    => $pupil->id,
            'year'       => $product->year,
            'post_type'  => 'pupilage',
            'amount'     => $product->amount
        ]);
        
        return redirect()->action('OrderController@show', $order)->with('status', 'Proceed to make payment.');
    }

    public function action(Pupil $pupil)
    {
        $user = Auth::user();
        if (is_null(whichChambers($user->bar_number))) return goHome('error', 'You have to belong to a Chambers/Legal Department to proceed');

        $status = $pupil->status;
        $lawyer = WhiteList::where('bar_number', $user->bar_number)->first();
        if ($status == 1) return view('pupilage.notify', compact('pupil', 'user', 'lawyer'));
        if ($status == 4) return view('pupilage.declare', compact('pupil', 'user', 'lawyer'));
        
        return goHome('error', 'Pupilage Not Yet Submitted');
    }

    public function accept(Request $request, Pupil $pupil)
    {
        $user = Auth::user();
        if (is_null(whichChambers($user->bar_number))) return goHome('error', 'You have to belong to a Chambers/Legal Department to proceed');

        if ($pupil->status != 1) return goHome('error', 'You cannot perform this action');
        $pupil->status = 2; $pupil->save();
        return redirect()->action('PupilageController@index')->with('success', 'Successfully Accepted Pupil');
    }

    public function approve(Request $request, Pupil $pupil)
    {
        $user = Auth::user();
        if (is_null(whichChambers($user->bar_number))) return goHome('error', 'You have to belong to a Chambers/Legal Department to proceed');

        $pupil->update(['accept_date' => now()]);

        if ($pupil->status != 4) return goHome('error', 'You cannot perform this action');
        $pupil->status = 5; $pupil->save();
        $cert = $cert = $this->makeCert($pupil, $pupil->user->fullName(), 'e'. ghRegionsAbbr()[$pupil->region] .'p', 'pupilage_cert', 19);
        return redirect()->action('PupilageController@index')->with('success', 'Successfully Approved Pupilage Completion');
    }

    public function glc()
    {
        $user = Auth::user();
        $pupils = Pupil::whereIn('status', [2, 5])->get();
        return view('pupilage.glc', compact('user', 'pupils'));
    }

    public function glcApprove(Request $request, Pupil $pupil)
    {
        if (!in_array($pupil->status, [2,5])) return goHome('error', 'You cannot perform this action');
        $pupil->status++; $pupil->save();
        $message = $pupil->status == 6 ? ' Completion' : '';
        return redirect()->action('PupilageController@glc')->with('success', 'Successfully Approved Pupilage'.$message);
    }

    public function payback(Request $request)
    {
        $pupil = Pupil::find($request->post_id);
        if ($pupil->paid == 1) {
            $pupil->status = 4; $pupil->save();
        }
        return redirect()->action('PupilageController@show', $pupil)->with('status', 'Thank you. Pupil Completion Application & Payment Successful');
    }
}