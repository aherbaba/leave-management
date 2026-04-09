<p>
    Hello 
    {{ $type == 'admin' ? 'Admin' : $leave->user->name }},
</p>

@if($type == 'employee')
    <p>
        This is to inform you that your <strong>leave request</strong> 
        from <strong>
            {{ \Carbon\Carbon::parse($leave->leave_start_date)->format('j F Y') }} 
            to 
            {{ \Carbon\Carbon::parse($leave->leave_end_date)->format('j F Y') }}
        </strong>
    </p>
@else
    <p>
        This is to inform you that <strong>{{ $leave->user->name }}</strong>'s leave request 
        from <strong>
            {{ \Carbon\Carbon::parse($leave->leave_start_date)->format('j F Y') }} 
            to 
            {{ \Carbon\Carbon::parse($leave->leave_end_date)->format('j F Y') }}
        </strong>
    </p>
@endif

<p>
    has been 
    <strong>
        {!! $leave->status == 1 
            ? '✅ APPROVED' 
            : '❌ REJECTED.<br>Kindly contact the office for further details.' !!}
    </strong>
</p>

<p>
    <strong>
        {{ $leave->status == 1 ? 'Approved' : 'Rejected' }}
    </strong>
    By: <strong>{{ $leave->approved_by }}</strong>
</p>

<p>Thank you.</p>