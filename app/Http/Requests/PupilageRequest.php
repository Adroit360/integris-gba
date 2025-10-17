<?php

namespace App\Http\Requests;

use App\Rules\ValidPupilChambers;
use App\Rules\ValidSenior;
use Illuminate\Foundation\Http\FormRequest;

class PupilageRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            's_bar_number' => ['required', new ValidSenior],
            'region' => ['required'],
            'chamber_num' => ['required', new ValidPupilChambers],
            // 'start_date' => ['required', 'date_format:d/m/Y']
        ];
    }
}
