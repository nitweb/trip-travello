<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $pages = [
            'hotel_details' => 'Hotel Details',
            'umrah_hajj' => 'Umrah & Hajj',
        ];

        foreach ($pages as $key => $name) {
            if (!DB::table('breadcrumbs')->where('page_key', $key)->exists()) {
                DB::table('breadcrumbs')->insert([
                    'page_key' => $key,
                    'page_name' => $name,
                    'title' => $key === 'hotel_details' ? null : $name,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('breadcrumbs')->whereIn('page_key', ['hotel_details', 'umrah_hajj'])->delete();
    }
};
