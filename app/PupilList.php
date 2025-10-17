<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PupilList extends BaseModel
{
    public function fullName()
    {
        return $this->title . ' ' . $this->first_name . ' ' . $this->last_name;
    }
}
