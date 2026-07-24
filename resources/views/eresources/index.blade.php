@extends('layouts.app')
@section('eyebrow', 'E-Library')
@section('title', 'Digital Library')

@section('content')
<div class="flex-between" style="margin-bottom:16px;">
    <form method="GET" action="{{ route('eresources.index') }}" class="search-box" style="max-width:320px; background:#fff; border-color:var(--card-line);">
        <span style="color:var(--ink-soft);">⌕</span>
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search digital resources" style="color:var(--ink);">
    </form>
    @if(auth()->user()->isStaff())
        <a href="{{ route('eresources.create') }}" class="btn btn-brass btn-sm">+ Upload resource</a>
    @endif
</div>

<div class="grid grid-3">
    @forelse($resources as $r)
        <div class="card">
            <span class="card-tab">{{ str_replace('_', ' ', ucfirst($r->type)) }}</span>
            <h3 style="font-size:15.5px; margin-bottom:6px;">{{ $r->title }}</h3>
            <p class="book-meta" style="margin-bottom:12px;">{{ $r->category->name ?? 'General' }} · {{ $r->downloads_count }} downloads</p>
            <a href="{{ route('eresources.download', $r) }}" class="btn btn-outline btn-sm btn-block">Download PDF</a>
        </div>
    @empty
        <div class="card empty-state" style="grid-column:1/-1;">
            <div class="stamp small">Empty<br>Shelf</div>
            <p>No digital resources match this view yet.</p>
        </div>
    @endforelse
</div>
<div class="pagination">{{ $resources->links() }}</div>
@endsection
