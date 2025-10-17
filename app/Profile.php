<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Profile extends BaseModel
{
    protected $table = 'users';

    protected $guarded = [
        'password', 'username', 'bar_number'
    ];
}
