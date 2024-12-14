<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\HotelBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class HotelBookingController extends Controller
{
    public function HotelBookingList()
    {
        $title = 'Hotel Bookings List';
        $hotel_bookings = HotelBooking::with(['hotel', 'room'])->get();
        return view('backend.hotels.hotel_booking.list', compact('hotel_bookings', 'title'));
    }

    public function HotelBookingAdd()
    {
        $title = 'Hotel Booking Add';
        return view('backend.hotels.hotel_booking.add', compact('title'));
    }

    public function store(Request $request)
    {
        if($customer_id = 0){
        $customer = new Customer();
        $customer->name = $request->name;
        $customer->email = $request->email;
        $customer->phone = $request->phone;
        $customer->save();
        $customer_id = $customer->id;
        }else{
            $customer_id = $request->customer_id;
        }

        $book = new HotelBooking();
        $book->customer_id = $customer_id;
    }
}
