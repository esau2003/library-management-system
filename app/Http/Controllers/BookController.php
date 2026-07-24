<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Author;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::query()->with(['category', 'authors', 'copies']);

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%")
                  ->orWhere('call_number', 'like', "%{$search}%")
                  ->orWhereHas('authors', fn ($a) => $a->where('name', 'like', "%{$search}%"));
            });
        }

        if ($categoryId = $request->input('category')) {
            $query->where('category_id', $categoryId);
        }

        if ($request->input('availability') === 'available') {
            $query->whereHas('copies', fn ($c) => $c->where('status', 'available'));
        }

        $books = $query->orderBy('title')->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('books.index', compact('books', 'categories'));
    }

    public function show(Book $book)
    {
        $book->load(['category', 'publisher', 'authors', 'copies', 'reviews.user']);

        $userHasActiveLoan = Auth::check() && \App\Models\Borrowing::whereNull('returned_at')
            ->where('user_id', Auth::id())
            ->whereIn('book_copy_id', $book->copies->pluck('id'))
            ->exists();

        $alreadyReserved = Auth::check() && Reservation::where('book_id', $book->id)
            ->where('user_id', Auth::id())
            ->whereIn('status', ['queued', 'ready'])
            ->exists();

        $alreadyReviewed = Auth::check() && $book->reviews->where('user_id', Auth::id())->isNotEmpty();

        return view('books.show', compact('book', 'alreadyReserved', 'alreadyReviewed'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $authors = Author::orderBy('name')->get();
        $publishers = Publisher::orderBy('name')->get();
        return view('books.create', compact('categories', 'authors', 'publishers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:20', 'unique:books,isbn'],
            'call_number' => ['nullable', 'string', 'max:40'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'publisher_id' => ['nullable', 'exists:publishers,id'],
            'published_year' => ['nullable', 'integer', 'min:1400', 'max:' . (date('Y') + 1)],
            'edition' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'shelf_location' => ['nullable', 'integer'],
            'author_names' => ['nullable', 'string'],
            'copies' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $book = Book::create($validated);

        if (!empty($validated['author_names'])) {
            $names = array_filter(array_map('trim', explode(',', $validated['author_names'])));
            $authorIds = collect($names)->map(fn ($name) => Author::firstOrCreate(['name' => $name])->id);
            $book->authors()->sync($authorIds);
        }

        $prefix = strtoupper(Str::substr($book->title, 0, 3));
        for ($i = 1; $i <= $validated['copies']; $i++) {
            BookCopy::create([
                'book_id' => $book->id,
                'barcode' => $prefix . '-' . $book->id . '-' . str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                'status' => 'available',
            ]);
        }

        ActivityLog::record(Auth::id(), 'book.created', Auth::user()->name . ' catalogued "' . $book->title . '".');

        return redirect()->route('books.show', $book)->with('status', 'Book added to the catalogue with ' . $validated['copies'] . ' copies.');
    }

    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();
        $publishers = Publisher::orderBy('name')->get();
        $book->load('authors', 'copies');
        return view('books.edit', compact('book', 'categories', 'publishers'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:20', 'unique:books,isbn,' . $book->id],
            'call_number' => ['nullable', 'string', 'max:40'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'publisher_id' => ['nullable', 'exists:publishers,id'],
            'published_year' => ['nullable', 'integer'],
            'edition' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'shelf_location' => ['nullable', 'integer'],
        ]);

        $book->update($validated);
        ActivityLog::record(Auth::id(), 'book.updated', Auth::user()->name . ' updated "' . $book->title . '".');

        return redirect()->route('books.show', $book)->with('status', 'Book record updated.');
    }

    public function destroy(Book $book)
    {
        $title = $book->title;
        $book->delete();
        ActivityLog::record(Auth::id(), 'book.deleted', Auth::user()->name . ' removed "' . $title . '" from the catalogue.');
        return redirect()->route('books.index')->with('status', 'Book removed from the catalogue.');
    }

    public function addCopy(Book $book)
    {
        $count = $book->copies()->count() + 1;
        $prefix = strtoupper(Str::substr($book->title, 0, 3));
        BookCopy::create([
            'book_id' => $book->id,
            'barcode' => $prefix . '-' . $book->id . '-' . str_pad((string) $count, 3, '0', STR_PAD_LEFT),
            'status' => 'available',
        ]);

        return back()->with('status', 'New copy added to shelf.');
    }
}
