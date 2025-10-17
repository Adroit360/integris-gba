<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\LegalDepartment;
use App\Chambers;
use App\PrivatePractice;

class ValidChambers implements Rule
{
    public function passes($attribute, $value)
    {
        if (!getChambers($value)) {
            return false;
        } else return true;
    }

    public function message()
    {
        return 'Your Chambers / Legal Department # is invalid';
    }
}
