<?php

namespace App\Http\Requests;

use App\Http\Requests\Request;

class RoomBookRequest extends Request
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

            'room_name' => 'required',
            'room_code' => 'required',
            'room_check_in_date' => 'required|date|date_format:Y-m-d',
            'room_check_out_date' => 'required|date|date_format:Y-m-d|after:room_check_in_date',
            'room_no_of_room' => 'required|min:1',
            'room_no_of_adult' => 'required|numeric|min:1',
            'room_no_of_children' => 'required|numeric|min:0',
            'room_remarks' => 'nullable',

        ];
    }

    public function messages()
    {
        return [
            'guest_full_name.required' => 'Full name is required.',
            'guest_contact_no.required' => 'Contact number is required.',
            'guest_email.required' => 'E-mail is required.',
            'guest_email.email' => 'E-mail accepts valid format only.',
            
            'room_name.required' => 'Name of room is required.',
            'room_code.required' => 'Code of room is required.',
            'room_check_in_date.required' => 'Check in date is required.',
            'room_check_in_date.date' => 'Check in date accepts valid format only.',
            'room_check_in_date.date_format' => 'Check in date accepts valid format only.',
            'room_check_out_date.required' => 'Check out date is required.',
            'room_check_out_date.date' => 'Check out date accepts valid format only.',
            'room_check_out_date.date_format' => 'Check out date accepts valid format only.',
            'room_no_of_room_required' => 'No. of room is required.',
            'room_no_of_room_min' => 'No. of room accepts minimum of 1 only.',
            'room_no_of_adult.required' => 'No. of adult is required.',
            'room_no_of_adult.numeric' => 'No. of adult accepts numeric values only.',
            'room_no_of_adult.min' => 'No. of adult accepts minimum of 1 only.',
            'room_no_of_children.required' => 'No. of child is required.',
            'room_no_of_children.numeric' => 'No. of child accepts numeric values only.',
            'room_no_of_children.min' => 'No. of child accepts minimum of 0 only.',

        ];
    }
}
