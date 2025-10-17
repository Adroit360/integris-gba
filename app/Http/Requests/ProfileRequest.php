<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Auth;
class ProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'date_of_birth' => 'required',
            'gender' => 'required',
            'phone' => 'required',
            'p_region' => 'required',
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.Auth::user()->id],
        ];
    }

    public function messages()
    {
        return [
            'p_region.required'    => 'Primary Region is required!',
        ];
    }
}
