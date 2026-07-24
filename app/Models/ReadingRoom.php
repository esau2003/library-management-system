<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReadingRoom extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'floor', 'capacity', 'has_power_outlets'];

    public function bookings() { return $this->hasMany(ReadingRoomBooking::class); }

    public function seatsTakenOn(string $date): array
    {
        return $this->bookings()
            ->where('booking_date', $date)
            ->whereIn('status', ['booked', 'checked_in'])
            ->pluck('seat_number')
            ->toArray();
    }
}
