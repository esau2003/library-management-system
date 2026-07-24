<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ReadingRoom;
use App\Models\ReadingRoomBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReadingRoomController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('date', now()->toDateString());
        $rooms = ReadingRoom::with(['bookings' => fn ($q) => $q->where('booking_date', $date)])->get();
        $myBookings = Auth::user()->readingRoomBookings()
            ->where('booking_date', '>=', now()->toDateString())
            ->whereIn('status', ['booked', 'checked_in'])
            ->with('readingRoom')
            ->orderBy('booking_date')->orderBy('start_time')
            ->get();

        return view('reading-rooms.index', compact('rooms', 'date', 'myBookings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reading_room_id' => ['required', 'exists:reading_rooms,id'],
            'seat_number' => ['required', 'integer', 'min:1'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required'],
            'end_time' => ['required', 'after:start_time'],
        ]);

        $room = ReadingRoom::findOrFail($validated['reading_room_id']);

        if ($validated['seat_number'] > $room->capacity) {
            return back()->withErrors(['seat_number' => 'This room only has ' . $room->capacity . ' seats.']);
        }

        $clash = ReadingRoomBooking::where('reading_room_id', $room->id)
            ->where('seat_number', $validated['seat_number'])
            ->where('booking_date', $validated['booking_date'])
            ->whereIn('status', ['booked', 'checked_in'])
            ->where(function ($q) use ($validated) {
                $q->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                  ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                  ->orWhere(function ($q2) use ($validated) {
                      $q2->where('start_time', '<=', $validated['start_time'])
                         ->where('end_time', '>=', $validated['end_time']);
                  });
            })->exists();

        if ($clash) {
            return back()->withErrors(['seat_number' => 'That seat is already booked for an overlapping time slot.']);
        }

        ReadingRoomBooking::create($validated + ['user_id' => Auth::id(), 'status' => 'booked']);

        ActivityLog::record(Auth::id(), 'room.booked', Auth::user()->name . ' booked seat ' . $validated['seat_number'] . ' in ' . $room->name . '.');

        return back()->with('status', 'Seat ' . $validated['seat_number'] . ' reserved for ' . $validated['booking_date'] . '.');
    }

    public function cancel(ReadingRoomBooking $booking)
    {
        if ($booking->user_id !== Auth::id() && !Auth::user()->isStaff()) {
            abort(403);
        }

        $booking->update(['status' => 'cancelled']);
        return back()->with('status', 'Seat booking cancelled.');
    }
}
