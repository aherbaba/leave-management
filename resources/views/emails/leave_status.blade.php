<p>Hello {{ $leave->user->name }},</p>
<p>This is to inform you that your <strong> leave request </strong> from <strong> {{ \Carbon\Carbon::parse($leave->leave_start_date)->format('j F Y') }} to {{ \Carbon\Carbon::parse($leave->leave_end_date)->format('j F Y') }} </strong></p>
<p>has been 
<strong>
     {!! $leave->status == 1 
        ? '✅ APPROVED' 
        : '❌ REJECTED.<br>Kindly contact the office for further details.' !!}
</strong>.
</p>

<p> <strong>
     {!! $leave->status == 1 
        ? 'Approved' 
        : 'Rejected' !!}
</strong> By:<strong> {{ $leave->approved_by }}</strong> </p>

<p>Thank you.</p>