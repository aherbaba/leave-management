<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    { 
        // $d = Crypt::decryptString("");
        // dd($d);
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    // OTP verification and missed call verification done here....
    public function store(Request $request): RedirectResponse
    {
        // Validate input
        $request->validate([
            'username' => 'required', // or 'required' if using mobile number
            // 'otp' => 'required|digits:6',
        ]);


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

            // $user->otp = null;
            // $user->expires_at = null;
            // $user->save();
            $user->update([
                'otp' => null,
                'expires_at' => null
            ]);
        }
         // Missed Call Login
        if ($request->auth_type === 'missed_call') {
            $request->validate([
                'token' => 'required',
            ]);

            try {
                // Validation API
                $response = Http::post('https://calleasy.in/api/validate-token', [
                    'token' => $request->token
                ]);


                if (!$response->successful()) {
                    return back()->withErrors([
                        'username' => 'Token validation failed'
                    ]);
                }

                $data = $response->json();
                // check if phone number (from token) === $request->username and verified (flag/ usage_status) === true
                if (
                    !$data ||
                    !isset($data['status']) ||
                    !$data['status'] ||
                    !isset($data['data']['verified']) ||
                    !$data['data']['verified']
                ) {
                    return back()->withErrors([
                        'username' => 'Invalid or expired token'
                    ]);
                }

                if ($data['data']['phone'] !== $request->username) {
                    return back()->withErrors([
                        'username' => 'Phone mismatch in token'
                    ]);
                }
            } catch (\Exception $e) {
                return back()->withErrors([
                    'username' => 'Missed Call verification service unavailable!'
                ]);
            }
            
        }

        $user = User::where('number', $request->username)->first();
        if (!$user) {
            return back()->withErrors([
                'username' => 'Not Found!.'
            ])->withInput();
        }
        
        Auth::login($user);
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
