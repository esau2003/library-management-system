<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReadingRoomBooking extends Model
{
    use HasFactory;
    protected $fillable = [
        'reading_room_id', 'user_id', 'seat_number', 'booking_date',
        'start_time', 'end_time', 'status',
    ];

    protected function casts(): array
    {
        return ['booking_date' => 'date'];
    }

    public function readingRoom() { return $this->belongsTo(ReadingRoom::class); }
    public function user() { return $this->belongsTo(User::class); }
}
