<?php

namespace App\Http\Controllers;

use App\Jobs\SendWhatsAppMessageJob;
use App\Mail\LeaveRequestMail;
use Illuminate\Http\Request;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Services\SendWhatsAppMessageService;
use Carbon\Carbon;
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


            // ---- SEND WHATSAPP TO ADMINS ----
            $admins = [
                ['email' => env('ADMIN_EMAIL'), 'admin_name' => env('ADMIN_NAME'), 'phone' => env('ADMIN_MOBILE')],
                ['email' => env('ADMIN_EMAIL_2'), 'admin_name' => env('ADMIN_NAME_2'), 'phone' => env('ADMIN_MOBILE_2')],
            ];
            //Mail to Admin
            foreach ($admins as $admin) {
                Mail::to($admin['email'])->send(
                    new LeaveRequestMail($leave, $admin['admin_name'])
                );
            }
            //WhatsApp
            foreach ($admins as $admin) {
                $approveUrl = URL::temporarySignedRoute(
                    'leave.approve',
                    now()->addYears(10),
                    [
                        'id' => $leave->id, //the one who requests leave
                        'admin_name' => $admin['admin_name'],
                    ]
                );

                $rejectUrl = URL::temporarySignedRoute(
                    'leave.reject',
                    now()->addYears(10),
                    [
                        'id' => $leave->id,//the one who requests leave
                        'admin_name' => $admin['admin_name'],

                    ]
                );
                // $approveUrlEncoded = urlencode($approveUrl);
                // $rejectUrlEncoded = urlencode($rejectUrl);
                $start = Carbon::parse($leave->leave_start_date)->format('d M Y');
                $end = Carbon::parse($leave->leave_end_date)->format('d M Y');
                // $message = "New Leave Request from \n {$leave->user->name} - ({$leave->user->email})\n\n"
                //     . "Leave: {$start} to {$end}\n\n"
                //     . "Reason: {$leave->reason}\n\n\n"
                //     . "Approve: $approveUrl\n\nReject: $rejectUrl";
                $message = "*⚠️New Leave Request*\n\n"
                    . "*Employee:* {$leave->user->name}\n"
                    . "*Email:* {$leave->user->email}\n\n"
                    . "*Leave Duration:*\n"
                    . "From: {$start}\n"
                    . "To: {$end}\n\n"
                    . "*Reason:*\n"
                    . "{$leave->reason}\n\n"
                    . "--------------------------\n"
                    . "*✅ Approve:* \n{$approveUrl}\n\n"
                    . "*❌ Reject:* \n{$rejectUrl}";


                // Dispatch WhatsApp job
                //SendWhatsAppMessageJob::dispatch($admin['phone'], $message);
                $service = new SendWhatsAppMessageService();
                $service->send($admin['phone'], $message);
            }
            return response()->json([
                'message' => 'Leave application submitted successfully.'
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
    public function show(Request $request)
    {
        $query = LeaveRequest::orderBy('created_at', 'desc');

        if (!auth()->user()->is_admin) {
            $query->where('user_id', Auth::id());
        }

        $leaves = $query->paginate(50);

        // $leaves = LeaveRequest::orderBy('created_at', 'desc')
        //     ->where('user_id', auth::id())
        //     ->paginate(10);

        return view('pages.leave-report', compact('leaves'));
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
