<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\BookCopy;
use App\Models\Borrowing;
use App\Models\Fine;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowingController extends Controller
{
    const LOAN_DAYS = 14;
    const MAX_RENEWALS = 2;
    const FINE_PER_DAY = 500; // UGX per day overdue

    public function index(Request $request)
    {
        $query = Borrowing::with(['user', 'bookCopy.book']);

        if ($request->input('status') === 'active') {
            $query->whereNull('returned_at');
        } elseif ($request->input('status') === 'overdue') {
            $query->whereNull('returned_at')->where('due_at', '<', now()->toDateString());
        } elseif ($request->input('status') === 'returned') {
            $query->whereNotNull('returned_at');
        }

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('member_code', 'like', "%{$search}%"))
                  ->orWhereHas('bookCopy.book', fn ($b) => $b->where('title', 'like', "%{$search}%"));
            });
        }

        $borrowings = $query->orderByDesc('borrowed_at')->paginate(15)->withQueryString();

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $members = User::where('role', 'member')->where('is_suspended', false)->orderBy('name')->get();
        return view('borrowings.create', compact('members'));
    }

    public function issue(Request $request)
    {
        $validated = $request->validate([
            'barcode' => ['required', 'string', 'exists:book_copies,barcode'],
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $copy = BookCopy::where('barcode', $validated['barcode'])->firstOrFail();
        $borrower = User::findOrFail($validated['user_id']);

        if ($copy->status !== 'available') {
            return back()->withErrors(['barcode' => 'This copy is not currently available (' . $copy->status . ').']);
        }

        if ($borrower->unpaidFines()->sum('amount') >= 10000) {
            return back()->withErrors(['user_id' => $borrower->name . ' has unpaid fines exceeding the borrowing limit.']);
        }

        if ($borrower->activeBorrowings()->count() >= 5) {
            return back()->withErrors(['user_id' => $borrower->name . ' has already reached the 5-book borrowing limit.']);
        }

        $borrowing = Borrowing::create([
            'book_copy_id' => $copy->id,
            'user_id' => $borrower->id,
            'issued_by' => Auth::id(),
            'borrowed_at' => now(),
            'due_at' => now()->addDays(self::LOAN_DAYS),
        ]);

        $copy->update(['status' => 'borrowed']);
        $copy->book()->increment('times_borrowed');

        ActivityLog::record(Auth::id(), 'book.issued', $copy->book->title . ' issued to ' . $borrower->name . '.');

        return redirect()->route('borrowings.index')->with('status', '"' . $copy->book->title . '" issued to ' . $borrower->name . '. Due back ' . $borrowing->due_at->format('d M Y') . '.');
    }

    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->returned_at) {
            return back()->withErrors(['borrowing' => 'This copy has already been returned.']);
        }

        $borrowing->update(['returned_at' => now()]);
        $borrowing->bookCopy->update(['status' => 'available']);

        if ($borrowing->isOverdue()) {
            $days = (int) now()->startOfDay()->diffInDays($borrowing->due_at);
            Fine::create([
                'borrowing_id' => $borrowing->id,
                'user_id' => $borrowing->user_id,
                'amount' => $days * self::FINE_PER_DAY,
                'reason' => "Returned {$days} day(s) late",
            ]);
        }

        // Promote next reservation in queue, if any
        $nextReservation = Reservation::where('book_id', $borrowing->bookCopy->book_id)
            ->where('status', 'queued')
            ->orderBy('reserved_at')
            ->first();

        if ($nextReservation) {
            $nextReservation->update([
                'status' => 'ready',
                'notified_at' => now(),
                'expires_at' => now()->addDays(2),
            ]);
            $borrowing->bookCopy->update(['status' => 'reserved']);
        }

        ActivityLog::record(Auth::id(), 'book.returned', $borrowing->bookCopy->book->title . ' returned by ' . $borrowing->user->name . '.');

        return back()->with('status', 'Return recorded successfully.');
    }

    public function renew(Borrowing $borrowing)
    {
        if ($borrowing->returned_at) {
            return back()->withErrors(['borrowing' => 'Cannot renew a returned book.']);
        }

        if ($borrowing->renewed_count >= self::MAX_RENEWALS) {
            return back()->withErrors(['borrowing' => 'Maximum renewals reached for this loan.']);
        }

        if (Reservation::where('book_id', $borrowing->bookCopy->book_id)->where('status', 'queued')->exists()) {
            return back()->withErrors(['borrowing' => 'Cannot renew: another member is waiting for this title.']);
        }

        $borrowing->update([
            'due_at' => $borrowing->due_at->addDays(self::LOAN_DAYS),
            'renewed_count' => $borrowing->renewed_count + 1,
        ]);

        return back()->with('status', 'Loan renewed. New due date: ' . $borrowing->due_at->format('d M Y'));
    }
}
