<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->route('user')->is($this->user());
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'first_name' => 'required',
            'last_name' => 'required',
            'phone_code' => 'required',
            'phone' => [
                'required',
                Rule::unique('users')->ignore($this->user()->id)
            ],
            'inn' => [
                'nullable',
                'string',
                'size:12',
                Rule::unique('users')->ignore($this->user()->id)
            ],
            'patronymic' => '',
            'birthday' => 'required|date',
            'post_index' => 'required',
            'country' => 'required',
            'state' => 'required',
            'city' => 'required',
            'street' => 'required',
            'house' => 'required',
            'building' => '',
            'appartaments' => '',
        ];
    }
}
