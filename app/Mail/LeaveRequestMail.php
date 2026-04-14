<?php

namespace App\Mail;

use App\Models\LeaveRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class LeaveRequestMail extends Mailable
{
    use Queueable, SerializesModels;
    public LeaveRequest $leave;
    public string $approveUrl;
    public string $rejectUrl;

    /**
     * Create a new message instance.
     */
    public function __construct(LeaveRequest $leave, string $adminName)
    {
        $this->leave = $leave;

        // Generate signed URLs valid for 60 minutes with admin_name
        $this->approveUrl = URL::temporarySignedRoute(
            'leave.approve',
            now()->addYears(10),
            [
                'id' => $leave->id,//the one who requests leave
                'admin_name' => $adminName,
            ]
        );

        $this->rejectUrl = URL::temporarySignedRoute(
            'leave.reject',
            now()->addYears(10),
            [
                'id' => $leave->id,//the one who requests leave
                'admin_name' => $adminName,
                
            ]
        );
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
       
        return new Envelope(
            subject: "New {$this->leave->leave_type} Leave Request Received from {$this->leave->user->name}, "
            . dMY($this->leave->leave_start_date)
            . " to "
            . dMY($this->leave->leave_end_date),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.leave_request',
            with: [
                'leave' => $this->leave,
                'approveUrl' => $this->approveUrl,
                'rejectUrl' => $this->rejectUrl,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
