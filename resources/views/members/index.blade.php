@extends('layouts.app')
@section('eyebrow', 'Circulation Desk')
@section('title', 'Members')

@section('content')
<div class="card" style="margin-bottom:16px;">
    <form method="GET" action="{{ route('members.index') }}" class="search-box" style="max-width:360px; background:#fff; border-color:var(--card-line);">
        <span style="color:var(--ink-soft);">⌕</span>
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search by name, member code, or student ID" style="color:var(--ink);">
    </form>
</div>

<div class="card">
    <table>
        <thead><tr><th>Name</th><th>Member code</th><th>Faculty</th><th>Loans</th><th>Fines</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @foreach($members as $m)
            <tr>
                <td><a href="{{ route('members.show', $m) }}" style="font-weight:600;">{{ $m->name }}</a></td>
                <td class="mono">{{ $m->member_code }}</td>
                <td>{{ $m->faculty ?: '—' }}</td>
                <td>{{ $m->borrowings_count }}</td>
                <td>{{ $m->fines_count }}</td>
                <td>
                    @if($m->is_suspended)
                        <span class="badge suspended">Suspended</span>
                    @else
                        <span class="badge available">Active</span>
                    @endif
                </td>
                <td>
                    <form method="POST" action="{{ route('members.toggle-suspend', $m) }}">
                        @csrf
                        <button class="btn btn-outline btn-sm" type="submit">{{ $m->is_suspended ? 'Reinstate' : 'Suspend' }}</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="pagination">{{ $members->links() }}</div>
@endsection
