<?php

namespace App\Http\Requests;

use App\Rules\ValidBarNumber;
use Illuminate\Foundation\Http\FormRequest;

class AddLawyerRequest extends FormRequest
{
    public function rules()
    {
        return [
            'bar_number' => ['required', new ValidBarNumber]
        ];
    }
}
