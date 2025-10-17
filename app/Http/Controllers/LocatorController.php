<?php

namespace App\Http\Controllers;

use App\User;
use App\Locator;
use App\eChambers;
use App\Mail\ContactLawyer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use DB;

class LocatorController extends Controller
{
    public function index()
    {
        return view('locator.index');
    }

    public function chambers()
    {
        // if(!isGlc()) return goHome('error', 'You are not allowed to perform this action');

        $chambers = new eChambers;

        if(request()->filled('q')) {
            $chambers = $this->findChambers(request()->q);
        }
        $seed = (int) date("Ymdhi") - ((int) date("Ymdhi") % 3);

        $chambers = $chambers->where('status', 1)->inRandomOrder($seed)->paginate(10);

        return view('locator.chambers', compact('chambers'));
    }

    public function showChambers(eChambers $chambers)
    {
        // if(!isGlc()) return goHome('error', 'You are not allowed to perform this action');
        $members = array_keys(c_members($chambers) ?? []);
        $juniors = array_keys(c_juniors($chambers) ?? []);
        return view('locator.chambers_profile', compact('chambers', 'juniors', 'members'));
    }

    public function lawyers()
    {
    	$lawyers = new User;

        if (request()->filled('qch')) {
            $lawyers = $lawyers->whereHas('whitelist', function($qmg) {
                $ch_keys = [];
                $qch = request()->qch;

                $m_chs = $this->findChambers($qch);

                foreach($m_chs->get() as $m_ch) {
                    foreach(array_keys($m_ch->members['members'] ?? []) as $ark) {
                        if(inGoodStanding($ark)) {
                            array_push($ch_keys, $ark);
                        }
                    }
                    foreach(array_keys($m_ch->juniors['juniors'] ?? []) as $jun) {
                        if(inGoodStanding($jun)) {
                            array_push($ch_keys, $jun);
                        }
                    }
                }

                $ch_keys = array_unique($ch_keys);

                $qmg->whereIn('bar_number', $ch_keys);
            });
        }

        if (request()->filled('year')) {
            $lawyers = $lawyers->whereHas('whitelist', function($q) {
                $r = request()->y;
                $r = $r == 'older' ? '<=' : ($r == 'younger' ? '>=' : '=');
                $q->whereYear('date_of_call', $r, request()->year);
            });
        }
        if(request()->filled('q')) {
            $lawyers = $lawyers->whereHas('whitelist', function($qrs) {
                $qs = request()->q;

                $names = explode(" ", $qs);
                $q_string = '';

                for ($i=0; $i < count($names); $i++) {
                    if ($i > 0) $q_string .= ' AND ';
                    $q_string .= "concat(first_name, last_name) like '%".$names[$i]."%'";
                }

                $qrs->whereRaw($q_string);
            });
        }
    	if (request()->filled('region')) $q[] = ['p_region', request()->region];
    	if (request()->filled('p_area')) $q[] = ['practice_areas', 'like', '%"'.request()->p_area.'"%'];
        if (request()->filled('gender')) $q[] = ['gender', request()->gender ];
        $seed = (int) date("Ymdhi") - ((int) date("Ymdhi") % 3);

            $lawyers = $lawyers->where($q ?? [])->gStanding()->inRandomOrder($seed)->paginate(10);

        return view('locator.lawyers', compact('lawyers'));
    }

    public function profile(User $lawyer)
    {
    	$p_areas = (json_decode($lawyer->practice_areas))->practice_areas ?? [];
    	$p_regions = (json_decode($lawyer->practice_regions))->practice_regions ?? [];
    	// dd($p_areas);
        $lawyer->location = $lawyer->p_region;
        $lawyer->enrolment_date = $lawyer->whitelist->date_of_call;
    	return view('locator.profile', compact('lawyer', 'p_areas', 'p_regions'));
    }

    public function contact(User $lawyer, Request $request)
    {
        $this->validate($request, [
            'g-recaptcha-response' => 'required|captcha',
        ]);
        Mail::to($lawyer->email)->send(new ContactLawyer($request, $lawyer));
        return redirect()->back()->with('success', 'Thank you. Your email has been sent successfully');
    }

    public function findChambers($q)
    {
        $chambers = new eChambers;

        $names = explode(" ", $q);
        $q_string = '';

        for ($i=0; $i < count($names); $i++) {
            if ($i > 0) $q_string .= ' AND ';
            $q_string .= "name like '%".$names[$i]."%'";
        }

        return $chambers->whereRaw($q_string)->where('status', 1);
    }
}
