<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\HotelBooking;
use App\Models\HotelRoom;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class HotelBookingController extends Controller
{
    public function HotelBookingList()
    {
        $title = 'Hotel Bookings List';
        $hotel_bookings = HotelBooking::with(['hotel', 'room', 'user'])->latest()->get();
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

    public function ShowTotalPrice(Request $request)
    {
        $room_id = $request->room_id;

        if (!$room_id) {
            return response()->json(['error' => 'Invalid Room ID'], 400);
        }

        $room_price = HotelRoom::where('id', $room_id)->first();

        // dd($room_price);

        return response()->json($room_price);
    }

    public function HotelBookingStore(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                // 'name' => 'required|max:100',
            ],
            [
                'name.required' => 'Name is required',
                'name.max' => 'Name is too long',
            ],
        );

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $total_person = $request->adults + $request->children + $request->infants;
            // dd($request->all());
            $room = HotelRoom::findOrFail($request->room_id);
            if ($total_person > $room->capacity) {
                DB::commit();
                return redirect()->back()->with('error', 'Room capacity is not enough.')->withInput();
            } else {
                if ($request->user_id === 'new_user') {
                    $new_user = new User();
                    $new_user->name = $request->name;
                    $new_user->email = $request->email;
                    $new_user->phone = $request->phone;
                    $new_user->password = Hash::make('password');
                    $new_user->save();
                    $user_id = $new_user->id;
                } else {
                    $user_id = $request->user_id;
                }

                $data = new HotelBooking();
                $data->user_id = $user_id;
                $data->hotel_id = $request->hotel_id;
                $data->room_id = $request->room_id;
                $data->check_in_date = $request->check_in_date;
                $data->check_out_date = $request->check_out_date;
                $data->adults = $request->adults;
                $data->children = $request->children;
                $data->infants = $request->infants;
                $data->total_price = $request->total_price;
                $data->save();

                DB::commit();

                return redirect()->route('admin.hotel-booking.list')->with('success', 'Hotel Booking created successfully.');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error occurred while creating hotel booking: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong!')->withInput();
        }
    }

    public function HotelBookingEdit($id)
    {
        $title = 'Hotel Booking Edit';
        $hotel_booking = HotelBooking::findOrFail($id);
        $users = User::latest()->get();
        $hotel_names = Hotel::latest()->get();
        $rooms = HotelRoom::latest()->get();

        return view('backend.hotels.hotel_booking.edit', compact('title', 'hotel_booking', 'users', 'hotel_names', 'rooms'));
    } // End Method

    public function HotelBookingUpdate(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                // 'name' => 'required|max:100',
            ],
            [
                'name.required' => 'Name is required',
                'name.max' => 'Name is too long',
            ],
        );

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $id = $request->id;
            $total_person = $request->adults + $request->children + $request->infants;
            $room = HotelRoom::findOrFail($request->room_id);
            if ($total_person > $room->capacity) {
                DB::commit();
                return redirect()->back()->with('error', 'Room capacity is not enough.')->withInput();
            } else {
                if ($request->user_id === 'new_user') {
                    $new_user = new User();
                    $new_user->name = $request->name;
                    $new_user->email = $request->email;
                    $new_user->phone = $request->phone;
                    $new_user->password = Hash::make('password');
                    $new_user->save();
                    $user_id = $new_user->id;
                } else {
                    $user_id = $request->user_id;
                }

                $data = HotelBooking::findOrFail($id);
                $data->user_id = $user_id;
                $data->hotel_id = $request->hotel_id;
                $data->room_id = $request->room_id;
                $data->check_in_date = $request->check_in_date;
                $data->check_out_date = $request->check_out_date;
                $data->adults = $request->adults;
                $data->children = $request->children;
                $data->infants = $request->infants;
                $data->total_price = $request->total_price;
                if ($request->filled('status')) {
                    $data->status = $request->status;
                }
                $data->save();

                DB::commit();

                return redirect()->route('admin.hotel-booking.list')->with('success', 'Hotel Booking updated successfully.');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error occurred while updating hotel booking: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong!')->withInput();
        }
    } // End Method

    public function HotelBookingDelete($id)
    {
        $data = HotelBooking::findOrFail($id);
        $data->delete();

        return redirect()->route('admin.hotel-booking.list')->with('success', 'Hotel Booking deleted successfully.');
    } // End Method
}
