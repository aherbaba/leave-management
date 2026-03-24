<?php

namespace App\Http\Controllers;

use App\Jobs\SendWhatsAppMessageJob;
use App\Mail\LeaveRequestMail;
use Illuminate\Http\Request;
use App\Models\LeaveRequest;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;



class LeaveFormController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.leave-form');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // Validate request
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'message' => 'required|string',
        ]);

        try {
            //  Store data
            $leave = LeaveRequest::create([
                'user_id' => Auth::id(),
                'leave_start_date' => $validated['start_date'],
                'leave_end_date' => $validated['end_date'],
                'reason' => $validated['message'],
            ]);

            //send mail to admin
            Mail::to(env('ADMIN_EMAIL'))->send(new LeaveRequestMail($leave));
            Mail::to(env('ADMIN_EMAIL_2'))->send(new LeaveRequestMail($leave));
            // ---- SEND WHATSAPP TO ADMINS ----
            $admins = [
                ['email' => env('ADMIN_EMAIL'), 'phone' => env('ADMIN_MOBILE')],
                ['email' => env('ADMIN_EMAIL_2'), 'phone' => env('ADMIN_MOBILE_2')],
            ];

            foreach ($admins as $admin) {
                $approveUrl = URL::temporarySignedRoute(
                    'leave.approve',
                    now()->addMinutes(60),
                    ['id' => $leave->id, 'admin_phone' => $admin['phone']]
                );

                $rejectUrl = URL::temporarySignedRoute(
                    'leave.reject',
                    now()->addMinutes(60),
                    ['id' => $leave->id, 'admin_phone' => $admin['phone']]
                );
                // $approveUrlEncoded = urlencode($approveUrl);
                // $rejectUrlEncoded = urlencode($rejectUrl);
                $message = "New Leave Request from {$leave->user->name} ({$leave->user->email})\n\n"
                    . "Leave: {$leave->leave_start_date} to {$leave->leave_end_date}\n\n"
                    . "Reason: {$leave->reason}\n\n\n"
                    . "Approve: $approveUrl\n\nReject: $rejectUrl";

                // Dispatch WhatsApp job
                SendWhatsAppMessageJob::dispatch($admin['phone'], $message);
            }
            return response()->json([
                'message' => 'Leave Apllication Submitted Successfully.'
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Something went wrong. Please try again.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
