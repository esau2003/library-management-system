@extends('layouts.app')
@section('eyebrow', 'Holds')
@section('title', 'Reservations')

@section('content')
<div class="card">
    <table>
        <thead>
            <tr>
                @if(auth()->user()->isStaff())<th>Member</th>@endif
                <th>Title</th><th>Reserved</th><th>Status</th><th></th>
            </tr>
        </thead>
        <tbody>
        @forelse($reservations as $r)
            <tr>
                @if(auth()->user()->isStaff())<td>{{ $r->user->name }}</td>@endif
                <td>{{ $r->book->title }}</td>
                <td class="mono">{{ $r->reserved_at->diffForHumans() }}</td>
                <td>
                    @if($r->status === 'ready')
                        <span class="badge available">Ready for pickup</span>
                    @else
                        <span class="badge reserved">In queue</span>
                    @endif
                </td>
                <td>
                    <form method="POST" action="{{ route('reservations.cancel', $r) }}" onsubmit="return confirm('Cancel this reservation?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-ghost btn-sm" type="submit">Cancel</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5"><div class="empty-state"><div class="stamp small">No<br>Holds</div><p>No active reservations.</p></div></td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="pagination">{{ $reservations->links() }}</div>
@endsection
