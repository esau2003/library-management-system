@extends('layouts.app')
@section('eyebrow', 'Circulation Desk')
@section('title', 'Issue a book')

@section('content')
<div class="card" style="max-width:520px;">
    <form method="POST" action="{{ route('borrowings.issue') }}">
        @csrf
        <div class="field">
            <label>Member</label>
            <select name="user_id" required>
                <option value="">Select a member…</option>
                @foreach($members as $m)
                    <option value="{{ $m->id }}" @selected(old('user_id') == $m->id)>{{ $m->name }} — {{ $m->member_code }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label>Book copy barcode</label>
            <input type="text" name="barcode" value="{{ old('barcode') }}" placeholder="Scan or type barcode, e.g. INT-3-001" required autofocus>
            <p class="help-text">Find the barcode on the book's page under "Copies on the shelf".</p>
        </div>
        <button class="btn btn-primary" type="submit">Issue this book — 14 day loan</button>
        <a href="{{ route('borrowings.index') }}" class="btn btn-ghost">Cancel</a>
    </form>
</div>
@endsection
