<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class gChambers extends Model
{
    protected $guarded = [];

    public function getDateAttribute( $value ) {
    	return \Carbon\Carbon::createFromFormat('d/m/Y', $value);
    }

    public function eChambers(){
        return $this->hasOne(eChambers::class, 'name', 'name');
    }
}