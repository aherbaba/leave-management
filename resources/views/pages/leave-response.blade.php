<!DOCTYPE html>
<html>

<head>
    <title>Leave Status</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
        }

        .card {
            border-radius: 16px;
        }

        .icon {
            font-size: 50px;
        }

        .message {
            font-size: 15px;
            color: #555;
        }

        .action-btn {
            padding: 10px;
            font-size: 16px;
        }
    </style>
</head>

<body>

    <div class="container d-flex justify-content-center align-items-center min-vh-100">

        <div class="card shadow-sm p-4 text-center w-100" style="max-width: 420px;">

            <!-- STATUS ICON + TITLE -->
            @if($status == 'success')
                <!-- <div class="icon text-success"></div> -->
                <h5 class="mt-2 text-success">Success</h5>
            @elseif($status == 'warning')
                <!-- <div class="icon text-warning"></div> -->
                <h5 class="mt-2 text-warning">Already Processed</h5>
            @else
                <!-- <div class="icon text-danger"></div> -->
                <h5 class="mt-2 text-danger">Error</h5>
            @endif

            <!-- MESSAGE -->
            <p class="message mt-3 mb-4">
                {{ $message }}
            </p>

            <!-- ACTION BUTTON -->
            <button onclick="closeWindow()" class="btn btn-primary w-100 action-btn">
                Close
            </button>

        </div>

    </div>

    <script>
        function closeWindow() {
            window.close();

            // fallback if blocked
            setTimeout(() => {
                window.location.href = "/";
            }, 500);
        }
    </script>

</body>

</html>