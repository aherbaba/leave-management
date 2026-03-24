<?php

namespace App\Http\Controllers;

use App\Jobs\SendWhatsAppMessageJob;
use App\Models\LeaveRequest;
use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function approve(Request $request, $id)
    {
        // Verify signed URL
        if (! $request->hasValidSignature()) {
            abort(401, 'Invalid or expired link.');
        }

        $leave = LeaveRequest::findOrFail($id);

        $leave->status = 1; // approved
        $leave->approved_by = env('ADMIN_NAME');
        $leave->save();

        // // notify employee via job or email
        // // Mail::to(env('ADMIN_EMAIL'))->queue(new LeaveRequestMail($leave));
        // // NotifyEmployeeJob::dispatch($leave);
       
        return "Leave Approved Successfully!";
    }

    public function reject($id)
    {
        $leave = LeaveRequest::findOrFail($id);
        $leave->status = 2; // rejected
        $leave->save();

        // NotifyEmployeeJob::dispatch($leave);

        return "Leave Rejected Successfully!";
    }
}
