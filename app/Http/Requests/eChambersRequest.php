<?php

namespace App\Http\Requests;
use App\Rules\ValidBarNumber;
use Illuminate\Foundation\Http\FormRequest;

class eChambersRequest extends FormRequest
{
    public function rules()
    {
        return [
            'head' => ['required', new ValidBarNumber],
            'name' => 'required',
            'type' => 'required',
            'reg_num' => 'required',
            'vat_num' => 'required',
            'tin_num' => 'required',
            'ssnit_num' => 'required',
            'postal_add' => 'required',
            'address' => 'required',
            'telephone' => 'required',
            'email' => 'required',
            'staff_num' => 'required',
            'clerks_num' => 'required',
            'accounts_full' => 'required',
            'accounts_part' => 'required',
            'equipments' => 'required',
        ];
    }
}
