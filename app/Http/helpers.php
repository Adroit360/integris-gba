<?php

use App\Dues;
use App\User;
use App\Order;
use App\Exempt;
use App\Product;
use App\Chambers;
use App\eReceipt;
use App\BlackList;
use App\eChambers;
use App\gChambers;
use App\Greenlist;
use App\WhiteList;
use \Carbon\Carbon;
use App\BarredList;
use App\ManualDues;
use App\Transaction;
use App\FlightBooking;
use App\PupilApprover;
use App\LegalDepartment;
use App\PrivatePractice;
use App\ViewGoodStanding;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

function practiceAreas()
{
	return [1 => 'Administrative Law', 'Admiralty and Maritime Law', 'Advertising', 'Agency, Distribution and Licensing', 'Antitrust and Competition', 'Arbitration, Dispute Resolution & Mediation', 'Aviation and aerospace', 'Banking Law', 'Biotechnology', 'Business Crime', 'Charities and Foundations', 'Civil Rights', 'Commercial Law', 'Commercial Property', 'Communications Law', 'Constitutional Law', 'Construction Law', 'Contracts', 'Corporate Law', 'Criminal Law', 'Cultural Property', 'Customs and Excise', 'Debt and creditor', 'Election Campaign & Political', 'Employment Benefits', 'Energy', 'Entertainment and Sports', 'Environmental Law', 'European Union Law', 'Family Law', 'Finance', 'Foreign Investment', 'Franchising', 'General Practice', 'Government', 'Government Contracts', 'Health and safety', 'Human Rights Law', 'Immigration and Nationality', 'Information Technology (IT) Law', 'Insolvency, Liquidation & Corporate Rescue', 'Insurance and Re-Insurance', 'Intellectual Property Law', 'International Law', 'International Trade', 'Internet Law', 'Investment Companies, Funds and Trusts', 'Labour and Employment', 'Legal Malpractice', 'Litigation', 'Medicine and Ethics', 'Mergers and Acquisitions', 'Natural Resources', 'Pensions', 'Personal Injury', 'Practice Management and Development', 'Products Liability', 'Professional Liability', 'Project Finance', 'Real Estate', 'Securities', 'Taxation', 'Technology & Science', 'Transportation', 'Trusts and Estates', 'Zoning, Planning and Land Use', 'Chieftaincy', 'National Security Law', 'Cyber Law', 'Maritime Law'];
}

function ghRegions()
{
	return [1 => 'Greater Accra', 'Ashanti', 'Central', 'Volta & Oti', 'Bono, Bono East & Ahafo', 'Eastern', 'Western & Western North', 'Northern, Savannah & North East', 'Upper West', 'Upper East'];
}
function ghRegionsAbbr()
{
	return [1 => 'GAR', 'ASH', 'CEN', 'VOL', 'BAR', 'ESR', 'WSR', 'NOR', 'UWR', 'UER'];
}

function honorifics()
{
	return [1 => 'Mr','Mrs','Miss','Ms','Dr','Prof','Rev', 'Fr', 'Lady', 'Sir', 'Lawyer', 'Judge', 'Justice', 'Hon'];
}

function errorClass($var, $errors)
{
	return $errors->has($var) ? ' c-input--danger' : '';
}
function errorText($var, $errors)
{
	if ($errors->has($var)){
	    return '<small class="c-field__message u-color-danger">
	        <i class="fa fa-times-circle"></i>'.$errors->first($var).'
	    </small>';
	} else {
		return '';
	}
}

function inGreenList()
{
	return Greenlist::where('bar_number', Auth::user()->bar_number)->exists();
}

function inBlackList($bn = null)
{
    $blist = BlackList::where('bar_number', $bn ?? request()->user()->bar_number)->first();
    if (!$blist) return false;
    if (is_null($blist->resume_date)) return true;
    if ($blist->resume_date > now()) return true;
    return false;
}

function inWhiteList()
{
	return WhiteList::where('bar_number', Auth::user()->bar_number)->exists();
}

function isPupil()
{
	$bar_number = Auth::user()->bar_number;
    $pupil = \App\PupilList::where('bar_number', Auth::user()->bar_number)->first();
    if (!is_null($pupil)) {
        if ($pupilage = \App\Pupil::where('bar_number', $bar_number)->first()) {
            if ($pupilage->status == 6 && $pupilage->paid) {
                return false;
            }
        }
        return true;
    }
    return false;
}

function fullName($model_name)
{
	return $model_name->title . ' ' . $model_name->first_name . ' ' . $model_name->last_name;
}

function goHome($status = '', $message = '')
{
	return redirect()->route('home')->with($status, $message);
}

function getChambers($num)
{
    return gChambers::where('cert_number', str_replace(' ', '', $num))->first();
}

function isChambersHead(eChambers $ch, $b_num)
{
    return $ch->where('head', $b_num)->orWhere('deputy', $b_num)->exists();
}

function isChambersMember(\App\ViewEChambers $ch, $b_num)
{
    return array_key_exists($b_num, c_members($ch));
}

function whichChambers($bar_n, $type = null)
{
    $chambers = eChambers::whereNotNull("members->members->{$bar_n}")->orwhereNotNull("juniors->juniors->{$bar_n}")->get();
    if ($type) {
        $chambers = $chambers->where('type', $type);
    }
    return $chambers->first();
}

function newChambers($num)
{
    return \App\ViewEChambers::where('cert_number', str_replace(' ', '', $num))->first();
}

function getLawyer($bar_number)
{
	return WhiteList::where('bar_number', $bar_number)->first();
}

function userLawyer($bar_number)
{
    return User::where('bar_number', $bar_number)->first();
}

function concatLawyers($model, $column, $head)
{
    $concat = '';
    $lawyers = $model->$column[$column] ?? [];
    foreach (array_keys($lawyers) as $lawyer)
        $concat .= getLawyer($lawyer)->fullName() . ' (' .getLawyer($lawyer)->bar_number . '), ';
    return $concat;
}

function modelName()
{
	return [
		'chambers' 		=> 	'\\App\\PrivatePractice',
		'legal_dept' 	=> 	'\\App\\LegalDepartment'
	];
}

function pupilageStatus()
{
	return ['Not Submitted', 'Submitted. Pending Acceptance by Master/Mistress', 'Submitted. Pending Acceptance by GLC', 'Accepted. Pending Application for Completion', 'Completion Submitted. Pending Approval by Master/Mistress', 'Completion Submitted. Pending Approval by GLC', 'Pupilage Completion Approved'];
}

function chambersStatus()
{
	return ['Not Submitted', 'Pending Documentation Approval', 'Pending Inspection', 'Pending GLC Approval', 'Pending Payment'];
}

function chambersButtons()
{
	return [ 1 => 'Accept', 'Submit Report', 'Approve'];
}

function isSeniorLawyer()
{
	return date('Y') - Auth::user()->age() >= 7;
}

function isGoodLawyer($bar_number)
{
    if (WhiteList::where('bar_number', $bar_number)->doesntExist() || BarredList::where('bar_number', $bar_number)->exists() || BlackList::where('bar_number', $bar_number)->exists()) {
        return false;
    }
    return true;
}

function isBarred($bar_number)
{
    return BarredList::where('bar_number', $bar_number)->exists();
}

function isPupilApprover()
{
	return PupilApprover::where('bar_number', Auth::user()->bar_number)->exists();
}

function isChambersApprover()
{
	return PupilApprover::where('bar_number', Auth::user()->bar_number)->exists();
}

function hasPupils()
{
	return Auth::user()->pupils->count();
}

function theDate($date)
{ // format if mysql_date_format
    $m_d_f = "/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/";
    return (preg_match( $m_d_f, $date)) ? Carbon::parse($date)->format('d/m/Y') : $date;
}

function convDate($date = 0)
{
    return (!$date) ? '' : date('Y-m-d', strtotime(str_replace('/', '-', $date)));
}

function echambersUploads()
{
	return [
		'reg' => 'RGD Certificates and Forms (Form 3A-Unlimited Company, Form B - Act 152, Form A- Business Name)',
		'vat' => 'VAT Registration Certificate',
		'ssnit' => 'SSNIT Registration Certificate',
        'evidence' => "Evidence of Client's Account (Copy of blank cheque/ Letter of confirmation from Bankers)",
	];
}

function uploadFileRules()
{
	return 'required|file|mimes:jpeg,png,jpg,pdf,doc,docx|max:3072';
}

function uploadFileMessage()
{
	return 'Uploaded files must be an Image (.jpg, .jpeg), Word (.doc, .docx) or PDF (.pdf) and should not exceed 3MB';
}





/* Admin Side */

function _lawyerLinks()
{
    return [
        'whitelist' =>  [
        	'class'	=> WhiteList::class,
        	'trans'	=> 'White List',
            'remove' => ['age'],
            'show_btns' => ['add', 'edit', 'upload'],
        ],
        // 'cle' =>  [
        //     'class' => \App\Cle::class,
        //     'trans' => 'CLE',
        //     'edit_fields' => ['bar_number', 'hours'],
        //     'show_btns' => ['add', 'edit', 'upload'],
        // ],
        'blacklist' =>  [
        	'class'	=> BlackList::class,
        	'trans'	=> 'Black List',
            'notreq' => ['resume_date'],
            'show_btns' => ['add', 'edit', 'upload'],
        ],
        'dues_exempt' =>  [
            'class' => \App\DuesExempt::class,
            'trans' => 'Dues Exempt',
            'show_btns' => ['add', 'edit', 'upload'],
        ],
        'dept_exempt' =>  [
            'class' => \App\DeptExempt::class,
            'trans' => 'Dept. Dues Exempt',
            'show_btns' => ['add', 'edit', 'upload'],
        ],
        'glist' =>  [
        	'class'	=> \App\Glist::class,
        	'trans'	=> 'Manual Green List',
            'show_btns' => ['add', 'edit', 'upload'],
        ],
        'barredlist' =>  [
            'class' => \App\BarredList::class,
            'trans' => 'Barred List',
            'notreq' => ['disbar_date'],
            'show_btns' => ['add', 'edit', 'upload'],
        ],
        'pupillist' =>  [
        	'class'	=> \App\ViewPupilList::class,
            'upclass' => \App\PupilList::class,
        	'trans'	=> 'Pupils List',
            'edit_fields' => ['bar_number'],
            'show_btns' => ['add', 'edit', 'upload'],
        ],
    ];
}

function _userLinks()
{
	return [
		'lawyers' 	=>  [
            'class' => \App\ViewUser::class,
        	'upclass' => \App\User::class,
            'trans'	=> 'Lawyers',
            'edit_fields' => ['bar_number', 'username', 'email', 'phone'],
            'show_btns' => ['role', 'edit', 'change_pass', 'deluser']
        ],
        'pupils' =>  [
        	'class'	=> \App\ViewPupil::class,
            'upclass' => \App\Pupil::class,
        	'trans'	=> 'Pupil',
        	'edit'	=> 'bar_number',
            'edit_fields' => ['start_date', 'end_date'],
            'show_btns' => ['delpost', 'edit'],
        ],
		'glc-approvers' =>  [
        	'class'	=> \App\PupilApprover::class,
        	'trans'	=> 'GLC Approver',
            'show_btns' => ['add', 'edit', 'upload'],
        ],
    ];
}

function _chamberLinks()
{
	return [
		// 'pupil-chambers' =>  [
  //       	'class'	=> \App\PupilChambers::class,
  //       	'trans'	=> 'Pupil Chamber',
  //           'show_btns' => ['add', 'edit', 'upload'],
  //       ],
		// 'approved-chambers' =>  [
        // 	'class'	=> \App\gChambers::class,
        // 	'trans'	=> 'Approved Chambers',
        //     'show_btns' => ['add', 'edit', 'upload'],
        // ],
		// 'chambers' =>  [
  //       	'class'	=> \App\PrivatePractice::class,
  //       	'trans'	=> 'Private Practice',
  //           'show_btns' => ['add', 'edit', 'upload'],
  //       ],
		// 'legal-depts' =>  [
  //       	'class'	=> \App\LegalDepartment::class,
  //       	'trans'	=> 'Legal Department',
  //           'show_btns' => ['add', 'edit', 'upload'],
  //       ],
		'mchambers' =>  [
        	'class'	=> \App\ViewGchambers::class,
        	'trans'	=> 'Manual Chambers',
            'remove' => ['head', 'deputy'],
            'show_btns' => ['add', 'edit'],
        ],
        'echambers' =>  [
            'class' => \App\ViewEChambers::class,
            'trans' => 'Chambers / Legal Department',
            'upclass' => \App\eChambers::class,
            'show_btns' => ['edit', 'files', 'details', 'delpost'],
        ],
    ];
}

function _confLinks()
{
	return [
		'conference' =>  [
            'class'	=> \App\ViewConfReg::class,
            'trans'	=> 'Conf. Registration',
        ],
        'confexempts' =>  [
            'class' => \App\ConfExempt::class,
            'trans' => 'Conference Exempts',
            'show_btns'  => ['add', 'edit', 'upload'],
        ],
        'oldconf' =>  [
            'class' => \App\ViewConf::class,
            'upclass' => \App\ConfPay::class,
            'trans' => 'Old Conf. Registration',
        ],
        'food' =>  [
            'class' => \App\Food::class,
            'trans' => 'Food',
            'remove' => ['deleted_at'],
            'show_btns' => ['add', 'edit', 'delpost'],
        ],
        'tour' =>  [
            'class' => \App\Tour::class,
            'trans' => 'Tours',
            'remove' => ['deleted_at'],
            'show_btns' => ['add', 'edit', 'delpost'],
        ],
    ];
}

function _payLinks()
{
    return [
        'biometrics' =>  [
            'class' => \App\ViewBiometric::class,
            'upclass' => \App\Biometric::class,
            'trans' => 'Biometric Payment',
            'show_btns'  => ['cash'],
        ],
        'orders' =>  [
            'class' => \App\ViewOrder::class,
            'upclass' => \App\Order::class,
            'trans' => 'All Orders',
            'edit_fields' => ['notes'],
            'show_btns'  => ['cash', 'edit', 'new_cert', 'delpost'],
        ],
        'shop' =>  [
            'class' => \App\ViewShop::class,
            'upclass' => \App\Order::class,
            'trans' => 'Shop Orders',
            'edit_fields' => ['notes'],
            'show_btns'  => ['cash', 'edit'],
        ],
        'shop_products' =>  [
            'class' => \App\Shop::class,
            'upclass' => \App\Shop::class,
            'trans' => 'Shop Products',
            // 'edit_fields' => ['notes'],
            'show_btns'  => ['edit'],
        ],
        'products' =>  [
            'class' => \App\ViewProduct::class,
            'upclass' => \App\Product::class,
            'remove' => ['meta'],
            'notreq' => ['start_date', 'end_date'],
            'edit_fields' => ['amount'],
            'show_btns'  => ['product_orders', 'edit', 'subprods'],
        ],
        'hotels' =>  [
            'class' => \App\ViewSubprods::class,
            'upclass' => \App\SubProduct::class,
            'remove' => ['type'],
            'edit_fields' => ['name', 'qty', 'amount', 'details', 'product_id'],
            'show_btns' => ['add', 'edit', 'delpost'],
            'display' => false,
            'default' => ['product_id' => '']
        ],
        'dues' =>  [
            'class' => \App\ViewDues::class,
            'upclass' => \App\Dues::class,
            'trans' => 'Old Dues Payment',
            'show_btns'  => ['cash'],
        ],
        'good_standing' =>  [
            'class' => \App\ViewGoodStanding::class,
            'trans' => 'Good Standing',
        ],
        'licenses' =>  [
            'class' => \App\ViewLicense::class,
            'upclass' => \App\License::class,
            'trans' => "Old Solicitor's License",
            'show_btns'  => ['cash', 'cert'],
        ],

        '2018_2019_licenses' =>  [
            'class' => \App\ViewOldLicense::class,
            'upclass' => \App\License::class,
            'trans' => "2018/2019 Solicitor's License",
        ],

        'old_chambers' =>  [
            'class' => \App\ViewOldLicense::class,
            'upclass' => \App\License::class,
            'trans' => "Old Chambers",
        ],
        // 'pupilage' =>  [
        //     'class' => \App\ViewPupilPay::class,
        //     'upclass' => \App\Pupil::class,
        //     'trans' => "Pupilage Fees",
        //     'show_btns'  => ['cash', 'cert'],
        // ],
        'dues-license' =>  [
            'class' => \App\ViewGoodStanding::class,
            'trans' => "Old Dues + License",
        ],
        'payments' =>  [
            'class' => \App\ViewPayment::class,
            'trans' => "Old All Payment",
        ],
    ];
}

function _adminLinks()
{
    return [
        'users' =>  [
            'class' => \App\ViewAdmin::class,
            'upclass' => \App\User::class,
            'trans' => "Admin Users",
            'show_btns' => ['role']
        ],
        'fees' => [
            'class' => \App\ViewTransaction::class,
            'upclass' => \App\Transaction::class,
            'show_btns' => ['edit'],
        ],
    ];
}

function _exportsLinks()
{
    return [
        'prefix' => ['name' => 'exports/'],
        'gs' => [
            'class' => new \App\Exports\GoodLawyersExport,
            'trans' => 'Reg. Lawyers',
        ],
        'all' => [
            'class' => new \App\Exports\LawyersExport,
            'trans' => 'Good Standing'
        ],
        'alch' => [
            'class' => new \App\Exports\RegChambersExport,
            'trans' => 'Reg. Chambers'
        ],
        'ch_members' => [
            'class' => new \App\Exports\ChambersMembersExport,
            'trans' => 'Chambers Members'
        ],
        'ch_juniors' => [
            'class' => new \App\Exports\ChambersJuniorsExport,
            'trans' => 'Chambers Juniors'
        ],
    ];
}

function _adminModels() { // class, trans, edit, remove, only, rembtn

    $role_id = request()->user()->role_id;

    $merged = array_merge(_lawyerLinks(), _userLinks(), _chamberLinks(), _payLinks(), _adminLinks(), _confLinks(), _exportsLinks());
    if ($role_id < 2) {
        foreach ($merged as $key => $value) {
            $merged[$key]['show_btns'] = [];
        }
    }
    if ($role_id != 3) unset($merged['glc-approvers']);
    if ($role_id != 3) unset($merged['fees']);

    return $merged;
}

function _rem_columns() {
    return ['created_at', 'updated_at', 'uuid', 'product_id'];
}

function _rels() {
    return [
        'region_id' => ['region', ghRegions()],
        'ctype_id'  => ['type', [1 => 'Chambers', 'Legal Dept']],
    ];
}

function _roles() {
    return ['No Role', 'Level 1', 'Level 2', 'Super Admin'];
}

function _dataModels() {
	return ['pupils', 'echambers', 'users', 'dues', 'licenses', 'payments',];
}

function _caseConv($content) {
	return str_replace('_', ' ', title_case($content));
}

function _arrayRemoveValues($my_array, $rem_array){
    foreach ($rem_array ?? [] as $rem) {
        if (($key = array_search($rem, $my_array)) !== false)
            unset($my_array[$key]);
    }
    return $my_array;
}

function _getTableColumns($model, $merge = true)
{
    $columns = Schema::getColumnListing((new $model['class'])->getTable());

    if ($merge) {
        foreach (array_merge(_rem_columns() ?? [], $model['remove'] ?? []) as $rem) {
            if (($key = array_search($rem, $columns)) !== false)
            unset($columns[$key]);
        }

        if ($model['only'] ?? []) $columns = $model['only'];

        foreach ($model['add'] ?? [] as $col_add) {
            array_splice($columns, 1, 0, $col_add);
        }
    }

    return $columns;
}

function getEditFields($model)
{
    $the_model = $model['upclass'] ?? $model['class'];
    $columns = Schema::getColumnListing((new $the_model)->getTable());
    return array_intersect($model['edit_fields'], $columns);
}

function _amount($name) {
    return \App\Transaction::where('name', $name)->first()->amount ?? 0;
}

function moneyFormat($amount){
    return number_format($amount, 2, '.', ',');
}

function random_dec($min, $max, $decimals = 0) {
    $scale = pow(10, $decimals);
    return mt_rand($min * $scale, $max * $scale) / $scale;
}

function payCall()
{
    return [
        'dues'  => \App\Dues::class,
        'conf_pay'  => \App\ConfPay::class,
        'license'   => \App\License::class,
        'pupilage'  => \App\Pupil::class,
        'echambers' => \App\eChambers::class,
        'chambers' => \App\Chambers::class,
        'legal_dept' => \App\Chambers::class,
        'biometric' => \App\Biometric::class,
        'orders' => \App\Order::class,
    ];
}

function getCurrentConf()
{
    return \App\Conference::current();
}

function getPaidConference()
{
    return request()->user()->conf_pays->where('conference_id', getCurrentConf()->id)->first();
}

function getUserMenu()
{
    return request()->user()->menus->where('conference_id', getCurrentConf()->id)->first();
}

function confAmount($year = null, $product = null)
{
    $age = request()->user()->age();
    $product = $product ?? getProduct('conference', $year ?? date('Y'));
    $fees = $product->meta['fees'];
    // dd($fees);
    if ($age < 2) $amount = $fees['less_than_two'];
    elseif (in_array($age, range(2,4))) $amount = $fees['less_than_five'];
    elseif (in_array($age, range(5,9))) $amount = $fees['less_than_ten'];
    else $amount = $fees['others'];

    return $amount;
}

function getMenu()
{
    return \App\Food::pluck('name', 'id')->toArray();
}

function getTours()
{
    return \App\Tour::pluck('name', 'id')->toArray();
}

function getTransports()
{
    return [1 => 'Flight', 'Road', 'Personal transport'];
}

function dayNames()
{
    return ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
}

function duesAmount()
{
    $year = request()->user()->age();

    if ($year <= 4) {
        $transaction = Transaction::where('name', 'dues_one')->first();
    } elseif ($year <= 9) {
        $transaction = Transaction::where('name', 'dues_two')->first();
    } else {
        $transaction = Transaction::where('name', 'dues_three')->first();
    }

    return $transaction->amount;
}
function foodName($food)
{
    return \App\Food::find($food)->name;
}

function specialDiets()
{
    return [1 => 'Vegetarian', 'No pepper', 'No salt', 'No Spices'];
}

function paidDues()
{
    $user = request()->user();
    $dues = \App\Dues::where('bar_number', $user->bar_number)->first();
    return $dues && $dues->status ? true : false;
}

function locatorSettings()
{
    return ['bar_number', 'email', 'date_of_birth', 'gender', 'location', 'enrolment_date', 'academic_q', 'phone', 'phone_sec', 'practice_areas'];
}

function locCat()
{
    return ['public', 'lawyers', 'GLC'];
}

function getSetting($setting, $user = 0)
{
    if ($user) {
        return $user->settings()->get($setting);
    }
    return request()->user()->settings()->get($setting);
}

function getAdminSetting($name, $key)
{
    $admin_setting = \App\Setting::where('name', $name)->first();
    return $admin_setting ? $admin_setting->settings()->get($key) : null;
}

function hasSetting($setting, $user = 0)
{
    if ($user) {
        return $user->settings()->has($setting);
    }
    return request()->user()->settings()->has($setting);
}

function disabledSetting($setting, $cat = '') {
    return (in_array($setting, ['date_of_birth', 'email']) && $cat == 'public') ? true : false;
}

function showSetting($setting, $user = 0)
{
    return !getSetting($setting, $user) && hasSetting($setting, $user);
}

function isGlc()
{
    return PupilApprover::where('bar_number', request()->user()->bar_number ?? null)->exists();
}

function isExempted()
{
    return Exempt::where('bar_number', request()->user()->bar_number)->exists();
}

function adminSetting($setting, $key)
{
    $adminSettings = \App\Setting::where('name', $key)->first()->settings();
    return !$adminSettings->get($setting) && $adminSettings->has($setting);
}

function upperSnake($str)
{
    return ucwords(str_replace("_", " ", $str));
}

function goodStanding($bn = null)
{
    $bn = $bn ?? request()->user()->bar_number;
    return ManualDues::where('bar_number', $bn)->exists() || Dues::where(['bar_number' => $bn, 'status' => 1])->exists();
}

function bioAmount()
{
    return 50;
}

function payDesc()
{
    return [
        'biometric' => 'Biometric Registration',
    ];
}

function gbaFees() {
    // $amount = Transaction::where('name', 'solicitors')->first()->amount;
    $amount = Greenlist::where('bar_number', Auth::user()->bar_number)->first()->amount;
    return [
        'solicitors' => [
            'amount'    => (int) $amount,
            'fees'      => $amount * 0.031,
            'f_amount'  => $amount * 1.031,
            'desc'      => '2020 Solicitor\'s License Renewal'
        ],
    ];
}

function oldLicense()
{
    return DB::table('licenses_bk')->where(['user_id' => request()->user()->id, ['cert_number', '<>', '']])->first() ?? null;
}

function excelImportIgnore()
{
    return ['id', 'created_at', 'updated_at', 'age'];
}

function getRegion($r)
{
    return \App\Region::find($r) ?? null;
}

function getProduct($p_type, $year = null)
{
    return \App\Product::where([
        'post_type'  => $p_type,
        'year'  => $year ?? date('Y')
    ])->first();
}

function certOrders()
{
    return ['chambers', 'pupilage', 'license'];
}

function chambersBeforeOrder()
{
    return ['dues', 'regdues', 'conference', 'hotel'];
}

function backOrders()
{
    return ['pupilage', 'chambers', 'hotel', 'flight'];
}

function getRegOrder($p_id, $b_num, $reg)
{
    return Order::where([
        'bar_number' => $b_num,
        'product_id' => $p_id,
        'meta->region' => $reg
    ])->first();
}

function getSubOrder($b_num, $prod_id, $post_id)
{
    return Order::where([
        'bar_number' => $b_num,
        'product_id' => $prod_id,
        'post_id' => $post_id
    ])->first();
}

function makeEReceipt($order_id)
{
    return eReceipt::firstOrCreate(['order_id' => $order_id]);
}

function inGoodStanding($bn = null)
{
    return ViewGoodStanding::where('bar_number', $bn ?? request()->user()->bar_number)->exists();
}

function _fieldTypes() {
    return [
        'disbar_date' => 'date',
        'suspend_date' => 'date',
        'resume_date' => 'date',
        'date_of_call' => 'date',
        'post_date' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
        'submit_date' => 'date',
        'contract_date' => 'date',
        'completion_date' => 'date',
        'amount' => 'money',
        'product_id' => 'hidden',
        'details' => 'textarea',
        'qty' => 'number'
    ];
}

function c_members($chambers)
{
    return $chambers->members['members'] ?? [];
}

function c_juniors($chambers)
{
    return $chambers->juniors['juniors'] ?? [];
}

function ch_juniors($chambers)
{
    return $chambers->ch_juniors['ch_juniors'] ?? [];
}

function duesProdText()
{
    return [
        'national' => [
            'dues_one' => 'National < 5 years',
            'dues_two' => 'National < 10 years',
            'dues_three' => 'National < 10 years',
        ],
        'regional' => ghRegions()
    ];
}

function roleTwo()
{
    return [
        'edit' => ['mchambers', 'lawyers', 'echambers', 'products'],
        // 'delpost' => ['echambers', 'orders'],
        'details' => ['echambers'],
        'change_pass' => ['lawyers'],
        'product_orders' => ['products'],
    ];
}

function rolePermit($user_role, $role_action)
{
    return $user_role > 2 || (
        in_array(request('post'), roleTwo()[$role_action] ?? []) && $user_role == 2
    );
}

function hotelCount($post_id)
{
    return Order::where('post_id', $post_id)->where('status', 1)->count();
}

function isHotelAvailable($post_id)
{
    $hotel = \App\SubProduct::find($post_id);
    if ($hotel) $h_qty = $hotel->qty;
    return ($h_qty ?? 0) > hotelCount($post_id);
}

function inString($string, $word)
{
    return (strpos($string, $word) !== false) ? true : false;
}

function payRef($url = '')
{
    $u_path = parse_url($url)['path'];
    $access_code = ltrim($u_path, '/');
    $paystack = \App\Paystack::where('access_code', $access_code)->first();
    return $paystack->reference ?? '';
}

function gbaTours()
{
    return [
        'Tour 1' => 'Navrongo Minor Basilica, Paga Crocodile Pond, Pikworo Slave Camp',
        'Tour 2' => 'Sirigu Women’s Pottery and Art (SWOPA)',
        'Tour 3' => 'Tengzug Shrines /Bongo Azudoo',
        'Tour 4' => 'Rice Valleys and Tono Project',
        'None'  => 'None'
    ];
}

function nonLawyers()
{
    return ['Adm1', 'Adm2', 'Adm3', 'Adm4', 'Ins1', 'Ins2', 'Dev1', 'Dev2'];
}

function flightAvailability($category, $type, $getcount = null)
{
    $total = getAdminSetting('transactions', 'flight');
    $count = FlightBooking::where($category, $type)->where('status', 1)->count();
    if ($getcount) return $count < $total;
    return $count;
}

function flightDetails()
{
    // $total = getAdminSetting('transactions', 'flight');

    $totalarrivalFriday = getAdminSetting('transactions', 'flight.arrivalFriday');
    $totalarrivalSaturday = getAdminSetting('transactions', 'flight.arrivalSaturday');
    $totaldepartureSaturday = getAdminSetting('transactions', 'flight.departureSaturday');
    $totaldepartureSunday = getAdminSetting('transactions', 'flight.departureSunday');

    $arrivalFriday = flightAvailability('arrival', 'Friday');
    $arrivalSaturday = flightAvailability('arrival', 'Saturday');
    $departureSaturday = flightAvailability('departure', 'Saturday');
    $departureSunday = flightAvailability('departure', 'Sunday');

    return [
        'departureStatus' => $departureSunday < $totaldepartureSunday && $departureSaturday < $totaldepartureSaturday,
        'arrivalStatus' => $arrivalFriday < $totalarrivalFriday && $arrivalSaturday < $totalarrivalSaturday,
        'departureSunday' => [
            'count' => $departureSunday,
            'status' => $departureSunday < $totaldepartureSunday,
            'remaining' => $totaldepartureSunday - $departureSunday
        ],
        'departureSaturday' => [
            'count' => $departureSaturday,
            'status' => $departureSaturday < $totaldepartureSaturday,
            'remaining' => $totaldepartureSaturday - $departureSaturday
        ],
        'arrivalFriday' => [
            'count' => $arrivalFriday,
            'status' => $arrivalFriday < $totalarrivalFriday,
            'remaining' => $totalarrivalFriday - $arrivalFriday
        ],
        'arrivalSaturday' => [
            'count' => $arrivalSaturday,
            'status' => $arrivalSaturday < $totalarrivalSaturday,
            'remaining' => $totalarrivalSaturday - $arrivalSaturday
        ],
    ];
}

function canBookFlight($flight_id)
{
    $flight = FlightBooking::find($flight_id);
    if (!$flight || !flightAvailability('departure', $flight->departure, true) || !flightAvailability('arrival', $flight->arrival, true)) return false;
    return true;
}

function flightDays()
{
    return [
        'departure' => [
            'Saturday' => 'Saturday, 11th September, 2021 @ 10am',
            'Sunday' => 'Sunday, 12th September 2021 @ 10am'
        ],
        'arrival' => [
            'Friday' => 'Friday, 17th September 2021 @ 3pm',
            'Saturday' => 'Saturday, 18th September 2021 @ 12pm'
        ],
    ];
}

function confExpire()
{
    return getAdminSetting('conference', 'expire');
}

function confReg2021($bar_number)
{
    if (in_array($bar_number, getAdminSetting('conference', 'allow') ?? [])) {
        return 1;
    }
    return Order::where('post_type', 'conference')->where('status', 1)->where('year', 2021)->where('bar_number', $bar_number)->count();
}