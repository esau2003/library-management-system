<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Fine;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $topBooks = Book::orderByDesc('times_borrowed')->take(10)->get();

        $categoryBreakdown = Category::withCount('books')->orderByDesc('books_count')->get();

        $topBorrowers = User::where('role', 'member')
            ->withCount('borrowings')
            ->orderByDesc('borrowings_count')
            ->take(10)
            ->get();

        $finesCollected = Fine::where('paid', true)->sum('amount');
        $finesOutstanding = Fine::where('paid', false)->sum('amount');

        $overdueRate = Borrowing::count() > 0
            ? round(Borrowing::whereNull('returned_at')->where('due_at', '<', now())->count() / max(Borrowing::whereNull('returned_at')->count(), 1) * 100)
            : 0;

        return view('reports.index', compact(
            'topBooks', 'categoryBreakdown', 'topBorrowers', 'finesCollected', 'finesOutstanding', 'overdueRate'
        ));
    }
}
