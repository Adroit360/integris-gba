<?php

namespace App;

use App\WhiteList;
use App\FlightBooking;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Glorand\Model\Settings\Traits\HasSettingsField;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use Notifiable;
    use HasSettingsField;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'email', 'password', 'username', 'bar_number', 'title', 'first_name', 'last_name'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    public function getColumns()
    {
        return $this->getConnection()->getSchemaBuilder()->getColumnListing($this->getTable());
    }

    public function licenses(){
        return $this->hasMany(License::class);
    }

    public function receipts(){
        return $this->hasMany(Receipt::class);
    }

    public function chambers(){
        return $this->hasOne(Chambers::class);
    }

    public function eChambers(){
        return $this->hasOne(eChambers::class);
    }

    public function eChambersRenew(){
        return $this->hasOne(eChambers::class)->where('renewal', 1);
    }

    public function eChambersApply(){
        return $this->hasOne(eChambers::class)->where('renewal', 0);
    }

    public function dues(){
        return $this->hasMany(Dues::class);
    }

    public function manual_dues(){
        return $this->hasOne(ManualDues::class, 'bar_number', 'bar_number');
    }

    public function cle(){
        return $this->hasOne(Cle::class, 'bar_number', 'bar_number');
    }

    public function orders(){
        return $this->hasMany(Order::class, 'bar_number', 'bar_number');
    }

    public function paidOrders(){
        return $this->orders->where('status', 1);
    }

    public function license()
    {
        $license = $this->paidOrders()->where('post_type', 'license')->sortByDesc('year')->first();
        return $license;
    }

    public function conf_pays(){
        return $this->hasMany(ConfPay::class);
    }

    public function menus(){
        return $this->hasMany(Menu::class);
    }

    public function pupil(){
        return $this->hasOne(Pupil::class);
    }

    public function pupils(){
        return $this->hasMany(Pupil::class, 's_bar_number', 'bar_number');
    }

    public function whitelist(){
        return $this->hasOne(WhiteList::class, 'bar_number', 'bar_number');
    }

    public function fullName()
    {
        $lawyer = $this->whitelist ?? new WhiteList;
        return $lawyer->title . ' ' . $lawyer->first_name . ' ' . $lawyer->last_name;
    }

    public function primaryRegion()
    {
        $p_region = $this->practice_regions;
        return $this->p_region ?? (!is_null($p_region) ? json_decode($this->practice_regions)->practice_regions[0] : '');
    }

    public function age()
    {
        return $this->whitelist->age();
    }

    public function scopeGStanding($query)
    {
        return $query->whereHas('vGStanding');
    }

    public function vGStanding(){
        return $this->hasMany(ViewGoodStanding::class, 'bar_number', 'bar_number');
    }

    public function gChambers()
    {
        return gChambers::where('head', $this->bar_number)->orWhere('deputy', $this->bar_number)->get();
    }

    public function headChambers()
    {
        return eChambers::where('head', $this->bar_number)
            ->orWhere('deputy', $this->bar_number)
            // ->orWhere('user_id', $this->bar_number)
            ->get();
    }

    public function userDues()
    {
        if ($dlist = Dlist::where('bar_number', $this->bar_number)->first()) {
            $yy = $dlist->year + 1;
        }
        // dd($yy);
        // if ($this->duesExempt()) {
        //     return [];
        // }

        $qry = Product::where('post_type', 'dues');

        if (isset($yy)) {
            $qry = $qry->where('year', '>=', ($yy ?? $this->yoc()));
        } else {
            $qry = $qry->where('end_date', '>=', ($yy ?? $this->doc()));
        }
        $qry = $qry->whereDate('start_date', '<', now())
            ->orderBy('year')
            ->get();

        return $qry;
    }

    public function pupilComplete()
    {
        $bn = $this->bar_number;
        if ($this->yoc() == date('Y') - 1) {
            return Glist::where('bar_number', $bn)->exists() || Pupil::where('bar_number', $bn)->where('status', 6)->exists();
        } return true;
    }

    public function userLicense()
    {
        if($pupil = Pupil::where('bar_number', $this->bar_number)->where('status', 6)->first()) {
            $yy = explode('-', $pupil->end_date)[0];
            $product = Product::where(['year' => $yy, 'post_type' => 'license'])->first();
            if ($product) {
                $order = $product->userOrder($this->bar_number);
                if ($product->expired()) {
                    if (is_null($order) || !$order->status) {
                        $yy = $yy + 1;
                    }
                }
            }
        }

        if ($glist = Glist::where('bar_number', $this->bar_number)->orderBy('year', 'DESC')->first()) {
            $yy = $glist->year + 1;
        }
        return Product::where('post_type', 'license')
            ->where('year', '>=', ($yy ?? ($this->yoc() + 1)))
            ->whereDate('start_date', '<', now())
            ->orderBy('year')
            ->get();
    }

    public function duesExempt()
    {
        return DuesExempt::where('bar_number', $this->bar_number)->exists() ||
        DeptExempt::where('bar_number', $this->bar_number)->exists();
    }

    public function confExempt()
    {
        return ConfExempt::where('bar_number', $this->bar_number)->exists();
    }

    public function yoc()
    {
        return $this->whitelist->doc()->year;
    }

    public function doc()
    {
        return $this->whitelist->doc();
    }

    public function biometric(){
        return $this->hasOne(Biometric::class);
    }

    public function flights(){
        return $this->hasMany(FlightBooking::class, 'bar_number', 'bar_number');
    }

    public function getFlight($product_id)
    {
        return $this->flights->where('product_id', $product_id)->first() ?? new FlightBooking;
    }

    protected static function boot()
    {
        parent::boot();

        User::created(function ($user) {
            try {
                $wp_user = WPUser::firstOrCreate([
                    'user_login'        => $user->username,
                    'user_pass'         => $user->password,
                    'user_nicename'     => Str::slug($user->username, '-'),
                    'user_email'        => $user->email,
                    'user_registered'   => NOW(),
                    'user_status'       => 0,
                    'display_name'      => getLawyer($user->bar_number)->fullName()
                ]);

                WPUserMeta::create([
                    'umeta_id'      => NULL,
                    'user_id'       => $wp_user->id,
                    'meta_key'      => 'wp_capabilities',
                    'meta_value'    => 'a:1:{s:10:"subscriber";b:1;}'
                ]);

                WPUserMeta::create([
                    'umeta_id'      => NULL,
                    'user_id'       => $wp_user->id,
                    'meta_key'      => 'wpuef_cid_c6',
                    'meta_value'    => $user->bar_number
                ]);

                WPUserMeta::create([
                    'umeta_id'      => NULL,
                    'user_id'       => $wp_user->id,
                    'meta_key'      => 'wp_user_level',
                    'meta_value'    => 0
                ]);

                WPUserMeta::create([
                    'umeta_id'      => NULL,
                    'user_id'       => $wp_user->id,
                    'meta_key'      => 'nickname',
                    'meta_value'    => getLawyer($user->bar_number)->fullName()
                ]);
            } catch (\Exception $e) {
            }
        });

        User::updating(function ($user) {
            try {
                $original = $user->getOriginal();

                $c_pass = $user->password != $original['password'];
                $c_uname = $user->username != $original['username'];
                $c_email = $user->email != $original['email'];
                $c_bnum = $user->bar_number != $original['bar_number'];

                $wp_user = WPUser::where('user_email', $original['email'])->first();

                if ($c_pass || $c_uname || $c_email) {
                    $wp_user->update([
                        'user_login'        => $user->username,
                        'user_pass'         => $user->password,
                        'user_nicename'     => Str::slug($user->username, '-'),
                        'user_email'        => $user->email,
                        'display_name'      => getLawyer($user->bar_number)->fullName()
                    ]);
                }

                if ($c_bnum) {
                    foreach (WPUserMeta::where('user_id', $wp_user->ID)->get() as $user_meta) {
                        $user_meta->update([
                            'user_id'       => $wp_user->ID,
                        ]);
                        if ($user_meta->meta_key == 'wpuef_cid_c6') {
                            $user_meta->update([
                                'meta_value'    => $user->bar_number
                            ]);
                        }
                    }
                }
            } catch (\Exception $e) {
            }
        });

        User::deleting(function ($user) {
            try {
                $wp_user = WPUser::where('user_email', $user->email)->first();
                WPUserMeta::where('user_id', $wp_user->ID)->get()->each->delete();
                $wp_user->delete();
            } catch (\Exception $e) {
            }
        });
    }

    public function getSettingsAttribute($value)
    {
        return $value ?? Setting::where('name', 'locator')->first()->settings ?? null;
    }
}
