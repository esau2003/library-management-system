<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join the Library · The Reading Room</title>
    <link rel="stylesheet" href="{{ asset('css/library.css') }}">
</head>
<body>
    <div class="auth-wrap">
        <div class="auth-card" style="max-width:460px;">
            <div class="auth-seal"><div class="stamp small">New<br>Member</div></div>
            <h1>Create your membership</h1>
            <p class="auth-sub">You'll get a member code and a year of borrowing privileges.</p>

            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error){{ $error }}@if(!$loop->last)<br>@endif @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="grid grid-2">
                    <div class="field">
                        <label for="name">Full name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                    </div>
                    <div class="field">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    </div>
                </div>
                <div class="grid grid-2">
                    <div class="field">
                        <label for="student_id">Student / staff ID</label>
                        <input type="text" id="student_id" name="student_id" value="{{ old('student_id') }}">
                    </div>
                    <div class="field">
                        <label for="faculty">Faculty / department</label>
                        <input type="text" id="faculty" name="faculty" value="{{ old('faculty') }}">
                    </div>
                </div>
                <div class="field">
                    <label for="phone">Phone number</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}">
                </div>
                <div class="grid grid-2">
                    <div class="field">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <div class="field">
                        <label for="password_confirmation">Confirm password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required>
                    </div>
                </div>
                <button class="btn btn-primary btn-block" type="submit">Create membership</button>
            </form>

            <div class="auth-foot">
                Already a member? <a href="{{ route('login') }}" style="color:var(--stamp); font-weight:600;">Sign in</a>
            </div>
        </div>
    </div>
</body>
</html>
