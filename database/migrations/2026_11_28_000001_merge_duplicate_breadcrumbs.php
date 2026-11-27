<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('breadcrumbs')->whereIn('page_key', [
            'hotel_details',
            'hotels_available', 'explore_bangladesh',
            'visa_tourist', 'visa_student', 'visa_work_permit', 'visa_medical',
        ])->delete();

        DB::table('breadcrumbs')->where('page_key', 'hotel')->update(['page_name' => 'Hotel', 'updated_at' => now()]);
        DB::table('breadcrumbs')->where('page_key', 'visa')->update(['page_name' => 'Visa', 'updated_at' => now()]);
        DB::table('breadcrumbs')->where('page_key', 'flight')->update(['page_name' => 'Flight', 'updated_at' => now()]);

        if (DB::table('breadcrumbs')->where('page_key', 'hotel_search')->exists()) {
            DB::table('breadcrumbs')->where('page_key', 'hotel_search')->update(['page_name' => 'Hotel Search', 'updated_at' => now()]);
        } else {
            DB::table('breadcrumbs')->insert([
                'page_key' => 'hotel_search',
                'page_name' => 'Hotel Search',
                'title' => 'Hotel Search',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('breadcrumbs')->where('page_key', 'hotel')->update(['page_name' => 'Hotel Search Result']);
        DB::table('breadcrumbs')->where('page_key', 'visa')->update(['page_name' => 'Visa Search Result']);
        DB::table('breadcrumbs')->where('page_key', 'flight')->update(['page_name' => 'Flight Search Result']);
        DB::table('breadcrumbs')->where('page_key', 'hotel_search')->update(['page_name' => 'Hotel Search Result']);
    }
};
