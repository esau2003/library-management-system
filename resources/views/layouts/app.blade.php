<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') · The Reading Room</title>
    <link rel="stylesheet" href="{{ asset('css/library.css') }}">
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <div class="sidebar-brand">
                <div class="mark">TR</div>
                <div>
                    <div class="title">The Reading Room</div>
                    <div class="sub">Library Systems</div>
                </div>
            </div>

            <div class="nav-section">
                <div class="nav-label">Browse</div>
                <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="nav-plate">◆</span> Dashboard
                </a>
                <a href="{{ route('books.index') }}" class="nav-item {{ request()->routeIs('books.*') ? 'active' : '' }}">
                    <span class="nav-plate">☰</span> Catalogue
                </a>
                <a href="{{ route('eresources.index') }}" class="nav-item {{ request()->routeIs('eresources.*') ? 'active' : '' }}">
                    <span class="nav-plate">⇩</span> Digital Library
                </a>
                <a href="{{ route('reading-rooms.index') }}" class="nav-item {{ request()->routeIs('reading-rooms.*') ? 'active' : '' }}">
                    <span class="nav-plate">▤</span> Reading Rooms
                </a>
                <a href="{{ route('reservations.index') }}" class="nav-item {{ request()->routeIs('reservations.*') ? 'active' : '' }}">
                    <span class="nav-plate">☞</span> Reservations
                </a>
            </div>

            @if(auth()->user()->isStaff())
            <div class="nav-section">
                <div class="nav-label">Circulation Desk</div>
                <a href="{{ route('borrowings.index') }}" class="nav-item {{ request()->routeIs('borrowings.*') ? 'active' : '' }}">
                    <span class="nav-plate">⇄</span> Loans &amp; Returns
                </a>
                <a href="{{ route('fines.index') }}" class="nav-item {{ request()->routeIs('fines.*') ? 'active' : '' }}">
                    <span class="nav-plate">¤</span> Fines
                </a>
                <a href="{{ route('members.index') }}" class="nav-item {{ request()->routeIs('members.*') ? 'active' : '' }}">
                    <span class="nav-plate">☺</span> Members
                </a>
                <a href="{{ route('reports.index') }}" class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <span class="nav-plate">▦</span> Reports
                </a>
            </div>
            @endif

            <div class="sidebar-foot">
                <div class="user-chip" style="margin-bottom:12px;">
                    <div class="avatar">{{ auth()->user()->initials() }}</div>
                    <div>
                        <div class="name">{{ auth()->user()->name }}</div>
                        <div class="role">{{ auth()->user()->role }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-ghost btn-sm btn-block" type="submit" style="justify-content:flex-start; padding-left:0;">↩ Sign out</button>
                </form>
            </div>
        </aside>

        <main class="main">
            <div class="topbar">
                <div>
                    <span class="eyebrow">@yield('eyebrow', 'Library Systems')</span>
                    <h1>@yield('title', 'Dashboard')</h1>
                </div>
                <form method="GET" action="{{ route('books.index') }}" class="search-box" style="width:280px;">
                    <span style="color:var(--muted);">⌕</span>
                    <input type="search" name="q" placeholder="Search the catalogue…">
                </form>
            </div>

            <div class="content">
                @if(session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-error">
                        @foreach($errors->all() as $error)
                            {{ $error }}@if(!$loop->last)<br>@endif
                        @endforeach
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
