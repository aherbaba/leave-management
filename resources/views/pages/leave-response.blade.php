<!DOCTYPE html>
<html>
<head>
    <title>Leave Status</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">

<div class="card text-center shadow p-4" style="max-width: 400px;">
    
    @if($status == 'success')
        <h4 class="text-success">Success</h4>
    @elseif($status == 'warning')
        <h4 class="text-warning">Already Processed</h4>
    @else
        <h4 class="text-danger">Error</h4>
    @endif

    <p class="mt-3">{{ $message }}</p>

    <button onclick="closeWindow()" class="btn btn-primary mt-3">
        Close Window
    </button>

</div>

<script>
    function closeWindow() {
        window.close();

        // fallback (if browser blocks close)
        window.location.href = "/";
    }
</script>

</body>
</html>