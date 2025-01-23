<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('visas', function (Blueprint $table) {
            $table->id();
            $table->string('cover_image')->nullable();
            $table->string('country_name');
            $table->string('visa_type');
            $table->string('slug')->nullable()->unique();
            $table->string('maximum_stay')->nullable();
            $table->string('processing_time')->nullable();
            $table->decimal('processing_fee_without_transfer', 10, 2)->nullable();
            $table->decimal('processing_fee_with_transfer', 10, 2)->nullable();
            $table->string('document_upload')->nullable();
            $table->text('visa_information')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visas');
    }
};
