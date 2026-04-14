<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    // OTP verification done here....
    public function store(Request $request): RedirectResponse
    {
        // Validate input
        $request->validate([
            'username' => 'required', // or 'required' if using mobile number
            // 'otp' => 'required|digits:6',
        ]);

        // Initialize attempts in session if not exists
        // $attempts = session('otp_attempts', 0);
        // if ($attempts >= 2) {
        //     return back()->withErrors(['Too many attempts']);
        // }
        if ($request->auth_type === 'otp') {
            $request->validate([
                'otp' => 'required|digits:6',
            ]);

            $user = User::where('number', $request->username) // or ->where('number', $request->username)
                ->where('otp', $request->otp)
                ->where('expires_at', '>', Carbon::now())
                ->first();

            if (!$user) {
                return back()->withErrors([
                    'otp' => 'Invalid or expired OTP.'
                ])->withInput();
            }
            // check expiry
            if (!$user->expires_at || Carbon::now()->gt($user->expires_at)) {
                return back()->withErrors(['OTP expired. Please request a new one.']);
            }

            $user->otp = null;
            $user->expires_at = null;
            $user->save();
        }

        // if ($request->auth_type === 'missed_call') {

            // Optional: you can add extra DB check if needed
            // (already verified via API)

            // Example safeguard:
            // check if recent verified call exists
        // }
        // Find the user with matching OTP and unexpired
        // $user = User::where('number', $request->username) // or ->where('number', $request->username)
        //     ->where('otp', $request->otp)
        //     ->where('expires_at', '>', Carbon::now())
        //     ->first();

        // if (!$user) {
        //     return back()->withErrors([
        //         'otp' => 'Invalid or expired OTP.'
        //     ])->withInput();
        // }
        // check expiry
        // if (!$user->expires_at || Carbon::now()->gt($user->expires_at)) {
        //     return back()->withErrors(['OTP expired. Please request a new one.']);
        // }

        // Check OTP
        // if ($user->otp != $request->otp) {
        //     session(['otp_attempts' => $attempts + 1]);
        //     return back()->withErrors([
        //         'Invalid OTP. Attempts left: ' . (2 - ($attempts + 1))
        //     ]);
        // }
        // OTP is valid → log in the user


        // Missed Call Login
        $user = User::where('number', $request->username)->first();
        if (!$user) {
            return back()->withErrors([
                'username' => 'Not Found!.'
            ])->withInput();
        }
        Auth::login($user);


        // Clear OTP so it can't be reused
        // $user->otp = null;
        // $user->expires_at = null;
        // $user->save();

        // Clear session attempts
        //session()->forget('otp_attempts');
        // $request->authenticate();
        // Regenerate session
        $request->session()->regenerate();
        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
