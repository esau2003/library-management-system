<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Book $book)
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $book->reviews()->updateOrCreate(
            ['user_id' => Auth::id()],
            $validated
        );

        $book->update([
            'reviews_count' => $book->reviews()->count(),
            'average_rating' => round($book->reviews()->avg('rating'), 2),
        ]);

        return back()->with('status', 'Thanks for your review!');
    }
}
