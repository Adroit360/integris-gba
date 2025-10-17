<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\WhiteList;
use App\BlackList;
use App\BarredList;

class ValidSenior implements Rule
{
    public function passes($attribute, $value)
    {
        if(WhiteList::where('bar_number', $value)->doesntExist() || BarredList::where('bar_number', $value)->exists() || BlackList::where('bar_number', $value)->exists()) {
            return false;
        }
        if (WhiteList::where('bar_number', $value)->first()->age() < 7) {
            return false;
        } return true;
    }

    public function message()
    {
        return 'Lawyer whose bar # you entered is not a Senior';
    }
}