<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    // Show the login form
    public function showForm()
    {
        return view('auth.login');
    }

    // Handle the login form submission
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $this->ensureIsNotRateLimited($request);

        $credentials = $request->only('email', 'password');
        $remember    = $request->has('remember');
        $user = User::query()->where('email', $request->string('email')->toString())->first();

        if ($user && (! $user->is_active || $user->isBlocked())) {
            RateLimiter::hit($this->throttleKey($request), 60);

            throw ValidationException::withMessages([
                'email' => 'This account is inactive or blocked. Please contact support.',
            ]);
        }

        if (Auth::attempt($credentials, $remember)) {
            RateLimiter::clear($this->throttleKey($request));
            $request->session()->regenerate();

            Auth::user()->forceFill([
                'two_factor_code' => null,
                'two_factor_expires_at' => null,
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
            ])->save();

            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard')->with('success', __('shop.flash.login_welcome_admin'));
            }

            return redirect()->route('home')->with('success', __('shop.flash.login_welcome'));
        }

        RateLimiter::hit($this->throttleKey($request), 60);

        return back()->withErrors([
            'email' => __('auth.failed'),
        ])->withInput($request->only('email'));
    }

    // Handle logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', __('shop.flash.logout'));
    }

    private function ensureIsNotRateLimited(Request $request): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey($request), 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttleKey($request));

        throw ValidationException::withMessages([
            'email' => __('auth.throttle', ['seconds' => $seconds]),
        ]);
    }

    private function throttleKey(Request $request): string
    {
        return Str::lower($request->string('email')->toString()).'|'.$request->ip();
    }
}
