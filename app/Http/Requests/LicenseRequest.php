<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\LegalDepartment;
use App\PrivatePractice;
use App\Chambers;

class LicenseRequest extends FormRequest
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
            'email' => 'required',
            'telephone' => 'required',
            'prev_solicitor' => 'required',
            'chamber_name' => 'required',
            'chamber_address' => 'required',
            'region' => 'required',
            'tax_id' => 'required',
            'chamber_num' => ['required', function ($attribute, $value, $fail) {
                if (getChambers($value)) {
                    $fail('Your Chambers / Legal Department # is invalid');
                }
            }],
            'employer_type' => 'required',
            'chamber_status' => 'required',
            'misconduct' => 'required',
        ];
    }

    public function getValidatorInstance()
    {
        $this->trimChamberNo();
        return parent::getValidatorInstance();
    }

    protected function trimChamberNo()
    {
        if($this->request->has('chamber_num')){
            $this->merge([
                'chamber_num' => str_replace(' ', '', $this->request->get('chamber_num'))
            ]);
        }
    }
}
