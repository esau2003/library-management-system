<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reading_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('floor')->nullable();
            $table->unsignedInteger('capacity');
            $table->boolean('has_power_outlets')->default(true);
            $table->timestamps();
        });

        Schema::create('reading_room_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reading_room_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('seat_number');
            $table->date('booking_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->enum('status', ['booked', 'checked_in', 'completed', 'cancelled', 'no_show'])->default('booked');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reading_room_bookings');
        Schema::dropIfExists('reading_rooms');
    }
};
