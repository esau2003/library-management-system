<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Book;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Auth::user()->isStaff()
            ? Reservation::with(['book', 'user'])->whereIn('status', ['queued', 'ready'])->orderBy('reserved_at')->paginate(15)
            : Auth::user()->reservations()->with('book')->orderByDesc('reserved_at')->paginate(15);

        return view('reservations.index', compact('reservations'));
    }

    public function store(Book $book)
    {
        if ($book->isAvailable()) {
            return back()->withErrors(['book' => 'This title has copies available right now — no need to reserve, just borrow it.']);
        }

        $existing = Reservation::where('book_id', $book->id)
            ->where('user_id', Auth::id())
            ->whereIn('status', ['queued', 'ready'])
            ->exists();

        if ($existing) {
            return back()->withErrors(['book' => 'You already have an active reservation for this title.']);
        }

        Reservation::create([
            'book_id' => $book->id,
            'user_id' => Auth::id(),
            'status' => 'queued',
            'reserved_at' => now(),
        ]);

        $position = Reservation::where('book_id', $book->id)->where('status', 'queued')->count();

        ActivityLog::record(Auth::id(), 'reservation.created', Auth::user()->name . ' reserved "' . $book->title . '".');

        return back()->with('status', "Reserved. You're position {$position} in the queue for \"{$book->title}\".");
    }

    public function cancel(Reservation $reservation)
    {
        if ($reservation->user_id !== Auth::id() && !Auth::user()->isStaff()) {
            abort(403);
        }

        $reservation->update(['status' => 'cancelled']);
        return back()->with('status', 'Reservation cancelled.');
    }
}
