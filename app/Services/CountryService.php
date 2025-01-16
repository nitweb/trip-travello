<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CountryService
{
    protected $apiBaseUrl = 'https://restcountries.com/v3.1';

    public function getAllCountries()
    {
        $response = Http::get("{$this->apiBaseUrl}/all");
        if ($response->successful()) {
            return $response->json();
        }
        return [];
    }

    public function getCountryByName($name)
    {
        $response = Http::get("{$this->apiBaseUrl}/name/{$name}");
        if ($response->successful()) {
            return $response->json();
        }

        return [];
    }
}
