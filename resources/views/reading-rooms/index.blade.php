@extends('layouts.app')
@section('eyebrow', 'Study Spaces')
@section('title', 'Reading Rooms')

@section('content')
<div class="grid grid-2" style="align-items:start;">
    <div>
        <div class="card">
            <span class="card-tab">Book a seat</span>
            <form method="POST" action="{{ route('reading-rooms.store') }}">
                @csrf
                <div class="field">
                    <label>Room</label>
                    <select name="reading_room_id" required>
                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}">{{ $room->name }} ({{ $room->floor }}) — {{ $room->capacity }} seats</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-2">
                    <div class="field">
                        <label>Seat number</label>
                        <input type="number" name="seat_number" min="1" required>
                    </div>
                    <div class="field">
                        <label>Date</label>
                        <input type="date" name="booking_date" value="{{ $date }}" required>
                    </div>
                </div>
                <div class="grid grid-2">
                    <div class="field">
                        <label>Start time</label>
                        <input type="time" name="start_time" required>
                    </div>
                    <div class="field">
                        <label>End time</label>
                        <input type="time" name="end_time" required>
                    </div>
                </div>
                <button class="btn btn-primary" type="submit">Reserve seat</button>
            </form>
        </div>
    </div>

    <div>
        <div class="card">
            <span class="card-tab">Your upcoming bookings</span>
            @forelse($myBookings as $b)
                <div class="flex-between" style="padding:8px 0; border-bottom:1px solid var(--card-line);">
                    <div>
                        <div style="font-weight:600;">{{ $b->readingRoom->name }} — Seat {{ $b->seat_number }}</div>
                        <div class="book-meta mono">{{ $b->booking_date->format('d M Y') }}, {{ $b->start_time }}–{{ $b->end_time }}</div>
                    </div>
                    <form method="POST" action="{{ route('reading-rooms.cancel', $b) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-ghost btn-sm" type="submit">Cancel</button>
                    </form>
                </div>
            @empty
                <p class="help-text">No upcoming bookings.</p>
            @endforelse
        </div>

        <div class="card">
            <span class="card-tab">Rooms overview</span>
            @foreach($rooms as $room)
                <div class="flex-between" style="padding:8px 0; border-bottom:1px solid var(--card-line);">
                    <div>
                        <div style="font-weight:600;">{{ $room->name }}</div>
                        <div class="book-meta">{{ $room->floor }} · {{ $room->capacity }} seats {{ $room->has_power_outlets ? '· power outlets' : '' }}</div>
                    </div>
                    <span class="badge reserved">{{ $room->bookings->count() }} booked today</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
