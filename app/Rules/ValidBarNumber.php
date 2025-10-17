<?php

namespace App\Rules;

use App\WhiteList;
use Illuminate\Contracts\Validation\Rule;

class ValidBarNumber implements Rule
{
    public function passes($attribute, $value)
    {
        if (WhiteList::where('bar_number', $value)->doesntExist()) {
            return false;
        } else return true;
    }

    public function message()
    {
        return 'Invalid Bar Number';
    }
}
