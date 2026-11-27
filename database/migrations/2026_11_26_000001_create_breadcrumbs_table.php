<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('breadcrumbs', function (Blueprint $table) {
            $table->id();
            $table->string('page_key')->unique();
            $table->string('page_name');
            $table->string('title')->nullable();
            $table->string('subtitle')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });

        $pages = [
            'about_us' => 'About Us',
            'contact_us' => 'Contact Us',
            'privacy_policy' => 'Privacy Policy',
            'terms_conditions' => 'Terms & Conditions',
            'our_team' => 'Our Team',
            'tour_package' => 'Tour Package',
            'flight' => 'Flight Search Result',
            'hotel' => 'Hotel Search Result',
            'hotel_search' => 'Hotel Search Result',
            'hotels_available' => 'Hotels Available',
            'explore_bangladesh' => 'Hotel List',
            'confirm_hotel_booking' => 'Confirm Hotel Booking',
            'visa' => 'Visa Search Result',
            'visa_tourist' => 'Tourist Visa Search Result',
            'visa_student' => 'Student Visa Search Result',
            'visa_work_permit' => 'Work Permit Visa Search Result',
            'visa_medical' => 'Medical Visa Search Result',
        ];

        foreach ($pages as $key => $name) {
            DB::table('breadcrumbs')->insert([
                'page_key' => $key,
                'page_name' => $name,
                'title' => $name,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('breadcrumbs');
    }
};
