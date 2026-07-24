@extends('layouts.app')
@section('eyebrow', 'Overview')
@section('title', 'Circulation Desk')

@section('content')
<div class="grid grid-4" style="margin-bottom:20px;">
    <div class="stat">
        <div class="label">Titles Catalogued</div>
        <div class="value">{{ number_format($totalBooks) }}</div>
        <div class="delta">{{ number_format($totalCopies) }} physical copies</div>
    </div>
    <div class="stat">
        <div class="label">On Loan Now</div>
        <div class="value">{{ number_format($borrowedNow) }}</div>
        <div class="delta {{ $overdueNow > 0 ? 'bad' : '' }}">{{ $overdueNow }} overdue</div>
    </div>
    <div class="stat">
        <div class="label">Active Members</div>
        <div class="value">{{ number_format($activeMembers) }}</div>
        <div class="delta">{{ $activeReservations }} in reservation queues</div>
    </div>
    <div class="stat">
        <div class="label">Fines Outstanding</div>
        <div class="value">UGX {{ number_format($pendingFines) }}</div>
        <div class="delta">{{ $roomBookingsToday }} reading-room bookings today</div>
    </div>
</div>

<div class="grid grid-2" style="align-items:start;">
    <div class="card">
        <span class="card-tab">Overdue Ledger</span>
        <div class="flex-between" style="margin-bottom:6px;">
            <h3 style="font-size:16px;">Needs follow-up</h3>
            <a href="{{ route('borrowings.index', ['status' => 'overdue']) }}" class="btn btn-outline btn-sm">View all</a>
        </div>
        @if($overdueList->isEmpty())
            <div class="empty-state">
                <div class="stamp pine small">All<br>Clear</div>
                <p>No overdue loans right now — nicely kept shelf.</p>
            </div>
        @else
            <table>
                <thead><tr><th>Member</th><th>Title</th><th>Days late</th><th></th></tr></thead>
                <tbody>
                @foreach($overdueList as $b)
                    <tr>
                        <td>{{ $b->user->name }}</td>
                        <td>{{ $b->bookCopy->book->title }}</td>
                        <td><span class="badge overdue">{{ $b->daysOverdue() }}d late</span></td>
                        <td>
                            <form method="POST" action="{{ route('borrowings.return', $b) }}">
                                @csrf
                                <button class="btn btn-outline btn-sm" type="submit">Mark returned</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="card">
        <span class="card-tab">Most Borrowed</span>
        <h3 style="font-size:16px; margin-bottom:12px;">Popular titles this term</h3>
        <table>
            <thead><tr><th>Title</th><th>Times borrowed</th></tr></thead>
            <tbody>
            @foreach($mostBorrowed as $book)
                <tr>
                    <td>
                        <div style="font-weight:600;">{{ $book->title }}</div>
                        <div class="book-meta">{{ $book->category->name ?? 'Uncategorised' }}</div>
                    </td>
                    <td class="mono">{{ $book->times_borrowed }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="margin-top:16px;">
    <span class="card-tab">Quick actions</span>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="{{ route('borrowings.create') }}" class="btn btn-primary">Issue a book</a>
        <a href="{{ route('books.create') }}" class="btn btn-brass">Catalogue new title</a>
        <a href="{{ route('members.index') }}" class="btn btn-outline">Look up a member</a>
        <a href="{{ route('reports.index') }}" class="btn btn-outline">View reports</a>
    </div>
</div>
@endsection
