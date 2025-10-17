<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class WPUserMeta extends Model
{
    protected $table;

	public function __construct(array $attributes = [])
	{
	    $this->table = config('wp.prefix') . '_usermeta';
	    parent::__construct($attributes);
	}
	
    protected $connection = 'wpconnect';

    protected $guarded = [];
    public $timestamps = false;

    protected function setKeysForSaveQuery(Builder $query) {
    	$query->where('umeta_id', $this->getAttribute('umeta_id'));
    	return $query;
    }
}
