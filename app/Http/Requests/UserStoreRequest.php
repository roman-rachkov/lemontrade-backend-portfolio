<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'email' => 'required|unique:users|email:rfc',
            'password' => 'required|min:6',
            'confirm_password' => 'required|same:password',
            'privacyConfirm' => 'required|accepted',
            'riskConfirm' => 'required|accepted',
            'dogovorConfirm' => 'required|accepted',
            'ustavConfirm' => 'required|accepted',
            'personalDataConfirm' => 'required|accepted'
        ];
    }
}
