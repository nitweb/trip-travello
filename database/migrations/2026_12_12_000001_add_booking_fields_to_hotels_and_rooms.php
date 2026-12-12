<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->text('gallery')->nullable();
            $table->text('amenities')->nullable();
            $table->string('check_in_time', 20)->nullable();
            $table->string('check_out_time', 20)->nullable();
            $table->text('cancellation_policy')->nullable();
            $table->text('child_policy')->nullable();
        });

        Schema::table('hotel_rooms', function (Blueprint $table) {
            $table->string('name', 100)->nullable();
            $table->string('image')->nullable();
            $table->text('facilities')->nullable();
            $table->decimal('extra_person_price', 10, 2)->default(0);
            $table->unsignedTinyInteger('max_extra_guests')->default(0);
            $table->boolean('breakfast_included')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn(['gallery', 'amenities', 'check_in_time', 'check_out_time', 'cancellation_policy', 'child_policy']);
        });

        Schema::table('hotel_rooms', function (Blueprint $table) {
            $table->dropColumn(['name', 'image', 'facilities', 'extra_person_price', 'max_extra_guests', 'breakfast_included']);
        });
    }
};
