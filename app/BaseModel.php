<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BaseModel extends Model
{
	protected $guarded = ['id', 'status', 'approved_by'];

    public function getColumns()
    {
        return $this->getConnection()->getSchemaBuilder()->getColumnListing($this->getTable());
    }

    public function setCertNumberAttribute($value)
    {
        $this->attributes['cert_number'] = str_replace(' ', '', $value ?? '');
    }
}
