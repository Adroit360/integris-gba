<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ViewGchambers extends Model
{
	protected $guarded = [];
    protected $table = 'g_chambers';

    public function getTypeAttribute( $value ) {
    	return $value == 1 ? 'Chambers' : 'Legal Dept.';
    }
}
