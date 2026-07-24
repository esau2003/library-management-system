@extends('layouts.app')
@section('eyebrow', 'Cataloguing')
@section('title', 'Add a new title')

@section('content')
<div class="card" style="max-width:640px;">
    <form method="POST" action="{{ route('books.store') }}">
        @csrf
        <div class="field">
            <label>Title</label>
            <input type="text" name="title" value="{{ old('title') }}" required>
        </div>
        <div class="grid grid-2">
            <div class="field">
                <label>ISBN</label>
                <input type="text" name="isbn" value="{{ old('isbn') }}">
            </div>
            <div class="field">
                <label>Call number</label>
                <input type="text" name="call_number" value="{{ old('call_number') }}" placeholder="e.g. QA76.73 K46 2024">
            </div>
        </div>
        <div class="field">
            <label>Author(s) — comma separated</label>
            <input type="text" name="author_names" value="{{ old('author_names') }}" placeholder="e.g. Robert C. Martin, Kent Beck">
        </div>
        <div class="grid grid-2">
            <div class="field">
                <label>Category</label>
                <select name="category_id">
                    <option value="">— none —</option>
                    @foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                </select>
            </div>
            <div class="field">
                <label>Publisher</label>
                <select name="publisher_id">
                    <option value="">— none —</option>
                    @foreach($publishers as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach
                </select>
            </div>
        </div>
        <div class="grid grid-2">
            <div class="field">
                <label>Published year</label>
                <input type="number" name="published_year" value="{{ old('published_year') }}">
            </div>
            <div class="field">
                <label>Edition</label>
                <input type="text" name="edition" value="{{ old('edition') }}">
            </div>
        </div>
        <div class="grid grid-2">
            <div class="field">
                <label>Shelf / aisle number</label>
                <input type="number" name="shelf_location" value="{{ old('shelf_location') }}">
            </div>
            <div class="field">
                <label>Number of copies to add</label>
                <input type="number" name="copies" value="{{ old('copies', 1) }}" min="1" required>
            </div>
        </div>
        <div class="field">
            <label>Description</label>
            <textarea name="description" rows="4">{{ old('description') }}</textarea>
        </div>
        <button class="btn btn-primary" type="submit">Add to catalogue</button>
        <a href="{{ route('books.index') }}" class="btn btn-ghost">Cancel</a>
    </form>
</div>
@endsection
