<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Visa;
use Illuminate\Http\Request;

class VisaSearchController extends Controller
{
    public function search(Request $request)
    {
        $visa = Visa::query()
            ->where('status', 'active')
            ->where(function ($query) use ($request) {
                if ($request->country) {
                    $query->where('country_name', 'like', '%' . $request->country . '%');
                }
            })
            ->where(function ($query) use ($request) {
                if ($request->visa_type) {
                    $query->where('visa_type', $request->visa_type);
                }
            })
            ->get();

        return view('frontend.details.visa_details', compact('visa'));
    }
}
