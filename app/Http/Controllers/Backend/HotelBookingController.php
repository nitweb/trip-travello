<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\HotelBooking;
use App\Models\HotelRoom;
use App\Models\User;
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
        $users = User::latest()->get();
        $hotel_names = Hotel::latest()->get();
        $rooms = HotelRoom::latest()->get();

        return view('backend.hotels.hotel_booking.add', compact('title', 'users', 'hotel_names', 'rooms'));
    }

    public function GetRoomsByHotel(Request $request)
    {
        $hotel_id = $request->hotel_id;

        if (!$hotel_id) {
            return response()->json(['error' => 'Invalid hotel ID'], 400);
        }

        $rooms = HotelRoom::where('hotel_id', $hotel_id)->get();

        return response()->json($rooms);
    }

    // public function store(Request $request)
    // {
    //     if($customer_id = 0){
    //     $customer = new Customer();
    //     $customer->name = $request->name;
    //     $customer->email = $request->email;
    //     $customer->phone = $request->phone;
    //     $customer->save();
    //     $customer_id = $customer->id;
    //     }else{
    //         $customer_id = $request->customer_id;
    //     }

    //     $book = new HotelBooking();
    //     $book->customer_id = $customer_id;
    // }

    // public function GetRoomsByHotel(Request $request)
    // {
    //     $hotel_id = $request->hotel_id;
    //     // dd($hotel_id);
    //     $rooms = HotelRoom::where('hotel_id', $hotel_id)->get();

    //     // dd($rooms);

    //     return response()->json($rooms);
    // }
}
