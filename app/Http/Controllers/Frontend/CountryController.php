<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\CountryService;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    protected $countryService;

    public function __construct(CountryService $countryService)
    {
        $this->countryService = $countryService;
    }

    public function index()
    {
        $countries = $this->countryService->getAllCountries();
        return view('countries.index', compact('countries'));
    }

    public function search(Request $request)
    {
        $query = $request->input('search', '');
        $allCountries = $this->countryService->getAllCountries();

        // Filter countries by name
        $filteredCountries = array_filter($allCountries, function ($country) use ($query) {
            return stripos($country['name']['common'], $query) !== false;
        });

        return response()->json(array_values($filteredCountries)); // Return the filtered countries
    }
}
