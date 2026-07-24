@extends('layouts.app')
@section('eyebrow', 'Cataloguing')
@section('title', 'Edit title')

@section('content')
<div class="card" style="max-width:640px;">
    <form method="POST" action="{{ route('books.update', $book) }}">
        @csrf
        @method('PUT')
        <div class="field">
            <label>Title</label>
            <input type="text" name="title" value="{{ old('title', $book->title) }}" required>
        </div>
        <div class="grid grid-2">
            <div class="field">
                <label>ISBN</label>
                <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}">
            </div>
            <div class="field">
                <label>Call number</label>
                <input type="text" name="call_number" value="{{ old('call_number', $book->call_number) }}">
            </div>
        </div>
        <div class="grid grid-2">
            <div class="field">
                <label>Category</label>
                <select name="category_id">
                    <option value="">— none —</option>
                    @foreach($categories as $c)<option value="{{ $c->id }}" @selected($book->category_id == $c->id)>{{ $c->name }}</option>@endforeach
                </select>
            </div>
            <div class="field">
                <label>Publisher</label>
                <select name="publisher_id">
                    <option value="">— none —</option>
                    @foreach($publishers as $p)<option value="{{ $p->id }}" @selected($book->publisher_id == $p->id)>{{ $p->name }}</option>@endforeach
                </select>
            </div>
        </div>
        <div class="grid grid-2">
            <div class="field">
                <label>Published year</label>
                <input type="number" name="published_year" value="{{ old('published_year', $book->published_year) }}">
            </div>
            <div class="field">
                <label>Edition</label>
                <input type="text" name="edition" value="{{ old('edition', $book->edition) }}">
            </div>
        </div>
        <div class="field">
            <label>Shelf / aisle number</label>
            <input type="number" name="shelf_location" value="{{ old('shelf_location', $book->shelf_location) }}">
        </div>
        <div class="field">
            <label>Description</label>
            <textarea name="description" rows="4">{{ old('description', $book->description) }}</textarea>
        </div>
        <button class="btn btn-primary" type="submit">Save changes</button>
        <a href="{{ route('books.show', $book) }}" class="btn btn-ghost">Cancel</a>

        <hr class="divider">
        <button class="btn btn-outline btn-sm" type="submit" form="delete-book-form" style="color:var(--stamp); border-color:var(--stamp);" onclick="return confirm('Remove this title and all its copies from the catalogue?')">Delete title</button>
    </form>
    <form id="delete-book-form" method="POST" action="{{ route('books.destroy', $book) }}">
        @csrf
        @method('DELETE')
    </form>
</div>
@endsection
