<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in · The Reading Room</title>
    <link rel="stylesheet" href="{{ asset('css/library.css') }}">
</head>
<body>
    <div class="auth-wrap">
        <div class="auth-card">
            <div class="auth-seal"><div class="stamp">Library<br>Access</div></div>
            <h1>The Reading Room</h1>
            <p class="auth-sub">Sign in to browse the catalogue, manage loans, and reserve a seat.</p>

            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error){{ $error }}@if(!$loop->last)<br>@endif @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="field">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button class="btn btn-primary btn-block" type="submit">Sign in</button>
            </form>

            <div class="auth-foot">
                New to the library? <a href="{{ route('register') }}" style="color:var(--stamp); font-weight:600;">Create a membership</a>
            </div>
            <div class="auth-foot" style="margin-top:6px; font-family:var(--font-mono); font-size:11px;">
                Demo: admin@library.test / password
            </div>
        </div>
    </div>
</body>
</html>
