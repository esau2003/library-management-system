@extends('layouts.app')
@section('eyebrow', 'Circulation Desk')
@section('title', 'Loans & Returns')

@section('content')
<div class="flex-between" style="margin-bottom:16px;">
    <div class="pill-tabs">
        <a href="{{ route('borrowings.index') }}" class="pill-tab {{ !request('status') ? 'active' : '' }}">All</a>
        <a href="{{ route('borrowings.index', ['status' => 'active']) }}" class="pill-tab {{ request('status') === 'active' ? 'active' : '' }}">Active</a>
        <a href="{{ route('borrowings.index', ['status' => 'overdue']) }}" class="pill-tab {{ request('status') === 'overdue' ? 'active' : '' }}">Overdue</a>
        <a href="{{ route('borrowings.index', ['status' => 'returned']) }}" class="pill-tab {{ request('status') === 'returned' ? 'active' : '' }}">Returned</a>
    </div>
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary btn-sm">+ Issue a book</a>
</div>

<div class="card">
    <table>
        <thead><tr><th>Member</th><th>Title</th><th>Borrowed</th><th>Due</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($borrowings as $b)
            <tr>
                <td>{{ $b->user->name }}<div class="book-meta mono">{{ $b->user->member_code }}</div></td>
                <td>{{ $b->bookCopy->book->title }}<div class="book-meta mono">{{ $b->bookCopy->barcode }}</div></td>
                <td class="mono">{{ $b->borrowed_at->format('d M Y') }}</td>
                <td class="mono">{{ $b->due_at->format('d M Y') }}</td>
                <td>
                    @if($b->returned_at)
                        <span class="badge available">Returned</span>
                    @elseif($b->isOverdue())
                        <span class="badge overdue">{{ $b->daysOverdue() }}d overdue</span>
                    @else
                        <span class="badge borrowed">On loan</span>
                    @endif
                </td>
                <td>
                    @if(!$b->returned_at)
                        <div style="display:flex; gap:6px;">
                            <form method="POST" action="{{ route('borrowings.return', $b) }}">
                                @csrf
                                <button class="btn btn-outline btn-sm" type="submit">Return</button>
                            </form>
                            <form method="POST" action="{{ route('borrowings.renew', $b) }}">
                                @csrf
                                <button class="btn btn-ghost btn-sm" type="submit">Renew</button>
                            </form>
                        </div>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6"><div class="empty-state">No loans match this filter.</div></td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="pagination">{{ $borrowings->links() }}</div>
@endsection
