<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\ViewEChambers;

class ValidPupilChambers implements Rule
{
    public function passes($attribute, $value)
    {
        $ch = ViewEChambers::where('cert_number', str_replace(' ', '', $value));
        if ($ch->doesntExist()) {
            return false;
        } else return true;
    }

    public function message()
    {
        return 'Chambers/Legal Department #  is either invalid or not approved for Pupillage';
    }
}
