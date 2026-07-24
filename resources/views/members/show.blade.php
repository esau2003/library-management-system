@extends('layouts.app')
@section('eyebrow', 'Member profile')
@section('title', $member->name)

@section('content')
<div class="grid grid-2" style="grid-template-columns:280px 1fr; align-items:start;">
    <div class="card">
        <div style="text-align:center; margin-bottom:14px;">
            <div class="avatar" style="width:64px;height:64px;font-size:20px;margin:0 auto 10px;background:var(--brass);">{{ $member->initials() }}</div>
            <h3 style="font-size:17px;">{{ $member->name }}</h3>
            <p class="book-meta mono">{{ $member->member_code }}</p>
        </div>
        <table style="font-size:12.5px;">
            <tbody>
                <tr><td style="padding:6px 0; color:var(--ink-soft);">Student ID</td><td>{{ $member->student_id ?: '—' }}</td></tr>
                <tr><td style="padding:6px 0; color:var(--ink-soft);">Faculty</td><td>{{ $member->faculty ?: '—' }}</td></tr>
                <tr><td style="padding:6px 0; color:var(--ink-soft);">Email</td><td>{{ $member->email }}</td></tr>
                <tr><td style="padding:6px 0; color:var(--ink-soft);">Phone</td><td>{{ $member->phone ?: '—' }}</td></tr>
                <tr><td style="padding:6px 0; color:var(--ink-soft);">Membership</td><td>{{ $member->membership_expires_at?->format('d M Y') ?? '—' }}</td></tr>
            </tbody>
        </table>
        <hr class="divider">
        <form method="POST" action="{{ route('members.toggle-suspend', $member) }}">
            @csrf
            <button class="btn btn-outline btn-block" type="submit">{{ $member->is_suspended ? 'Reinstate membership' : 'Suspend membership' }}</button>
        </form>
    </div>

    <div>
        <div class="card">
            <span class="card-tab">Loan history</span>
            <table>
                <thead><tr><th>Title</th><th>Borrowed</th><th>Due / Returned</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($member->borrowings as $b)
                    <tr>
                        <td>{{ $b->bookCopy->book->title ?? '—' }}</td>
                        <td class="mono">{{ $b->borrowed_at->format('d M Y') }}</td>
                        <td class="mono">{{ $b->returned_at ? $b->returned_at->format('d M Y') : $b->due_at->format('d M Y') }}</td>
                        <td>
                            @if($b->returned_at)<span class="badge available">Returned</span>
                            @elseif($b->isOverdue())<span class="badge overdue">Overdue</span>
                            @else<span class="badge borrowed">On loan</span>@endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4"><p class="help-text">No loan history.</p></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="card">
            <span class="card-tab">Fines</span>
            @forelse($member->fines as $fine)
                <div class="flex-between" style="padding:8px 0; border-bottom:1px solid var(--card-line);">
                    <div>{{ $fine->reason }}</div>
                    <div>
                        <span class="mono">UGX {{ number_format($fine->amount) }}</span>
                        <span class="badge {{ $fine->paid ? 'available' : 'overdue' }}" style="margin-left:8px;">{{ $fine->paid ? 'Paid' : 'Unpaid' }}</span>
                    </div>
                </div>
            @empty
                <p class="help-text">No fines on record.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
