<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Jobs\SendWhatsAppMessageJob;
use App\Models\User;
use App\Services\SendWhatsAppMessageService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;


class OtpController extends Controller
{
    //Generate OTP and send Message / Mail
    public function sendOtp(Request $request)
    {
        // Validate input
        $request->validate([
            'username' => 'required', // for testing via email
        ]);
        // Find the user by phone number
        $user = User::where('number', $request->username)->first();
        if (!$user) {
            return response()->json([
                'message' => 'No user found with this phone number.'
            ], 404);
        }

        // Generate a 6-digit OTP
        $otp = random_int(100000, 999999);
        // OTP Attempts Stored in Session
        session([
            'otp' => $otp,
            'otp_attempts' => 0,
            'otp_phone' => $request->username,
            'otp_expires_at' => Carbon::now()->addMinute(5),
        ]);
        // Set OTP and expiration (5 minutes)
        $user->otp = $otp;
        $user->expires_at = Carbon::now()->addMinutes(5);
        $user->save();

        // Send OTP via email
        Mail::to($user->email)->send(new \App\Mail\OtpMail($otp));

        // Send OTP via WhatsApp (queue job)
        $message = "Your OTP login into your leave application is: $otp\n"
        . "This OTP is valid for 5 minutes.\n";
        $service = new SendWhatsAppMessageService();
        $service->send($user->number, $message);
        //dispatch(new SendWhatsAppMessageJob($user->number, $message));
        return response()->json([
            'message' => 'OTP sent successfully to: ' . $user->number .' & '. $user->email
        ],201);
    }
}
