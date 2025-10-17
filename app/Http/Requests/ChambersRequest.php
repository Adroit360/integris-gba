<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChambersRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    // public function authorize()
    // {
    //     return false;
    // }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required',
            'reg_num' => 'required',
            'vat_num' => 'required',
            'ssnit_num' => 'required',
            'postal_add' => 'required',
            'address' => 'required',
            'telephone' => 'required',
            'fax' => 'required',
            'email' => 'required',
            'heads' => 'required',
            'staff_num' => 'required',
            'clerks_num' => 'required',
            'accounts_full' => 'required',
            'accounts_part' => 'required',
            'equipments' => 'required',
        ];
    }
}
