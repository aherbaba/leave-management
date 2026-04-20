<!DOCTYPE html>
<html>

<head>
    <title>Leave Approval</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
        }

        .card {
            border-radius: 16px;
        }

        .label {
            font-size: 13px;
            color: #6c757d;
        }

        .value {
            font-size: 15px;
            font-weight: 500;
        }

        .section {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .section:last-child {
            border-bottom: none;
        }

        .action-bar {
            position: sticky;
            bottom: 0;
            background: #fff;
            padding: 10px;
            border-top: 1px solid #eee;
        }
    </style>
</head>

<body>

    <div class="container py-4">

        <div class="card shadow-sm p-3 mx-auto" style="max-width: 500px;">

            <h5 class="text-center mb-3">Leave Request</h5>

            <!-- Employee -->
            <div class="section">
                <div class="label">Employee</div>
                <div class="value">{{ $leave->user->name }}</div>
            </div>

            <!-- Type -->
            <div class="section">
                <div class="label">Leave Type</div>
                <div class="value">{{ $leave->leave_type }}</div>
            </div>

            <!-- From -->
            <div class="section">
                <div class="label">From</div>
                <div class="value">
                    {{ dMY($leave->leave_start_date) }}
                    {{ $leave->start_time ? \Carbon\Carbon::parse($leave->start_time)->format('h:i A') : '' }}
                </div>
            </div>

            <!-- To -->
            <div class="section">
                <div class="label">To</div>
                <div class="value">
                    {{ dMY($leave->leave_end_date) }}
                    {{ $leave->end_time ? \Carbon\Carbon::parse($leave->end_time)->format('h:i A') : '' }}
                </div>
            </div>

            <!-- Reason -->
            <div class="section">
                <div class="label">Reason</div>
                <div class="value">{{ $leave->reason }}</div>
            </div>

        </div>

        <!-- ACTION BUTTONS -->
        <div class="action-bar mt-3 mx-auto" style="max-width: 500px;">
            <div class="d-flex gap-2">

                <!-- Reject  -->
                <form method="POST" action="{{ route('leave.reject', $leave->id) }}" class="w-100" onsubmit="handleSubmit(this)">
                    @csrf
                    
                    <input type="hidden" name="admin_name" value="{{ request('admin_name') }}">
                    
                    <button type="submit" class="btn btn-danger w-100 py-2 reject-btn">
                        <span class="btn-text">❌ Reject</span>
                        <span class="btn-loading d-none">Processing...</span>
                    </button>
                </form>
   

            </div>
        </div>

    </div>

</body>
<script>
    function handleSubmit(form) {
        const button = form.querySelector('.reject-btn');
        const text = button.querySelector('.btn-text');
        const loading = button.querySelector('.btn-loading');

        // prevent double submit
        button.disabled = true;

        if (loading) {
            loading.classList.remove('d-none');
        }

        // switch text
        text.classList.add('d-none');
        //loading.classList.remove('d-none');


    }
</script>
</html>