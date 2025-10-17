<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class eChambers extends BaseModel
{
    use Uuids, SoftDeletes;
	public $incrementing = false;
	protected $guarded = ['status', 'stage', 'add_amount', 'add_amount_details'];

    protected $casts = [
        'heads'     =>  'array',
        'members'   =>  'array',
        'juniors'   =>  'array',
    ];

	protected $dates = ['exp_date', 'deleted_at'];

	public function user(){
        return $this->belongsTo(User::class);
    }

    public function transaction(){
        return $this->belongsTo(Transaction::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'post_id', 'id')->orderBy('year', 'desc');
    }

    public function currentCert()
    {
        return $this->orders->where('status', 1)->where('cert_number', '<>', '')->first()->cert_number ?? '';
    }
}
