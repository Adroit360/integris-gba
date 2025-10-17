<?php

namespace App\Http\Controllers;

use PDF;
use Image;
use App\ConfPay;
use App\Order;
use App\Receipt;
use App\Conference;
use App\Jobs\ProcessTickets;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ConferenceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $confs = \App\Product::where('post_type', 'conference')
            ->where('year', date('Y'))->get();
        $current_conf = $confs;
        $user = request()->user();
        $conf = Conference::first();

        return view('conf.new_index', compact('current_conf', 'confs', 'user', 'conf',));
    }

    public function splash()
    {
        $confs = \App\Product::where('post_type', 'conference')
            ->where('year', date('Y'))->get();
        $current_conf = $confs;
        $user = request()->user();
        $conf = Conference::first();

        return view('conf.splash', compact('current_conf', 'confs', 'user', 'conf',));
    }

    public function menu()
    {
        $user = request()->user();
        $conf = getCurrentConf();
        if (!$conf->exists()) return goHome('error', 'Conference Registration not Available');
        $menu = $conf_pay = $user->conf_pays->where('conference_id', $conf->id)->first();

        return view('conf.menu.create', compact('menu'));
    }

    public function register()
    {
        return view('conf.menu.create');
    }

    public function hotels()
    {
        return view('conf.hotels');
    }

    public function ticket()
    {
        if (!getCurrentConf()->exists()) return goHome('error', 'Conference Registration not Available');
        $conf_pay = getPaidConference();
        if ($conf_pay->status) {
            if (file_exists($file = storage_path().'/app/public/'.$conf_pay->id.'.pdf')) {
                return response()->download($file, 'ticket.pdf');
            } else {
                dispatch(new ProcessTickets(request()->user()));
                return response()->download(storage_path().'/app/public/'.$conf_pay->id.'.pdf', 'ticket.pdf');
            }
        } else {
            return $this->verifyPay($conf_pay);
        }
    }

    public function conf_pay(ConfPay $conf_pay)
    {
        return view('conf.conf_pay', compact('conf_pay'));
    }

    public function payback(Request $request)
    {
        $user = request()->user();
        $conf_pay = getPaidConference();
        if (!$conf_pay->status) return $this->verifyPay($conf_pay);
        dispatch(new ProcessTickets($user));
        // return redirect()->action('MenuController@index')->with('success', 'Thank you. Payment was Successful. Kindly fill out your menu preference.');
        return goHome('success', 'Thank you. Registration complete. Check email for ticket');
    }

    public function pay(Request $request)
    {
        $user = request()->user();
        $conf = getCurrentConf();
        if (!$conf->exists()) return goHome('error', 'Conference Registration not Available');

        $conf_pay = $user->conf_pays->where('conference_id', $conf->id)->first();
        $amount = isExempted() ? 0.00 : confAmount($user->age()) * 1.031;
        // dd($conf_pay);
        if (!$conf_pay) { // if no conf_pay exists; create one
            $conf_pay = ConfPay::create(
                $request->merge([
                    'conference_id' => getCurrentConf()->id,
                    'user_id'       => $user->id,
                    'bar_number'    => $user->bar_number,
                    'amount'        =>  $amount,
                ])->all()
            );
            $this->qrImage($user, $conf_pay->id, route('conf_pay', $conf_pay->id));
        } else { // if no conf_pay exists; create one
            $conf_pay->update(
                $request->merge([
                    'conference_id' => getCurrentConf()->id,
                    'user_id'       => $user->id,
                    'bar_number'    => $user->bar_number,
                    'amount'        =>  $amount,
                ])->all()
            );
        }

        if ($conf_pay) {
            if ($conf_pay->status == 1) return goHome('success', 'Menu Updated');
            if(isExempted()) {
                $conf_pay->status = 1; $conf_pay->save();
                return redirect()->action('ConferenceController@payback');
            }
            if ($conf_pay && $conf->url) return $this->verifyPay($conf);
        } else {
            $conf_pay = ConfPay::update([
                'user_id'           =>  $user->id,
                'bar_number'        =>  $user->bar_number,
                'conference_id'     =>  $conf->id
            ]);
        }

        $conf_pay->update(['url' => $this->makePayment($conf_pay->id, $amount, '&type=conf_pay', $conf->title )]);

        return redirect($conf_pay->url);
    }

    public function genQr()
    {
        $m_array = ['3238', '4695', '4701', '4683', '5827', '4786', '3283', '4336', ];

        foreach ($m_array as $post) {
            $m_conf = ConfPay::where('bar_number', $post)->first();
            if (! $m_conf) {
                $m_conf = ConfPay::create([
                    'bar_number'	=> $post,
                    'status'		=> 1,
                ]);
            }
            $m_conf->conference_id = 'c1e82bc0-9ca4-11e9-a345-73648e57ddbf';
            $m_conf->notes = 'System Manual Payment Approval';
            $m_conf->status = 1; $m_conf->save();
        }

        $conf_pays = ConfPay::all();

        foreach ($conf_pays as $conf_pay) {
            if (file_exists(public_path('uploads/qr/'.$conf_pay->id.'.jpg'))) continue;
            $lawyer = getLawyer($conf_pay->bar_number);
            $this->qrImage($lawyer, $conf_pay->id, route('conf_pay', $conf_pay->id));
        }
        return "Done";
    }

    public function qrImage($user, $file_name, $url = '')
    {
        $details = "Name: " . $user->fullName() ?: 'Not Specified';
        $details .= "\nBar #: " . $user->bar_number ?: 'Not Specified';
        $details .= "\nChambers: " . $user->chamber_name ?: 'Not Specified';
        $details .= "\nUrl: " . $url;

        $qr_img = QrCode::format('png')->size(250)->generate(nl2br($details));

        $img = Image::make($qr_img)->save(public_path('/uploads/qr/'. $file_name .'.jpg'), 100);
        return true;
    }

    public function outline()
    {
        $user = request()->user();
        $conf_count = confReg2021($user->bar_number);
        return $conf_count ? view('conf.outline') : goHome('error', 'You are not permitted to view this page');
    }
}
