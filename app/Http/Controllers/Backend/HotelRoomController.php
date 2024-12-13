<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\HotelRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class HotelRoomController extends Controller
{
    public function HotelRoomList()
    {
        $title = 'Hotel Rooms List';
        $hotel_rooms = HotelRoom::latest()->get();
        return view('backend.hotels.hotel_room.list', compact('title', 'hotel_rooms'));
    }

    public function HotelRoomAdd()
    {
        $title = 'Hotel Room Add';

        $hotels = Hotel::latest()->get();

        return view('backend.hotels.hotel_room.add', compact('title', 'hotels'));
    }

    public function HotelRoomStore(Request $request)
    {
        DB::beginTransaction();

        $validator = Validator::make(
            $request->all(),
            [
                'hotel_id' => 'required|integer|exists:hotels,id',
                'room_type' => 'required|string|max:50',
                'price_per_night' => 'required|numeric|min:0',
                'capacity' => 'required|integer|min:1',
                'is_available' => 'required|integer|in:0,1',
            ],
            [
                'hotel_id.required' => 'Hotel is required',
                'hotel_id.integer' => 'Hotel must be an integer',
                'hotel_id.exists' => 'Hotel does not exist',
                'room_type.required' => 'Room type is required',
                'room_type.string' => 'Room type must be a string',
                'room_type.max' => 'Room type must not be greater than 50 characters',
                'price_per_night.required' => 'Price per night is required',
                'price_per_night.numeric' => 'Price per night must be a number',
                'price_per_night.min' => 'Price per night must be at least 0',
                'capacity.required' => 'Capacity is required',
                'capacity.integer' => 'Capacity must be an integer',
                'capacity.min' => 'Capacity must be at least 1',
                'is_available.required' => 'Is available is required',
                'is_available.integer' => 'Is available must be an integer',
                'is_available.in' => 'Is available must be 0 or 1',
            ],
        );

        try {
            $data = new HotelRoom();
            $data->hotel_id = $request->hotel_id;
            $data->room_type = $request->room_type;
            $data->price_per_night = $request->price_per_night;
            $data->capacity = $request->capacity;
            $data->is_available = $request->is_available;
            $data->save();

            DB::commit();

            return redirect()->route('admin.hotel-room.list')->with('success', 'Hotel Room Created Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while creating hotel room: ' . $e->getMessage());

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                return redirect()->back()->with('error', 'Something Went Wrong!');
            }
        }
    }

    public function HotelRoomEdit($id)
    {
        $title = 'Hotel Room Edit';

        $hotel_room = HotelRoom::findOrFail($id);

        $hotels = Hotel::latest()->get();

        return view('backend.hotels.hotel_room.edit', compact('title', 'hotel_room', 'hotels'));
    }

    public function HotelRoomUpdate(Request $request)
    {
        DB::beginTransaction();

        $validator = Validator::make(
            $request->all(),
            [
                'id' => 'required|integer',
                'hotel_id' => 'required|integer|exists:hotels,id',
                'room_type' => 'required|string|max:50',
                'price_per_night' => 'required|numeric|min:0',
                'capacity' => 'required|integer|min:1',
                'is_available' => 'required|integer|in:0,1',
            ],
            [
                'id.required' => 'ID is required',
                'hotel_id.required' => 'Hotel is required',
                'hotel_id.integer' => 'Hotel must be an integer',
                'hotel_id.exists' => 'Hotel does not exist',
                'room_type.required' => 'Room type is required',
                'room_type.string' => 'Room type must be a string',
                'room_type.max' => 'Room type must not be greater than 50 characters',
                'price_per_night.required' => 'Price per night is required',
                'price_per_night.numeric' => 'Price per night must be a number',
                'price_per_night.min' => 'Price per night must be at least 0',
                'capacity.required' => 'Capacity is required',
                'capacity.integer' => 'Capacity must be an integer',
                'capacity.min' => 'Capacity must be at least 1',
                'is_available.required' => 'Is available is required',
                'is_available.integer' => 'Is available must be an integer',
                'is_available.in' => 'Is available must be 0 or 1',
            ],
        );

        try {
            $data = HotelRoom::findOrFail($request->id);
            if (!$data) {
                abort(404);
            }
            $data->hotel_id = $request->hotel_id;
            $data->room_type = $request->room_type;
            $data->price_per_night = $request->price_per_night;
            $data->capacity = $request->capacity;
            $data->is_available = $request->is_available;
            $data->save();

            DB::commit();

            return redirect()->route('admin.hotel-room.list')->with('success', 'Hotel Room Updated Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while updating hotel room: ' . $e->getMessage());

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                return redirect()->back()->with('error', 'Something Went Wrong!');
            }
        }
    }

    public function HotelRoomDelete($id)
    {
        DB::beginTransaction();

        try {
            $hotel = HotelRoom::find($id);

            $hotel->delete();

            DB::commit();

            return redirect()->route('admin.hotel-room.list')->with('success', 'Hotel Room Deleted Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while deleting hotel room: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something Went Wrong!');
        }
    }
}
