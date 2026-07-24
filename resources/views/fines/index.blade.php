@extends('layouts.app')
@section('eyebrow', 'Circulation Desk')
@section('title', 'Fines')

@section('content')
<div class="stat" style="max-width:260px; margin-bottom:16px;">
    <div class="label">Total outstanding</div>
    <div class="value">UGX {{ number_format($totalOutstanding) }}</div>
</div>

<div class="pill-tabs">
    <a href="{{ route('fines.index') }}" class="pill-tab {{ !request('status') ? 'active' : '' }}">All</a>
    <a href="{{ route('fines.index', ['status' => 'unpaid']) }}" class="pill-tab {{ request('status') === 'unpaid' ? 'active' : '' }}">Unpaid</a>
    <a href="{{ route('fines.index', ['status' => 'paid']) }}" class="pill-tab {{ request('status') === 'paid' ? 'active' : '' }}">Paid</a>
</div>

<div class="card">
    <table>
        <thead><tr><th>Member</th><th>Title</th><th>Reason</th><th>Amount</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($fines as $fine)
            <tr>
                <td>{{ $fine->user->name }}</td>
                <td>{{ $fine->borrowing->bookCopy->book->title ?? '—' }}</td>
                <td>{{ $fine->reason }}</td>
                <td class="mono">UGX {{ number_format($fine->amount) }}</td>
                <td>
                    @if($fine->paid)
                        <span class="badge available">Paid</span>
                    @else
                        <span class="badge overdue">Unpaid</span>
                    @endif
                </td>
                <td>
                    @if(!$fine->paid)
                    <form method="POST" action="{{ route('fines.mark-paid', $fine) }}">
                        @csrf
                        <button class="btn btn-outline btn-sm" type="submit">Mark paid</button>
                    </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6"><div class="empty-state">No fines recorded.</div></td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="pagination">{{ $fines->links() }}</div>
@endsection
