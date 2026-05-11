
<div style="max-width:500px;margin:auto;font-family:Arial, sans-serif;background:#f5f7fb;padding:15px;">
    <div style="background:#fff;border-radius:12px;padding:15px;box-shadow:0 2px 8px rgba(0,0,0,0.05);">

        <!-- Header -->
        <h3 style="margin-bottom:10px; text-align:center;">Leave Request</h3>

        <!-- Employee Info -->
        <div style="margin-bottom:12px;">
            <div style="font-size:12px;color:#777;">Employee</div>
            <div style="font-weight:600;">{{ $leave->user->name }}</div>
        </div>

        <div style="margin-bottom:12px;">
            <div style="font-size:12px;color:#777;">Requested On</div>
            <div>{{ \Carbon\Carbon::parse($leave->created_at)->format('j F Y') }}</div>
        </div>

        <hr style="margin:10px 0;">

        <!-- Leave Details -->
        <div style="font-weight:600;margin-bottom:8px;">Leave Details</div>

        <div style="margin-bottom:10px;">
            <div style="font-size:12px;color:#777;">Leave Type</div>
            <div>{{ $leave->leave_type }}</div>
        </div>

        <div style="margin-bottom:10px;">
            <div style="font-size:12px;color:#777;">From</div>
            <div>
                {{ \Carbon\Carbon::parse($leave->leave_start_date)->format('j F Y') }}
                @if($leave->leave_type === 'Half Day')
                     | {{ \Carbon\Carbon::parse($leave->start_time)->format('h:i A') }}
                @endif
            </div>
        </div>

        <div style="margin-bottom:10px;">
            <div style="font-size:12px;color:#777;">To</div>
            <div>
                {{ \Carbon\Carbon::parse($leave->leave_end_date)->format('j F Y') }}
                @if($leave->leave_type === 'Half Day')
                     | {{ \Carbon\Carbon::parse($leave->end_time)->format('h:i A') }}
                @endif
            </div>
        </div>

        <div style="margin-bottom:10px;">
            <div style="font-size:12px;color:#777;">Reason</div>
            <div>{{ $leave->reason }}</div>
        </div>

        <hr style="margin:15px 0;">

        <!-- Actions -->
        <div style="display:flex;gap:10px;">

            <a href="{{ $approveUrl }}" 
               style="flex:1;text-align:center;padding:10px;background:#28a745;color:#fff;text-decoration:none;border-radius:6px;font-weight:500;">
                ✅ Approve
            </a>

            <a href="{{ $rejectUrl }}" 
               style="flex:1;text-align:center;padding:10px;background:#dc3545;color:#fff;text-decoration:none;border-radius:6px;font-weight:500;">
                ❌ Reject
            </a>

        </div>

    </div>
</div>