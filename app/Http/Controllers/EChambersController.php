<?php

namespace App\Http\Controllers;

use Auth;
use App\Order;
use App\eChambers;
use App\gChambers;
use Carbon\Carbon;
use App\Transaction;
use Illuminate\Http\Request;
use App\Http\Requests\eChambersRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class EChambersController extends Controller
{
    public function __construct()
    {
        $this->middleware('good_lawyer', ['except' => ['index']]);
        $this->middleware('auth');
    }

    public function renewals(gChambers $gchambers)
    {
        $post = $gchambers;
        $products = \App\Product::where('post_type', 'chambers')
            ->whereBetween('year', [$gchambers->date->year, date("Y") + 1])
            ->orderBy('year')
            ->get();
        $user = request()->user();
        return view('echambers.renewals', compact('products', 'user', 'post'));
    }

    public function invoices(eChambers $chambers)
    {
        $post = $chambers;
        $post_id = $post->id;

        $products = \App\Product::where('post_type', 'chambers')
            ->whereBetween('year', [$post->exp_date->year ?? date("Y"), date("Y") + 1])
            ->orWhereHas('orders', function($query) use ($post_id) {
                $query->where('post_id', '=', $post_id)->where('status', 1);
            })
            ->orderBy('year')
            ->get();
        $user = request()->user();
        return view('echambers.renewals', compact('products', 'user', 'post'));
    }

    public function index()
    {
        $user = Auth::user();
        $chambers = $user->headChambers();
        return view('echambers.index', compact('user', 'chambers'));
    }

    public function create()
    {
        $user = Auth::user();
        return view('echambers.create', compact('user'));
    }

    public function renew()
    {
        $user = Auth::user();
        return view('echambers.renew', compact('user'));
    }

    public function newRenewal(Request $request, gChambers $gChambers)
    {
        $user = Auth::user();

        $transaction = Transaction::where('name', 'chambers_ren')->first();
        $request->merge([
            'user_id'           =>  $user->id,
            'bar_number'        =>  $user->bar_number,
            'name'              =>  $gChambers->name,
            'type'              =>  $gChambers->type == 1 ? 'chambers' : 'legal_dept',
            'renewal'           =>  1,
            'head'              =>  $gChambers->head,
            'deputy'              =>  $gChambers->deputy,
            'amount'            =>  $transaction->amount,
            'transaction_id'    =>  $transaction->id,
        ]);
        
        $chambers = eChambers::create($request->except(['status', 'chamber_num']));
        return redirect()->action('EChambersController@edit', $chambers)->with('status', 'Fill in your details.');
    }

    public function renewal(Request $request)
    {
        $user = Auth::user();
        $chambers = getChambers($request->chamber_num);
        
        if (!$chambers) return redirect()->back()->with('error', 'The Number and Type you entered are Invalid or do not match');
        if (eChambers::where('name', $chambers->name)->exists()) return back()->with('error', 'Records for this Chambers/Legal Dept. has been updated already.');

        $request->merge([
            'user_id'           =>  $user->id,
            'bar_number'        =>  $user->bar_number,
            'name'              =>  $chambers->name,
            'renewal'           =>  1,
            'cert_number'       =>  $request->chamber_num,
            'exp_date'          =>  $chambers->date->addYear(),
            'type'              =>  $chambers->ctype_id == 1 ? 'chambers' : 'legal_dept'
        ]);

        $chambers = eChambers::create($request->except(['status', 'chamber_num']));
        return redirect()->action('EChambersController@edit', $chambers)->with('status', 'Fill in your details.');
    }

    public function store(eChambersRequest $request)
    {
        $request->validate(['name' => ['unique:e_chambers', 'unique:g_chambers']]);
        $user = Auth::user();

        $request->merge([
            'user_id'           =>  $user->id,
            'bar_number'        =>  $user->bar_number,
            'practice_areas'    =>  json_encode([ 'practice_areas' => $request->practice_areas ]),
        ]);
        $chambers = eChambers::create($request->except(['status', 'chamber_num']));
        return redirect()->action('EChambersController@addLawyers', $chambers)->with('status', 'Chambers Info Added, Add Chambers Lawyers.');
    }

    public function addLawyers(eChambers $chambers)
    {
        $user = Auth::user();
        $members = c_members($chambers);
        $juniors = c_juniors($chambers);
        $ch_juniors = ch_juniors($chambers);
        return view('echambers.addlawyers', compact('chambers', 'user', 'juniors', 'ch_juniors', 'members'));
    }

    public function addHead(Request $request, eChambers $chambers)
    {
        $bar_n = $request->bar_number;

        // if ($chambers->head == $bar_n) return back()->with('error', 'Chambers Head already exists');
        if (!getLawyer($bar_n)) return back()->with('error', 'The bar # you entered is invalid');

        if ($this->checkDuplicate($chambers, $bar_n)) {
            return back()->with('error', 'The lawyer you want to add is a member of another ' . ucfirst($chambers->type));
        }

        $members = c_members($chambers);
        $members[$bar_n] = $request->date_joined;

        $m['members'] = $members;

        $chambers->members = $m;

        $this->resetChamber($chambers);
        return back()->with('success', 'Lawyer Successfully Added.');
    }

    public function delHead(Request $request, eChambers $chambers, $id)
    {
        $members = c_members($chambers);

        foreach ($members as $k => $mem) {
            if ($k == $id) unset($members[$k]);
        }
        $m['members'] = $members;
        $chambers->members = $m;

        $this->resetChamber($chambers);
        return back()->with('success', 'Lawyer Successfully Removed.');
    }

    public function addJunior(Request $request, eChambers $chambers)
    {
        $bar_n = $request->bar_number;

        // if ($chambers->head == $bar_n) return back()->with('error', 'Chambers Head already exists');
        if (!getLawyer($bar_n)) return back()->with('error', 'The bar # you entered is invalid');

        if ($this->checkDuplicate($chambers, $bar_n)) {
            return back()->with('error', 'The lawyer you want to add is a member of another ' . ucfirst($chambers->type));
        }

        $juniors = c_juniors($chambers);
        $juniors[$bar_n] = $request->date_joined;

        $j['juniors'] = $juniors;

        $chambers->juniors = $j;

        $this->resetChamber($chambers);
        return back()->with('success', 'Lawyer Successfully Added.');
    }

    public function delJunior(Request $request, eChambers $chambers, $id)
    {
        $juniors = c_juniors($chambers);

        foreach ($juniors as $k => $mem) {
            if ($k == $id) unset($juniors[$k]);
        }
        $j['juniors'] = $juniors;
        $chambers->juniors = $j;

        $this->resetChamber($chambers);
        return back()->with('success', 'Lawyer Successfully Removed.');
    }

    public function show(eChambers $chambers)
    {
        if(!$chambers->head)
            return redirect()->action('EChambersController@edit', $chambers)->with('error', 'Add Chambers/LD Information');

        if(!$chambers->stage) $chambers->stage = 1; $chambers->save();

        $heads = $chambers->heads['heads'] ?? [];
        $juniors = c_juniors($chambers);
        
        $u_practice_areas = json_decode($chambers->practice_areas)->practice_areas ?? [];
        return view('echambers.show', compact('chambers', 'heads', 'juniors', 'u_practice_areas'));
    }

    public function cert(eChambers $chambers)
    {
        if (!$chambers->status) return $this->verifyPay($chambers);
        $cert_id = $chambers->id; $user = request()->user()->id;
        if ($chambers->status && !file_exists(public_path('certs/'.$cert_id.'.jpg'))) {
            $prefix = $chambers->type == 'legal_dept' ? 'eLD' : 'ePP';
            $cert = $this->makeCert($chambers, $chambers->name, $prefix, 'chambers_cert', 19);
        }
        return view('pages.cert', compact('user', 'cert_id'));
    }
    public function edit(eChambers $chambers)
    {
        // if ($chambers->status) return redirect()->action('EChambersController@show', $chambers)->with('error', 'You cannot make changes after payment');
        $user = Auth::user();
        $u_practice_areas = [];
        $editable = ($chambers->status || $chambers->renewal) ? 0 : 1;
        if(!is_null($chambers->practice_areas)){
            $u_practice_areas = (json_decode($chambers->practice_areas))->practice_areas ?? [];
        }
        return view('echambers.edit', compact('chambers', 'u_practice_areas', 'user', 'editable'));
    }

    public function update(eChambersRequest $request, eChambers $chambers)
    {
        $user = Auth::user();
        if (!$chambers->renewal) $request->validate(['name' => ['unique:e_chambers,name,'.$chambers->id, 'unique:g_chambers']]);

        $request->merge([
            'practice_areas'    => json_encode([ 'practice_areas' => $request->practice_areas ]),
        ]);
        $editable = ($chambers->status || $chambers->renewal) ? 0 : 1;
        
        // resets stage to 0 if updated.
        foreach ($request->all() as $key => $value) {
            if (isset($chambers->$key) && $chambers->$key != $value) {
                $this->resetChamber($chambers);
                break;
            }
        }

        if ($user->role_id >= 2) $chambers->update($request->except(['status', 'chamber_num']));
        elseif (!$editable) $chambers->update($request->except(['status', 'chamber_num', 'name', 'type', 'head', 'deputy']));
        else $chambers->update($request->except(['status', 'chamber_num']));
        return redirect()->action('EChambersController@addLawyers', $chambers)->with('status', 'Chambers Info Added, Add Chambers Lawyers.');
    }

    public function uploads(Request $request, eChambers $chambers)
    {
        // if ($chambers->status) return redirect()->action('EChambersController@show', $chambers)->with('error', 'You cannot make changes after payment');
        // if(!$chambers->heads)
        //     return redirect()->action('EChambersController@addLawyers', $chambers)->with('error', 'You need at least 2 members of chambers');
        $files = json_decode($chambers->files, true);
        return view('echambers.uploads', compact('chambers', 'files'));
    }
    

    public function upload(Request $request, eChambers $chambers)
    {
        $type = $request->type;
        $request->validate([$type.'_file' => uploadFileRules()]);
        if(!$files = json_decode($chambers->files, true)) $files = [];
        $up = $request->file($type.'_file');
        $files[$type] = uniqid().$up->getClientOriginalName();
        $up->storeAs('public', $files[$type]);
        $chambers->update(['files' => json_encode($files)]);
        $this->resetChamber($chambers);
        return redirect()->back()->with('success', 'File uploaded successfully.');
    }

    public function delUpload(Request $request, eChambers $chambers, $type)
    {
        if (!$files = json_decode($chambers->files, true)) $files = [];
        if (isset($files[$type])) {
            if (file_exists($file = storage_path().'/app/public/'.$files[$type]))
                unlink($file); unset($files[$type]);
            $chambers->update(['files' => json_encode($files)]);
        }
        $this->resetChamber($chambers);
        return redirect()->back()->with('success', 'File Deleted successfully.');
    }

    public function pay(eChambers $chambers)
    {
        $product = getProduct('chambers');
        $user = request()->user();
        $sub_type = 'application';

        $order = Order::create([
            'bar_number'    => $user->bar_number,
            'product_id'    => $product->id,
            'post_type'     => 'chambers',
            'post_id'       => $chambers->id,
            'year'          => $product->year,
            'amount'        => $product->meta[$sub_type],
            'sub_type'      => $sub_type
        ]);

        return redirect()->action('OrderController@show', $order)->with('status', 'Proceed to make payment.');
    }

    public function payback(Request $request)
    {
        $chambers = eChambers::find($request->post_id);
        if ($chambers->status == 1) {
            return redirect()->action('EChambersController@cert', $chambers );
        }
        return redirect()->action('EChambersController@show', $chambers)->with('status', 'Thank you. Chambers Applied/Renewed Successfully');
    }

    public function glc()
    {
        $user = Auth::user();
        $chambers = eChambers::where('renewal', 0)->whereIn('stage', [1,2,3,4])->where('status', 0)->latest()->paginate(10);
        // dd(eChambers::where('renewal', 0)->get());
        return view('echambers.glc', compact('user', 'chambers'));
    }

    public function glcApprove(Request $request, eChambers $chambers)
    {
        if ($chambers->stage == 3 && $request->add_amount) {
            $chambers->add_amount = $request->add_amount;
            $chambers->add_amount_details = $request->add_amount_details;
            $chambers->save();
        }

        if (!in_array($chambers->stage, [1,2,3])) return goHome('error', 'You cannot perform this action');
        $chambers->rejected = null; $chambers->rejected_note = '';
        $chambers->stage++; $chambers->save();

        if ($chambers->stage == 4) $chambers->glc_approver = request()->user()->bar_number;
        $chambers->save();
        return redirect()->action('EChambersController@glc')->with('success', 'Action Successful');
    }

    public function report(Request $request, eChambers $chambers)
    {
        $validator = Validator::make(
            ($request->all()), 
            [ 'reports.*' => uploadFileRules()]
        );

        if ($validator->fails())
            return redirect()->back()->with('error', 'Uploads unsuccessful. Only images, word documents and pdf are allowed. File size should not exceed 3mb');

        $files = [];
        foreach ($request->file('reports') as $up) {
            $files[] = $file = uniqid().$up->getClientOriginalName();
            $up->storeAs('public', $file);
        }

        $chambers->update(['reports' => json_encode($files)]);
        return redirect()->back()->with('success', 'Files uploaded successfully.');
    }

    public function delReport(Request $request, eChambers $chambers)
    {
        if (file_exists($file = storage_path().'/app/public/'.$request->report)) {
            unlink($file); 
            if (($key = array_search($request->report, $reports = json_decode($chambers->reports ?? '[]', true))) !== false) {
                unset($reports[$key]);
            }
            $chambers->update(['reports' => json_encode($reports)]);
            return redirect()->back()->with('success', 'File Deleted successfully.');
        }
        return redirect()->back()->with('error', 'File does not exist. Not deleted.');
    }

    public function reject(Request $request, eChambers $chambers)
    {
        $chambers->update([
            'rejected' => \Carbon\Carbon::now(),
            'rejected_note' => $request->rejected_note,
            'glc_approver' => request()->user()->bar_number,
        ]);
        return redirect()->back()->with('success', 'Rejection Successful.');
    }

    public function inspect(Request $request, eChambers $chambers)
    {
        $validator = Validator::make($request->all(), 
            [ 'inspect_date' => 'required|date|after_or_equal:tomorrow']
        );

        if ($validator->fails())
            return redirect()->back()->with('error', 'Error in date supplied.');
        
        $chambers->update([
            'inspect_date' => $request->inspect_date
        ]);
        return redirect()->back()->with('success', 'Inspection Date Successfully Set.');
    }

    public function destroy(eChambers $chambers)
    {
        //
    }

    public function resetChamber($chambers)
    {
        $chambers->stage = 0; $chambers->save();
        return true;
    }

    public function checkDuplicate($chambers, $bar_n)
    {
        // return eChambers::where('type', $chambers->type)->whereNotNull("members->members->{$bar_n}")->orwhereNotNull("juniors->juniors->{$bar_n}")->orWhere('head', $bar_n)->orWhere('deputy', $bar_n)->first();
        return eChambers::where('type', $chambers->type)->whereNotNull("members->members->{$bar_n}")->orwhereNotNull("juniors->juniors->{$bar_n}")->first();
    }
}
