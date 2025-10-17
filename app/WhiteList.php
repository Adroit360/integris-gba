<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class WhiteList extends BaseModel
{
    public function fullName()
    {
        return $this->title . ' ' . $this->first_name . ' ' . $this->last_name;
    }
    public function age()
    {
        return $this->doc()->age;
    }
    public function doc()
    {
    	return \Carbon\Carbon::parse($this->date_of_call);
    }
}