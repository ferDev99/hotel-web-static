<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Requests\RoomBookRequest;
use App\Http\Requests\CheckoutRequest;

use App\Traits\MeSender;

class MainController extends Controller
{
    use MeSender;

    public function book(Request $request, RoomBookRequest $formRequest)
    {
        $this->fireMail(
            env('COMPANY_BOOKING_EMAIL'),
            'mail.room-booking.company', 
            'Request for Booking | ' . env('HOTEL_NAME'), 
            [
                'guest_full_name' => $formRequest->input('guest_full_name'),
                'guest_contact_no' => $formRequest->input('guest_contact_no'),
                'guest_email' => $formRequest->input('guest_email'),

                'room_name' => $formRequest->input('room_name'),
                'room_code' => $formRequest->input('room_code'),
                'room_check_in_date' => $formRequest->input('room_check_in_date'),
                'room_check_out_date' => $formRequest->input('room_check_out_date'),
                'room_no_of_room' => $formRequest->input('room_no_of_room'),
                'room_no_of_adult' => $formRequest->input('room_no_of_adult'),
                'room_no_of_children' => $formRequest->input('room_no_of_children'),
                'room_remarks' => $formRequest->input('room_remarks'),
            ]
        );

        $this->fireMail(
            $formRequest->input('email'),
            'mail.room-booking.recipient', 
            'Thank you for Booking with Us | ' . env('HOTEL_NAME'), 
            [
                'guest_full_name' => $formRequest->input('guest_full_name'),
                'guest_contact_no' => $formRequest->input('guest_contact_no'),
                'guest_email' => $formRequest->input('guest_email'),

                'room_name' => $formRequest->input('room_name'),
                'room_code' => $formRequest->input('room_code'),
                'room_check_in_date' => $formRequest->input('room_check_in_date'),
                'room_check_out_date' => $formRequest->input('room_check_out_date'),
                'room_no_of_room' => $formRequest->input('room_no_of_room'),
                'room_no_of_adult' => $formRequest->input('room_no_of_adult'),
                'room_no_of_children' => $formRequest->input('room_no_of_children'),
                'room_remarks' => $formRequest->input('room_remarks'),
            ]
        );

        return response([
            'message' => 'Mail successfully sent.',
        ], 200);
    }

    public function checkout(Request $request, CheckoutRequest $formRequest)
    {
        $fullName = $formRequest->input('guest_full_name');
        $contactNo = $formRequest->input('guest_contact_no');
        $email = $formRequest->input('guest_email');
        $remarks = $formRequest->input('remarks');
        $billAmount = 0;

        $bookings = [];

        $rooms = $request->input('rooms');

        foreach($rooms as $room):

            $roomRate = $room['room_rate'];
            $noOfRoom = $room['room_no_of_room'];
            $noOfNight = self::getNoOfNight(
                $room['room_check_in_date'],
                $room['room_check_out_date']
            );
            $unitAmount = $roomRate * $noOfRoom;
            $unitAmount *= $noOfNight;

            $bookings[] = [
                'slug' => $room['room']['slug'],
                'room_name' => $room['room']['name'],
                'room_photo' => $room['room']['photo'],

                'check_in_date' => $room['room_check_in_date'],
                'check_out_date' => $room['room_check_out_date'],
                'no_of_adult' => $room['room_no_of_adult'],
                'no_of_children' => $room['room_no_of_children'],
                'no_of_room' => $room['room_no_of_room'],

                'no_of_night' => $noOfNight,
                'unit_amount' => $unitAmount,
            ];

            $billAmount += $unitAmount;

        endforeach;

        $this->fireMail(
            $email,
            'mail.room-booking.recipient', 
            'Thank you for Booking with Us | ' . env('HOTEL_NAME'), 
            [
                'full_name' => $fullName,
                'contact_no' => $contactNo,
                'email' => $email,
                'remarks' => $remarks,
                'bill_amount' => $billAmount,
                'bookings' => $bookings,
            ]
        );

        $this->fireMail(
            env('COMPANY_EMAIL'),
            'mail.room-booking.company', 
            'Request for Booking | ' . env('HOTEL_NAME'), 
            [
                'full_name' => $fullName,
                'contact_no' => $contactNo,
                'email' => $email,
                'remarks' => $remarks,
                'bill_amount' => $billAmount,
                'bookings' => $bookings,
            ]
        );

        return response([
            'message' => 'Mail successfully sent.',
        ], 200);
    }

    private function getNoOfNight($startDate, $endDate)
    {
        $startDate = new \Carbon\Carbon($startDate);
        
        return $startDate->diffInDays($endDate);
    }
}
