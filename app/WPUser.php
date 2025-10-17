<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class WPUser extends Model
{
	protected $table;

	public function __construct(array $attributes = [])
	{
	    $this->table = config('wp.prefix') . '_users';
	    parent::__construct($attributes);
	}
    protected $connection = 'wpconnect';

    protected $guarded = [];
    public $timestamps = false;

    protected function setKeysForSaveQuery(Builder $query) {
    	$query->where('ID', $this->getAttribute('ID'));
    	return $query;
    }
}
