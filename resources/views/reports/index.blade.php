@extends('layouts.app')
@section('eyebrow', 'Analytics')
@section('title', 'Reports')

@section('content')
<div class="grid grid-3" style="margin-bottom:20px;">
    <div class="stat">
        <div class="label">Fines collected</div>
        <div class="value">UGX {{ number_format($finesCollected) }}</div>
    </div>
    <div class="stat">
        <div class="label">Fines outstanding</div>
        <div class="value">UGX {{ number_format($finesOutstanding) }}</div>
    </div>
    <div class="stat">
        <div class="label">Overdue rate</div>
        <div class="value">{{ $overdueRate }}%</div>
        <div class="delta {{ $overdueRate > 15 ? 'bad' : '' }}">of active loans</div>
    </div>
</div>

<div class="grid grid-2" style="align-items:start;">
    <div class="card">
        <span class="card-tab">Top 10 borrowed titles</span>
        <table>
            <thead><tr><th>Title</th><th>Times borrowed</th></tr></thead>
            <tbody>
            @foreach($topBooks as $book)
                <tr><td>{{ $book->title }}</td><td class="mono">{{ $book->times_borrowed }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="card">
        <span class="card-tab">Collection by category</span>
        <table>
            <thead><tr><th>Category</th><th>Titles</th></tr></thead>
            <tbody>
            @foreach($categoryBreakdown as $cat)
                <tr><td>{{ $cat->name }}</td><td class="mono">{{ $cat->books_count }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="margin-top:16px;">
    <span class="card-tab">Most active borrowers</span>
    <table>
        <thead><tr><th>Member</th><th>Total loans</th></tr></thead>
        <tbody>
        @foreach($topBorrowers as $u)
            <tr><td>{{ $u->name }}</td><td class="mono">{{ $u->borrowings_count }}</td></tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
