<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\FlightBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FlightBookingController extends Controller
{
    public function FlightBookingList()
    {
        $title = 'Flight Booking List';

        $flight_bookings = FlightBooking::latest()->get();

        return view('backend.flight_booking.list', compact('title', 'flight_bookings'));
    } // End Method
}
