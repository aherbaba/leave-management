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
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;




class LeaveFormController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //$encrypted = Crypt::encryptString("Dare To Leap");
        // $en = Crypt::encrypt([
        //     'data' => "hello World",
        //     'no'   => 1234567890
        // ]);
        
        // $de = Crypt::decryptString("eyJpdiI6ImxkaE12QnlEVVJqejRBeDVLTkdNbEE9PSIsInZhbHVlIjoiZUdrZ0F6cDBuKzNGTXFnUmk5Y2lsOGFQcG9zN1M5cGZPRmJaQUt0bGFaL0Zxb0lLME1QL0VKN3Ftd2JWYzNmMmhUUnBGNzREaUhBak1qazY4Y2FqMm9VVzNzYmRBNHpIWElrT0g4WCtmbmRTZ2xvanVIWnNoRVhJQkNDQ3ZQdGY4WlBiWk5hWld3NTJ1OFBtLzd5SEFBPT0iLCJtYWMiOiJiYWYzZjFlYjU0YzM4ZjM5ZWYzNjZmYzMzMzFmZDk2NWY2YzlmMzg0NmNiZWU2Mjc3Zjk5MmUwZjUyNjY0OWY5IiwidGFnIjoiIn0=");
        // dd($de);
        // $dcrypted = Crypt::decryptString($encrypted);
        // dd($encrypted, $dcrypted);

        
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
            'leave_type' => 'required|in:Half Day,Full Day',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'message' => 'required|string',

            //only half day is selected
            'start_time' => 'required_if:leave_type,Half Day|nullable|date_format:H:i',
            'end_time' => 'required_if:leave_type,Half Day|nullable|date_format:H:i|after:start_time',
        ]);

        try {
            if ($validated['leave_type'] === 'Full Day') {
                $validated['start_time'] = null;
                $validated['end_time'] = null;
            }
            //  Store data
            $leave = LeaveRequest::create([
                'user_id' => Auth::id(),
                'leave_type' => $validated['leave_type'],

                'leave_start_date' => $validated['start_date'],
                'leave_end_date' => $validated['end_date'],

                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],

                'reason' => $validated['message'],
            ]);
            //  Load relationship BEFORE using it anywhere
            $leave->load('user');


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
            $service = new SendWhatsAppMessageService();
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
                        'id' => $leave->id, //the one who requests leave
                        'admin_name' => $admin['admin_name'],

                    ]
                );
                // $approveUrlEncoded = urlencode($approveUrl);
                // $rejectUrlEncoded = urlencode($rejectUrl);
                $start = Carbon::parse($leave->leave_start_date)->format('d M Y');
                $end = Carbon::parse($leave->leave_end_date)->format('d M Y');

                if ($leave->leave_type === "Half Day" && $leave->start_time && $leave->end_time) {
                    $start_time = \Carbon\Carbon::parse($leave->start_time)->format('h:i A');
                    $end_time = \Carbon\Carbon::parse($leave->end_time)->format('h:i A');
                } else {
                    $start_time = '';
                    $end_time = '';
                }
                
                $message = "*⚠️New Leave Request*\n\n"
                    . "*Employee:* {$leave->user->name}\n"
                    . "*Email:* {$leave->user->email}\n\n"
                    . "Leave Type: {$leave->leave_type}\n"
                    . "*Leave Duration:*\n"
                    . "From: {$start}  {$start_time}\n"
                    . "To: {$end}  {$end_time}\n\n"
                    . "*Reason:*\n"
                    . "{$leave->reason}\n\n"
                    . "--------------------------\n"
                    . "*✅ Approve:* \n{$approveUrl}\n\n"
                    . "*❌ Reject:* \n{$rejectUrl}";


                // Dispatch WhatsApp job
                //SendWhatsAppMessageJob::dispatch($admin['phone'], $message);

                $service->send($admin['phone'], $message);
                Log::info("Sending message: " . $admin['phone']);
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
        //$query = LeaveRequest::orderBy('created_at', 'desc');
        $query = LeaveRequest::with('user')->orderBy('created_at', 'desc');

        // Restrict non-admin users
        if (!auth()->user()->is_admin) {
            $query->where('user_id', auth()->id());
        }

        // Filter: User
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter: From Date
        if ($request->filled('start_date')) {
            $query->whereDate('leave_start_date', '>=', $request->start_date);
        }

        // Filter: To Date
        if ($request->filled('end_date')) {
            $query->whereDate('leave_end_date', '<=', $request->end_date);
        }

        // Filter: Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter: Requested Date
        if ($request->filled('created_at')) {
            $query->whereDate('created_at', $request->created_at);
        }

        // Filter: Leave Type
        if ($request->filled('leave_type')) {
            $query->where('leave_type', $request->leave_type);
        }

        $leaves = $query->paginate(50);

        // Approved By filter
        if ($request->filled('approved_by')) {
            $query->where('approved_by', 'like', '%' . $request->approved_by . '%');
        }

        // $leaves = LeaveRequest::orderBy('created_at', 'desc')
        //     ->where('user_id', auth::id())
        //     ->paginate(10);
        // Search (reason + user name)
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('reason', 'like', "%$search%")
                    ->orWhereHas('user', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%$search%");
                    });
            });
        }

        // Pagination with filters preserved
        $leaves = $query->paginate(50)->withQueryString();

        // Needed for user dropdown
        $users = \App\Models\User::where('is_admin', 0)->get();
        // If NOT admin → show only logged-in user
        if (!auth()->user()->is_admin) {
            $users = User::where('is_admin', 0)
                ->where('id', auth()->id())
                ->get();
        }

        return view('pages.leave-report', compact('leaves', 'users'));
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
