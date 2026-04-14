<?php

namespace App\Http\Controllers;


use App\Mail\LeaveStatusMail;
use App\Models\LeaveRequest;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use App\Services\SendWhatsAppMessageService;
use Illuminate\Http\Request;
use Laravel\SerializableClosure\Exceptions\InvalidSignatureException;


class AdminController extends Controller
{
    public function approve(Request $request, $id)
    {
        try {
            if (! $request->hasValidSignature()) {
                throw new InvalidSignatureException();
            }

            $leave = LeaveRequest::findOrFail($id);

            // Check if leave has already been approved/rejected
            if ($leave->status != 0) {
                return view('pages.leave-response', [
                    'message' => 'This leave request has already been processed.',
                    'status' => 'warning'
                ]);
            }

            $leave->status = 1; // approved
            $leave->approved_by = $request->query('admin_name') ?? config('ADMIN_NAME');
            $leave->save();

            // notify employee via whatsapp and email
            Mail::to($leave->user->email)->send(new LeaveStatusMail($leave,'employee'));

            // Dispatch WhatsApp job
            $start = Carbon::parse($leave->leave_start_date)->format('d M Y');
            $end = Carbon::parse($leave->leave_end_date)->format('d M Y');

            if ($leave->leave_type === "Half Day" && $leave->start_time && $leave->end_time) {
                    $start_time = \Carbon\Carbon::parse($leave->start_time)->format('h:i A');
                    $end_time = \Carbon\Carbon::parse($leave->end_time)->format('h:i A');
            } else {
                    $start_time = '';
                    $end_time = '';
            }
            //$userPhone = '91' . ltrim($leave->user->number, '0');
            $message = "Hello {$leave->user->name},\n\n"
                . "This is to inform you that your leave request\n"
                . "Leave Type: {$leave->leave_type}\n"
                . "from $start $start_time to $end $end_time\n\n"
                . "has been  *" . ($leave->status == 1 ? '✅ APPROVED' : '❌ REJECTED') . "*.\n\n"
                . "Approved By: {$leave->approved_by}\n\n"
                . "Thank you.";
            $service = new SendWhatsAppMessageService();
            $service->send($leave->user->number, $message);

            $admins = \App\Models\User::where('is_admin', 1)->get();
            //$service = new SendWhatsAppMessageService();
            foreach ($admins as $admin) {
                //$adminPhone = '91' . ltrim($admin->number, '0');
                $admin_message = "Hello Admin,\n\n"
                . "This is to inform you that leave request of\n"
                . "Employee: {$leave->user->name}\n"
                . "Leave Type: {$leave->leave_type}\n"
                . "from $start $start_time to $end $end_time\n\n"
                . "has been  *" . ($leave->status == 1 ? '✅ APPROVED' : '❌ REJECTED') . "*.\n\n"
                . "Approved By: {$leave->approved_by}\n\n"
                . "Thank you.";

                Mail::to($admin->email)->send(new LeaveStatusMail($leave, 'admin'));
                $service->send($admin->number, $admin_message);
            }

            return view('pages.leave-response', [
                'message' => 'Leave of Employee: ' . $leave->user->name . ' Leave Type: '. $leave->leave_type .' ,from ' . $start.' '. $start_time.' to ' . $end .' '. $end_time.' has been ✅ approved successfully!',
                'status' => 'success'
            ]);
        } catch (InvalidSignatureException $e) {
            return view('pages.leave-response', [
                'message' => 'Invalid or expired link.',
                'status' => 'error'
            ]);
        } catch (\Exception $er) {
            return view('pages.leave-response', [
                'message' => 'Something went wrong.',
                'status' => 'error'
            ]);
        }
        // // Verify signed URL
        // if (! $request->hasValidSignature()) {
        //     return view('pages.leave-response', [
        //         'message' => 'Invalid or expired link.',
        //         'status' => 'error'
        //     ]);
        // }

        // $leave = LeaveRequest::findOrFail($id);
        // // Check if leave has already been approved/rejected
        // if ($leave->status != 0) {
        //     return view('pages.leave-response', [
        //         'message' => 'This leave request has already been processed.',
        //         'status' => 'warning'
        //     ]);
        // }

        // $leave->status = 1; // approved
        // $leave->approved_by = $request->query('admin_name') ?? env('ADMIN_NAME');
        // $leave->save();

        // // notify employee via whatsapp and email
        // Mail::to($leave->user->email)->send(new LeaveStatusMail($leave));
        // // Dispatch WhatsApp job
        // $start = Carbon::parse($leave->leave_start_date)->format('d M Y');
        // $end = Carbon::parse($leave->leave_end_date)->format('d M Y');

        // $message = "Hello {$leave->user->name},\n\n"
        //     . "This is to inform you that your leave request\n"
        //     . "from $start to $end\n\n"
        //     . "has been *" . ($leave->status == 1 ? 'APPROVED' : 'REJECTED') . "*.\n\n"
        //     . "Approved By: {$leave->approved_by}\n\n"
        //     . "Thank you.";
        // SendWhatsAppMessageJob::dispatch($leave->user->number, $message);

        // return view('pages.leave-response', [
        //     'message' => 'Leave Approved Successfully!',
        //     'status' => 'success'
        // ]);
    }

    public function reject(Request $request, $id)
    {
        try {
            if (! $request->hasValidSignature()) {
                throw new InvalidSignatureException();
            }
            $leave = LeaveRequest::findOrFail($id);

            // Check if leave has already been approved/rejected
            if ($leave->status != 0) {
                return view('pages.leave-response', [
                    'message' => 'This leave request has already been processed.',
                    'status' => 'warning'
                ]);
            }

            $leave->status = 2; // rejected
            $leave->approved_by = $request->query('admin_name') ?? env('ADMIN_NAME');
            $leave->save();

            // notify employee via whatsapp and email
            Mail::to($leave->user->email)->send(new LeaveStatusMail($leave, 'employee'));
            // Dispatch WhatsApp job
            $start = Carbon::parse($leave->leave_start_date)->format('d M Y');
            $end = Carbon::parse($leave->leave_end_date)->format('d M Y');

            $message = "Hello {$leave->user->name},\n\n"
                . "This is to inform you that your leave request\n"
                . "from $start to $end\n\n"
                . "has been ❌ *" . ($leave->status == 2 ? 'REJECTED' : 'APPROVED') . "*.\n\n"
                . "Rejected By: {$leave->approved_by}\n\n"
                . "Kindly contact the office for further details.\n\n"
                . "Thank you.";
            $service = new SendWhatsAppMessageService();
            $service->send($leave->user->number, $message);

            //notify all admins
            // $admins = [
            //     ['email' => env('ADMIN_EMAIL'), 'admin_name' => env('ADMIN_NAME'), 'phone' => env('ADMIN_MOBILE')],
            //     ['email' => env('ADMIN_EMAIL_2'), 'admin_name' => env('ADMIN_NAME_2'), 'phone' => env('ADMIN_MOBILE_2')],
            // ];
            $admins = \App\Models\User::where('is_admin', 1)->get();
            //$service = new SendWhatsAppMessageService();
            foreach ($admins as $admin) {
                $admin_message = "Hello Admin,\n\n"
                    . "This is to inform you that {$leave->user->name} leave request\n"
                    . "from $start to $end\n\n"
                    . "has been ❌ *" . ($leave->status == 2 ? 'REJECTED' : 'APPROVED') . "*.\n\n"
                    . "Rejected By: {$leave->approved_by}\n\n"
                    . "Thank you.";

                Mail::to($admin->email)->send(new LeaveStatusMail($leave, 'admin'));
                $service->send($admin->number, $admin_message);
            }


            return view('pages.leave-response', [
                'message' => 'Leave of Employee: ' . $leave->user->name . ' ,from ' . $start . ' to ' . $end . ' has been ❌ rejected successfully!',
                'status' => 'success'
            ]);
        } catch (InvalidSignatureException $e) {
            return view('pages.leave-response', [
                'message' => 'Invalid or expired link.',
                'status' => 'error'
            ]);
        } catch (\Exception $er) {
            return view('pages.leave-response', [
                'message' => 'Something went wrong.',
                'status' => 'error'
            ]);
        }
        // if (! $request->hasValidSignature()) {
        //     return view('pages.leave-response', [
        //         'message' => 'Invalid or expired link.',
        //         'status' => 'error'
        //     ]);
        // }
        // $leave = LeaveRequest::findOrFail($id);

        // // Check if leave has already been approved/rejected
        // if ($leave->status != 0) {
        //     return view('pages.leave-response', [
        //         'message' => 'This leave request has already been processed.',
        //         'status' => 'warning'
        //     ]);
        // }

        // $leave->status = 2; // rejected
        // $leave->approved_by = $request->query('admin_name') ?? env('ADMIN_NAME');
        // $leave->save();

        // // notify employee via whatsapp and email
        // Mail::to($leave->user->email)->send(new LeaveStatusMail($leave));
        // // Dispatch WhatsApp job
        // $start = Carbon::parse($leave->leave_start_date)->format('d M Y');
        // $end = Carbon::parse($leave->leave_end_date)->format('d M Y');

        // $message = "Hello {$leave->user->name},\n\n"
        //     . "This is to inform you that your leave request\n"
        //     . "from $start to $end\n\n"
        //     . "has been *" . ($leave->status == 2 ? 'REJECTED' : 'APPROVED') . "*.\n\n"
        //     . "Rejected By: {$leave->approved_by}\n\n"
        //     . "Thank you.";
        // SendWhatsAppMessageJob::dispatch($leave->user->number, $message);

        // return view('pages.leave-response', [
        //     'message' => 'Leave Rejected Successfully!',
        //     'status' => 'success'
        // ]);
    }
}
