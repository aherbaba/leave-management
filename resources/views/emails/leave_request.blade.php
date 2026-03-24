
<p><strong>Employee:</strong> {{ $leave->user->name }}</p>
<p><strong>Requested On:</strong> {{ \Carbon\Carbon::parse($leave->created_at)->format('j F Y') }}</p>
<br>
<p><strong>Leave Requested</strong></p>
<br>
<p><strong>From:</strong> {{ \Carbon\Carbon::parse($leave->leave_start_date)->format('j F Y') }}</p>
<p><strong>To:</strong> {{ \Carbon\Carbon::parse($leave->leave_end_date)->format('j F Y') }}</p>
<p><strong>Reason:</strong> {{ $leave->reason }}</p>
<br>
<p>
    <a href="{{ $approveUrl }}" style="padding:10px 20px; background:green; color:#fff; text-decoration:none;">Approve</a>
    <a href="{{ $rejectUrl }}" style="padding:10px 20px; background:red; color:#fff; text-decoration:none;">Reject</a>
</p>