<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Fine;
use App\Models\ReadingRoomBooking;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isStaff()) {
            return $this->staffDashboard();
        }

        return $this->memberDashboard($user);
    }

    protected function memberDashboard(User $user)
    {
        $activeBorrowings = $user->activeBorrowings()->with('bookCopy.book')->orderBy('due_at')->get();
        $unpaidFines = $user->unpaidFines()->with('borrowing.bookCopy.book')->get();
        $reservations = $user->reservations()->whereIn('status', ['queued', 'ready'])->with('book')->get();
        $upcomingRoomBookings = $user->readingRoomBookings()
            ->where('booking_date', '>=', now()->toDateString())
            ->where('status', 'booked')
            ->with('readingRoom')
            ->orderBy('booking_date')->orderBy('start_time')
            ->get();

        return view('dashboard.member', compact('activeBorrowings', 'unpaidFines', 'reservations', 'upcomingRoomBookings'));
    }

    protected function staffDashboard()
    {
        $totalBooks = Book::count();
        $totalCopies = DB::table('book_copies')->count();
        $borrowedNow = Borrowing::whereNull('returned_at')->count();
        $overdueNow = Borrowing::whereNull('returned_at')->where('due_at', '<', now()->toDateString())->count();
        $activeMembers = User::where('role', 'member')->where('is_suspended', false)->count();
        $pendingFines = Fine::where('paid', false)->sum('amount');
        $activeReservations = Reservation::whereIn('status', ['queued', 'ready'])->count();
        $roomBookingsToday = ReadingRoomBooking::where('booking_date', now()->toDateString())->count();

        $mostBorrowed = Book::orderByDesc('times_borrowed')->take(5)->get();

        $overdueList = Borrowing::whereNull('returned_at')
            ->where('due_at', '<', now()->toDateString())
            ->with(['user', 'bookCopy.book'])
            ->orderBy('due_at')
            ->take(8)
            ->get();

        $driver = DB::connection()->getDriverName();
        $monthExpr = $driver === 'sqlite'
            ? "strftime('%Y-%m', borrowed_at)"
            : "DATE_FORMAT(borrowed_at, '%Y-%m')";

        $monthlyCirculation = Borrowing::selectRaw("{$monthExpr} as month, COUNT(*) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->map(fn ($row) => ['month' => $row->month, 'total' => $row->total]);

        return view('dashboard.staff', compact(
            'totalBooks', 'totalCopies', 'borrowedNow', 'overdueNow', 'activeMembers',
            'pendingFines', 'activeReservations', 'roomBookingsToday', 'mostBorrowed',
            'overdueList', 'monthlyCirculation'
        ));
    }
}
