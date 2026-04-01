<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminTwoFactorController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('admin_two_factor_user_id')) {
            return redirect()->route('login');
        }

        return view('auth.admin-two-factor');
    }

    public function verify(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = User::query()->find($request->session()->get('admin_two_factor_user_id'));

        if (! $user || ! $user->two_factor_code || ! $user->two_factor_expires_at || $user->two_factor_expires_at->isPast()) {
            return redirect()->route('login')->withErrors([
                'code' => 'The verification code has expired. Please sign in again.',
            ]);
        }

        if (! hash_equals($user->two_factor_code, $validated['code'])) {
            return back()->withErrors([
                'code' => 'The verification code is invalid.',
            ]);
        }

        $request->session()->forget('admin_two_factor_user_id');
        $request->session()->regenerate();

        $user->forceFill([
            'two_factor_code' => null,
            'two_factor_expires_at' => null,
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->save();

        Auth::login($user, (bool) $request->session()->pull('remember_admin_two_factor', false));

        return redirect()->route('admin.dashboard')->with('success', __('shop.flash.login_welcome_admin'));
    }
}
