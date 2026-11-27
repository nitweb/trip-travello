<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\FlightBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class FlightBookingController extends Controller
{
    public function FlightBookingList()
    {
        $title = 'Flight Booking List';

        $flight_bookings = FlightBooking::with('user')->latest()->get();

        return view('backend.flight_booking.list', compact('title', 'flight_bookings'));
    } // End Method

    public function FlightBookingUpdate(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'id' => 'required', // Ensure the id exists in the visas table
                'status' => 'required|in:Pending,Confirmed,Cancelled',
            ],
            [
                'id.required' => 'ID is required.',
                'status.required' => 'Status is required.',
                'status.in' => 'Invalid status value.',
            ],
        );

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $data = FlightBooking::findOrFail($request->id);
            $data->status = $request->status;
            $data->save();

            DB::commit();

            return redirect()->route('admin.flight_booking.list')->with('success', 'Flight Booking Status Updated Successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error occurred while updating flight booking status: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong!');
        }
    }

    public function FlightBookingDelete($id)
    {
        DB::beginTransaction();

        try {
            $data = FlightBooking::findOrFail($id);
            $data->delete();

            DB::commit();

            return redirect()->route('admin.flight_booking.list')->with('success', 'Flight Booking Deleted Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while deleting flight booking: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something Went Wrong!');
        }
    } // End Method
}
