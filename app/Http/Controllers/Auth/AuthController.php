<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Those credentials do not match our records.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        if (Auth::user()->is_suspended) {
            Auth::logout();
            return back()->withErrors(['email' => 'Your library membership is currently suspended. Please see a librarian.']);
        }

        ActivityLog::record(Auth::id(), 'auth.login', Auth::user()->name . ' signed in.');

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users'],
            'student_id' => ['nullable', 'string', 'max:50'],
            'faculty' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'student_id' => $validated['student_id'] ?? null,
            'faculty' => $validated['faculty'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'member',
            'member_code' => 'LIB-' . now()->year . '-' . str_pad((string) (User::count() + 1), 5, '0', STR_PAD_LEFT),
            'membership_expires_at' => now()->addYear(),
        ]);

        Auth::login($user);
        ActivityLog::record($user->id, 'auth.register', $user->name . ' joined the library.');

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        ActivityLog::record(Auth::id(), 'auth.logout', Auth::user()->name . ' signed out.');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
