<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'guest_full_name' => 'required',
            'guest_contact_no' => 'required',
            'guest_email' => 'required|email',

            'rooms' => 'required',

        ];
    }

    public function messages()
    {
        return [
            'guest_full_name.required' => 'Full name is required.',
            'guest_contact_no.required' => 'Contact number is required.',
            'guest_email.required' => 'E-mail is required.',
            'guest_email.email' => 'E-mail accepts valid format only.',
            
            'rooms.required' => 'Rooms'

        ];
    }
}
