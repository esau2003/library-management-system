@extends('layouts.app')
@section('eyebrow', 'Your account')
@section('title', 'Welcome back, ' . explode(' ', auth()->user()->name)[0])

@section('content')
<div class="grid grid-3" style="margin-bottom:20px;">
    <div class="stat">
        <div class="label">Books on loan</div>
        <div class="value">{{ $activeBorrowings->count() }}</div>
        <div class="delta {{ $activeBorrowings->where('due_at', '<', now())->count() > 0 ? 'bad' : '' }}">
            {{ $activeBorrowings->where('due_at', '<', now())->count() }} overdue
        </div>
    </div>
    <div class="stat">
        <div class="label">Outstanding fines</div>
        <div class="value">UGX {{ number_format($unpaidFines->sum('amount')) }}</div>
        <div class="delta {{ $unpaidFines->count() ? 'bad' : '' }}">{{ $unpaidFines->count() }} unpaid</div>
    </div>
    <div class="stat">
        <div class="label">Reservations queued</div>
        <div class="value">{{ $reservations->count() }}</div>
        <div class="delta">{{ $reservations->where('status', 'ready')->count() }} ready for pickup</div>
    </div>
</div>

<div class="card">
    <span class="card-tab">Currently borrowed</span>
    @if($activeBorrowings->isEmpty())
        <div class="empty-state">
            <div class="stamp small">No<br>Loans</div>
            <p>Nothing checked out yet. <a href="{{ route('books.index') }}" style="color:var(--stamp); font-weight:600;">Browse the catalogue →</a></p>
        </div>
    @else
        <table>
            <thead><tr><th>Title</th><th>Due date</th><th>Status</th></tr></thead>
            <tbody>
            @foreach($activeBorrowings as $b)
                <tr>
                    <td>
                        <div style="font-weight:600;">{{ $b->bookCopy->book->title }}</div>
                        <div class="book-meta mono">{{ $b->bookCopy->barcode }}</div>
                    </td>
                    <td class="mono">{{ $b->due_at->format('d M Y') }}</td>
                    <td>
                        @if($b->isOverdue())
                            <span class="badge overdue">{{ $b->daysOverdue() }} day(s) overdue</span>
                        @else
                            <span class="badge available">{{ now()->diffInDays($b->due_at, false) }} days left</span>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>

<div class="grid grid-2" style="margin-top:16px; align-items:start;">
    <div class="card">
        <span class="card-tab">Reservation queue</span>
        @if($reservations->isEmpty())
            <p class="help-text">No active reservations.</p>
        @else
            @foreach($reservations as $r)
                <div class="flex-between" style="padding:8px 0; border-bottom:1px solid var(--card-line);">
                    <div>
                        <div style="font-weight:600;">{{ $r->book->title }}</div>
                        <div class="book-meta">Reserved {{ $r->reserved_at->diffForHumans() }}</div>
                    </div>
                    <span class="badge {{ $r->status === 'ready' ? 'available' : 'reserved' }}">{{ $r->status === 'ready' ? 'Ready for pickup' : 'In queue' }}</span>
                </div>
            @endforeach
        @endif
    </div>

    <div class="card">
        <span class="card-tab">Reading room</span>
        @if($upcomingRoomBookings->isEmpty())
            <p class="help-text">No upcoming seat bookings.</p>
            <a href="{{ route('reading-rooms.index') }}" class="btn btn-outline btn-sm" style="margin-top:8px;">Book a seat</a>
        @else
            @foreach($upcomingRoomBookings as $rb)
                <div style="padding:8px 0; border-bottom:1px solid var(--card-line);">
                    <div style="font-weight:600;">{{ $rb->readingRoom->name }} — Seat {{ $rb->seat_number }}</div>
                    <div class="book-meta mono">{{ $rb->booking_date->format('d M') }}, {{ $rb->start_time }}–{{ $rb->end_time }}</div>
                </div>
            @endforeach
        @endif
    </div>
</div>
@endsection
