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
}
