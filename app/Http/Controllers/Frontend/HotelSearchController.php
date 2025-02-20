<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hotel;
use App\Models\HotelRoom;

class HotelSearchController extends Controller
{
    public function search(Request $request)
    {
        $hotels = Hotel::with('rooms')
            ->where('status', 'active')
            ->where(function ($query) use ($request) {
                if ($request->city) {
                    $query->where('city', 'like', '%' . $request->city . '%')->orWhere('name', 'like', '%' . $request->city . '%');
                }
            })
            ->where(function ($query) use ($request) {
                if ($request->room_type) {
                    $query->whereHas('rooms', function ($subQuery) use ($request) {
                        $subQuery->where('room_type', $request->room_type);
                    });
                }
            })
            ->orderBy('created_at', 'desc') // Order by created_at in descending order
            ->get();

        return view('frontend.search.hotel_search', compact('hotels'));
    }
}
