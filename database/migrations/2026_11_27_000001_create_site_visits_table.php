<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_visits', function (Blueprint $table) {
            $table->id();
            $table->string('session_id', 100)->index();
            $table->string('ip', 45)->nullable();
            $table->string('path', 500);
            $table->string('referrer', 255)->nullable();
            $table->string('browser', 50)->default('Unknown');
            $table->string('os', 50)->default('Unknown');
            $table->string('device', 50)->default('Unknown');
            $table->string('country', 100)->default('Unknown');
            $table->timestamps();
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_visits');
    }
};
