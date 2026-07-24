@extends('layouts.app')
@section('eyebrow', 'Collection')
@section('title', 'Catalogue')

@section('content')
<div class="card" style="margin-bottom:18px;">
    <form method="GET" action="{{ route('books.index') }}" class="grid grid-4" style="align-items:end;">
        <div class="field" style="margin-bottom:0;">
            <label>Search</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Title, author, ISBN, call number…">
        </div>
        <div class="field" style="margin-bottom:0;">
            <label>Category</label>
            <select name="category">
                <option value="">All categories</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field" style="margin-bottom:0;">
            <label>Availability</label>
            <select name="availability">
                <option value="">Any</option>
                <option value="available" @selected(request('availability') === 'available')>Available now</option>
            </select>
        </div>
        <button class="btn btn-primary" type="submit">Search</button>
    </form>
</div>

@if(auth()->user()->isStaff())
<div class="flex-between" style="margin-bottom:14px;">
    <span class="help-text" style="color:var(--muted);">{{ $books->total() }} title(s) in the collection</span>
    <a href="{{ route('books.create') }}" class="btn btn-brass btn-sm">+ Catalogue a new title</a>
</div>
@endif

@if($books->isEmpty())
    <div class="card empty-state">
        <div class="stamp small">No<br>Match</div>
        <p>No titles matched your search. Try a broader term.</p>
    </div>
@else
<div class="grid grid-4">
    @foreach($books as $book)
        <a href="{{ route('books.show', $book) }}" class="book-card">
            <div class="book-spine">{{ Str::limit($book->title, 40) }}</div>
            <div>
                <div class="book-title">{{ Str::limit($book->title, 38) }}</div>
                <div class="book-meta">{{ $book->authorNames() ?: 'Unknown author' }}</div>
            </div>
            <div class="flex-between" style="margin-top:auto;">
                @if($book->isAvailable())
                    <span class="badge available">Available</span>
                @else
                    <span class="badge borrowed">All copies out</span>
                @endif
                <span class="mono book-meta">{{ $book->call_number }}</span>
            </div>
        </a>
    @endforeach
</div>
<div class="pagination">{{ $books->links() }}</div>
@endif
@endsection
