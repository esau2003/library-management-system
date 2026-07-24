@extends('layouts.app')
@section('eyebrow', $book->category->name ?? 'Uncategorised')
@section('title', Str::limit($book->title, 45))

@section('content')
<div class="grid grid-2" style="grid-template-columns:280px 1fr; align-items:start;">
    <div>
        <div class="book-spine" style="height:220px; font-size:16px; margin-bottom:14px;">{{ $book->title }}</div>
        <div class="card">
            <div style="margin-bottom:10px;">
                @if($book->isAvailable())
                    <span class="badge available">{{ $book->availableCopies()->count() }} of {{ $book->totalCopies() }} available</span>
                @else
                    <span class="badge borrowed">All {{ $book->totalCopies() }} copies out</span>
                @endif
            </div>
            <table style="font-size:12.5px;">
                <tbody>
                    <tr><td style="padding:6px 0; color:var(--ink-soft);">Call number</td><td class="mono">{{ $book->call_number ?: '—' }}</td></tr>
                    <tr><td style="padding:6px 0; color:var(--ink-soft);">ISBN</td><td class="mono">{{ $book->isbn ?: '—' }}</td></tr>
                    <tr><td style="padding:6px 0; color:var(--ink-soft);">Publisher</td><td>{{ $book->publisher->name ?? '—' }}</td></tr>
                    <tr><td style="padding:6px 0; color:var(--ink-soft);">Year</td><td>{{ $book->published_year ?: '—' }}</td></tr>
                    <tr><td style="padding:6px 0; color:var(--ink-soft);">Shelf</td><td>Aisle {{ $book->shelf_location ?: '—' }}</td></tr>
                    <tr><td style="padding:6px 0; color:var(--ink-soft);">Borrowed</td><td>{{ $book->times_borrowed }}× total</td></tr>
                </tbody>
            </table>

            <hr class="divider">

            @auth
                @if(!$book->isAvailable() && !$alreadyReserved)
                    <form method="POST" action="{{ route('books.reserve', $book) }}">
                        @csrf
                        <button class="btn btn-primary btn-block" type="submit">Reserve this title</button>
                    </form>
                @elseif($alreadyReserved)
                    <div class="badge reserved" style="width:100%; justify-content:center; padding:9px;">You're in the queue</div>
                @endif
            @endauth

            @if(auth()->user()->isStaff())
                <div style="display:flex; gap:8px; margin-top:10px;">
                    <a href="{{ route('books.edit', $book) }}" class="btn btn-outline btn-sm" style="flex:1;">Edit</a>
                    <form method="POST" action="{{ route('books.add-copy', $book) }}" style="flex:1;">
                        @csrf
                        <button class="btn btn-outline btn-sm btn-block" type="submit">+ Add copy</button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <div>
        <div class="card">
            <span class="card-tab">About this title</span>
            <h2 style="font-size:22px; margin-bottom:4px;">{{ $book->title }}</h2>
            <p class="book-meta" style="margin-bottom:14px;">by {{ $book->authorNames() ?: 'Unknown author' }}</p>
            @if($book->reviews_count > 0)
                <div class="stars">{{ str_repeat('★', round($book->average_rating)) }}{{ str_repeat('☆', 5 - round($book->average_rating)) }}
                    <span class="book-meta" style="margin-left:4px;">{{ $book->average_rating }} ({{ $book->reviews_count }} review{{ $book->reviews_count === 1 ? '' : 's' }})</span>
                </div>
            @endif
            <p style="margin-top:14px; line-height:1.7;">{{ $book->description ?: 'No description has been catalogued for this title yet.' }}</p>
        </div>

        <div class="card">
            <span class="card-tab">Copies on the shelf</span>
            <table>
                <thead><tr><th>Barcode</th><th>Status</th><th>Condition</th></tr></thead>
                <tbody>
                @foreach($book->copies as $copy)
                    <tr>
                        <td class="mono">{{ $copy->barcode }}</td>
                        <td><span class="badge {{ $copy->status }}">{{ ucfirst($copy->status) }}</span></td>
                        <td>{{ ucfirst($copy->condition) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="card">
            <span class="card-tab">Reader reviews</span>
            @auth
                @if(!$alreadyReviewed)
                <form method="POST" action="{{ route('books.reviews.store', $book) }}" style="margin-bottom:18px;">
                    @csrf
                    <div class="field">
                        <label>Your rating</label>
                        <select name="rating" required>
                            <option value="">Choose…</option>
                            @for($i = 5; $i >= 1; $i--)<option value="{{ $i }}">{{ $i }} star{{ $i > 1 ? 's' : '' }}</option>@endfor
                        </select>
                    </div>
                    <div class="field">
                        <label>Comment (optional)</label>
                        <textarea name="comment" rows="2"></textarea>
                    </div>
                    <button class="btn btn-outline btn-sm" type="submit">Post review</button>
                </form>
                <hr class="divider">
                @endif
            @endauth

            @forelse($book->reviews as $review)
                <div style="padding:10px 0; border-bottom:1px solid var(--card-line);">
                    <div class="flex-between">
                        <strong style="font-size:13px;">{{ $review->user->name }}</strong>
                        <span class="stars">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                    </div>
                    @if($review->comment)<p class="book-meta" style="margin-top:4px;">{{ $review->comment }}</p>@endif
                </div>
            @empty
                <p class="help-text">No reviews yet — be the first to share your thoughts.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
