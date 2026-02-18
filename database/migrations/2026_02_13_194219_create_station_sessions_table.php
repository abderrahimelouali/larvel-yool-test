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
        Schema::create('station_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('sid')->unique(); // Station Session ID (from Agent)
            $table->string('laravel_session_id'); // Laravel Session ID
            $table->unsignedBigInteger('user_id')->nullable(); // Student ID
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('station_sessions');
    }
};
