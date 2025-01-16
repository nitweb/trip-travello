<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;

class FlightSearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->search;

        $countries = Country::where('name', 'like', '%' . $query . '%')->get();
        return response()->json($countries);
    }
}
