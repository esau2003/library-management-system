@extends('layouts.app')
@section('eyebrow', 'E-Library')
@section('title', 'Upload a digital resource')

@section('content')
<div class="card" style="max-width:520px;">
    <form method="POST" action="{{ route('eresources.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="field">
            <label>Title</label>
            <input type="text" name="title" required>
        </div>
        <div class="grid grid-2">
            <div class="field">
                <label>Type</label>
                <select name="type" required>
                    <option value="ebook">E-book</option>
                    <option value="journal">Journal</option>
                    <option value="past_paper">Past paper</option>
                    <option value="thesis">Thesis</option>
                </select>
            </div>
            <div class="field">
                <label>Category</label>
                <select name="category_id">
                    <option value="">— none —</option>
                    @foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                </select>
            </div>
        </div>
        <div class="field">
            <label>Access level</label>
            <select name="access_level" required>
                <option value="all">Everyone</option>
                <option value="members_only">Members only</option>
                <option value="faculty_only">Faculty only</option>
                <option value="staff_only">Library staff only</option>
            </select>
        </div>
        <div class="field">
            <label>PDF file (max 20MB)</label>
            <input type="file" name="file" accept="application/pdf" required>
        </div>
        <button class="btn btn-primary" type="submit">Upload</button>
        <a href="{{ route('eresources.index') }}" class="btn btn-ghost">Cancel</a>
    </form>
</div>
@endsection
