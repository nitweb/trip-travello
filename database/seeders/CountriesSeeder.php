<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CountriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Load the JSON file
        $countriesJson = file_get_contents(storage_path('app/countries.json'));

        // Debug: Check if the file is loaded
        if (!$countriesJson) {
            dd('File not found or could not be read.');
        }

        $countries = json_decode($countriesJson, true);

        // Debug: Check if the JSON data is parsed
        if (!$countries || !isset($countries['countries'])) {
            dd('Invalid JSON structure: ', $countries);
        }

        // Insert each country into the database
        foreach ($countries['countries'] as $country) {
            DB::table('countries')->insert([
                'name' => $country,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
