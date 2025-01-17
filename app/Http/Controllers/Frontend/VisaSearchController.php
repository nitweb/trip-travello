<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Visa;
use Illuminate\Http\Request;

class VisaSearchController extends Controller
{
    public function searchForm()
    {
        // Fetch unique country names and visa types
        $visa_country_name = Visa::where('status', 'active')
            ->pluck('country_name')
            ->unique()
            ->toArray();

        $visa_type = Visa::where('status', 'active')
            ->pluck('visa_type')
            ->unique()
            ->toArray();

        // Pass data to the view
        return view('frontend.visa_search', compact('visa_country_name', 'visa_type'));
    }

    public function search(Request $request)
    {
        $visa = Visa::query()
            ->where('status', 'active')
            ->when($request->country, function ($query) use ($request) {
                $query->where('country_name', 'like', '%' . $request->country . '%');
            })
            ->when($request->visa_type, function ($query) use ($request) {
                $query->where('visa_type', $request->visa_type);
            })
            ->get();

        return view('frontend.details.visa_details', compact('visa'));
    }
}
