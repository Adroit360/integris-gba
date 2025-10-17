<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ViewProduct extends Model
{
    public function newQuery() {
        return parent::newQuery()
            ->orderBy('post_type')->orderBy('year');
    }

    public function getPostTypeAttribute( $value ) {
    	return ucfirst($value);
    }
}
