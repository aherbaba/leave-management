<!doctype html>
<html lang="en" dir="ltr">

<head>

    <!-- META DATA -->
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="Sash – Bootstrap 5  Admin & Dashboard Template">
    <meta name="author" content="Spruko Technologies Private Limited">
    <meta name="keywords" content="admin,admin dashboard,admin panel,admin template,bootstrap,clean,dashboard,flat,jquery,modern,responsive,premium admin templates,responsive admin,ui,ui kit.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- FAVICON -->
    <link rel="shortcut icon" type="image/x-icon" href="../assets/images/brand/favicon.ico" />

    <!-- TITLE -->
    <title>Login</title>

    <!-- BOOTSTRAP CSS -->
    <link id="style" href="../assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" />

    <!-- STYLE CSS -->
    <link href="../assets/css/style.css" rel="stylesheet" />
    <link href="../assets/css/dark-style.css" rel="stylesheet" />
    <link href="../assets/css/transparent-style.css" rel="stylesheet">
    <link href="../assets/css/skin-modes.css" rel="stylesheet" />
    <!-- Toastr -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

    <!--- FONT-ICONS CSS -->
    <link href="../assets/css/icons.css" rel="stylesheet" />

    <!-- COLOR SKIN CSS -->
    <link id="theme" rel="stylesheet" type="text/css" media="all" href="../assets/colors/color1.css" />

</head>

<body class="app sidebar-mini ltr login-img">

    <div class="">
        <!-- PAGE -->
        <div class="page">
            <div class="">
                <div class="container-login100">
                    <div class="wrap-login100 p-6">

                        <form class="login100-form validate-form" method="POST" action="{{ route('login') }}" id="auto-submit">
                            @csrf

                            <span class="login100-form-title pb-5">
                                Login
                            </span>

                            <!-- Display Login Errors -->
                            @if ($errors->any())
                            <div class="alert alert-danger mb-3">
                                {{ $errors->first() }}
                            </div>
                            @endif

                            <div class="panel panel-primary">
                                <div class="panel-body tabs-menu-body p-0 pt-5">
                                    <div class="tab-content">
                                        <div class="tab-pane active" id="tab5">

                                            <!-- User Login Fields -->

                                            <!-- Phone Number -->
                                            <div class="wrap-input100 validate-input input-group">
                                                <a href="javascript:void(0)" class="input-group-text bg-white text-muted">
                                                    <i class="fa-solid fa-phone"></i>
                                                </a>
                                                <input
                                                    class="input100 border-start-0 form-control ms-0"
                                                    type="number"
                                                    id="phone-number"
                                                    name="username"
                                                    placeholder="Mobile Number"
                                                    required
                                                    value="{{ old('username') }}">
                                            </div>
                                            <!-- OTP (initially Hidden)-->
                                            <div class="mt-3 text-center" id="otp-field" style="display:none;">
                                                <div class="wrap-input100 validate-input input-group">
                                                    <a href="javascript:void(0)" class="input-group-text bg-white text-muted">
                                                        <i class="zmdi zmdi-key text-muted"></i>
                                                    </a>
                                                    <input
                                                        class="input100 border-start-0 form-control ms-0"
                                                        type="text"
                                                        name="otp"
                                                        placeholder="Enter OTP">
                                                </div>
                                                <div class="d-flex align-items-center my-3">
                                                    <hr class="flex-grow-1">
                                                    <span class="px-2 text-muted">OR</span>
                                                    <hr class="flex-grow-1">
                                                </div>
                                                <p style="font-size:14px; margin-bottom:5px;">
                                                    Please give a missed-call on this number to login:
                                                </p>

                                                <p style="font-size:18px; font-weight:600; color:#dc3545;">
                                                    {{ config('app.missed_call_number') }}
                                                </p>
                                                <!-- <input
                                                    class="input100 border-start-0 form-control ms-0"
                                                    type="text"
                                                    name="otp"
                                                    placeholder="Enter OTP"> -->
                                            </div>

                                            <!-- Submit Button -->
                                            <div class="container-login100-form-btn">
                                                <!-- <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('register') }}">
                                                    {{ __('Dont have an account?') }}
                                                </a> -->
                                                <button type="button" class="login100-form-btn btn-primary" id="otp-button">
                                                    Validate
                                                </button>
                                                <input type="hidden" name="auth_type" id="auth_type">
                                            </div>
                                            <!-- <button type="button" class="text-info">Register Here..</button> -->
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </form>


                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JQUERY JS -->
    <script src="../assets/js/jquery.min.js"></script>

    <!-- BOOTSTRAP JS -->
    <script src="../assets/plugins/bootstrap/js/popper.min.js"></script>
    <script src="../assets/plugins/bootstrap/js/bootstrap.min.js"></script>

    <!-- SHOW PASSWORD JS -->
    <script src="../assets/js/show-password.min.js"></script>

    <!-- GENERATE OTP JS -->
    <script src="../assets/js/generate-otp.js"></script>

    <!-- Perfect SCROLLBAR JS-->
    <script src="../assets/plugins/p-scroll/perfect-scrollbar.js"></script>

    <!-- Color Theme js -->
    <script src="../assets/js/themeColors.js"></script>

    <!-- CUSTOM JS -->
    <script src="../assets/js/custom.js"></script>
    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

</body>
<script>
    // Toastr custom alert settings
    toastr.options = {
        closeButton: true,
        debug: false,
        newestOnTop: true,
        progressBar: true,
        positionClass: "toast-top-right",
        preventDuplicates: true,
        showDuration: "1000",
        hideDuration: "2000",
        timeOut: "3000",
        extendedTimeOut: "1000",
        showEasing: "swing",
        hideEasing: "linear",
        showMethod: "fadeIn",
        hideMethod: "fadeOut"
    };
</script>
<!-- OTP Logic -->
<!-- <script>
    let otpSent = false; // track if OTP is already sent

    $('#otp-button').click(function(e) {
        let button = $(this);

        // Prevent multiple clicks
        if (button.prop('disabled')) return;
        if (!otpSent) {
            e.preventDefault(); // prevent form submission

            let phone = $('#phone-number').val();
            if (!phone) {
                toastr.error("Please Enter Mobile Number.");
                return;
            }

            // button.prop('disabled', true);
            // button.text('Sending OTP...');

            $.ajax({
                url: '{{ route("send.otp") }}',
                type: 'POST',
                data: {
                    username: phone,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    toastr.success(response?.message || "OTP Send");
                    $('#otp-field').slideDown(); // show OTP input
                    $('#otp-button').hide(); // change button style to none
                    otpSent = true; // mark OTP as sent
                },
                error: function(err) {
                    toastr.error(err.responseJSON?.message || "Error sending OTP");
                    // alert(err.responseJSON?.message || 'Error sending OTP');
                },
                complete: function() {
                    // Always re-enable button
                    button.prop('disabled', false);
                }
            });
        } else {
            // disable btn
            button.prop('disabled', true);
            button.text('Logging in...');
            // OTP already sent → submit the form
            $(this).closest('form').submit();
        }
    });
</script> -->
<!-- 
<script>
    let intervalId;
    let maxAttempts = 60;
    let attempt = 0;
    let otpSent = false; // track if OTP is already sent
    let verified = false; // prevent double submit

    $('#otp-button').on('click', function(e) {
        e.preventDefault();

        let button = $(this);
        let phone = $('#phone-number').val();

        if (!phone) {
            toastr.error("Please Enter Mobile Number.");
            return;
        }
        // Prevent multiple clicks
        if (button.prop('disabled')) return;

        $('#otp-field').slideDown(); // show message

        // $('#otp-button').hide(); // change button style to none\
        
        toastr.info("Give missed-call on given phone number or enter OTP.", '', {
            timeOut: 5000,
            extendedTimeOut: 2000,
            closeButton: true,
            progressBar: true
        });

        clearInterval(intervalId);
        attempt = 0;

        intervalId = setInterval(function() {
            attempt++;
            $.ajax({
                url: 'https://calleasy.in/api/verify/missed-called-data',
                type: 'GET',
                data: {
                    phone_number: phone
                },
                headers: {
                    'Accept': 'application/json'
                },
                success: function(response) {
                    //console.log('Response:', response);
                    if (response.status === true && response.data) {

                        // this code block is reserved for  successfull mobile no verification enter you code here.. 
                        clearInterval(intervalId);

                        toastr.success("Authenticated!");
                        $('#otp-field').slideDown(); // show OTP input
                        // $('#otp-button').hide(); // change button style to none
                        $('#auth_type').val('missed_call');
                        $('#auto-submit').submit(); // auto submit form 

                    }
                },
                error: function(xhr) {
                    if (xhr.status === 204) {
                        console.log('Waiting... Attempt: ', attempt);
                    } else {
                        console.log('Error:', xhr);
                    }
                }
            });
            if (attempt >= maxAttempts) {
                clearInterval(intervalId);
                toastr.error("Error, Please reload!");
            }
        }, 2000);
        if (!otpSent) {
            button.prop('disabled', true);
            button.text('Login In');
            
            $.ajax({
                url: '{{ route("send.otp") }}',
                type: 'POST',
                data: {
                    username: phone,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    toastr.success(response?.message || "OTP Send");
                    // $('#otp-field').slideDown(); // show OTP input
                    // $('#otp-button').hide(); // change button style to none
                    otpSent = true; // mark OTP as sent
                },
                error: function(err) {
                    toastr.error(err.responseJSON?.message || "Error sending OTP");
                    // alert(err.responseJSON?.message || 'Error sending OTP');
                },
                complete: function() {
                    // Always re-enable button
                    button.prop('disabled', false);
                }
            });
        } else {
            // disable btn
            button.prop('disabled', true);
            button.text('Logging in...');
            $('#auth_type').val('otp');
            // OTP already sent → submit the form
            $(this).closest('form').submit();
        }
    });
</script> -->

<script>
let intervalId;
let maxAttempts = 60;
let attempt = 0;
let otpSent = false;
let verified = false; // prevent double submit
let isProcessing = false; // lock

$('#otp-button').on('click', function(e) {
    e.preventDefault();

    let button = $(this);
    let phone = $('#phone-number').val();

    if (!phone) {
        toastr.error("Please Enter Mobile Number.");
        return;
    }
    if(isProcessing) return;

    if (button.prop('disabled')) return;

    $('#otp-field').slideDown();
    // toastr.info("Give missed-call OR enter OTP");

    //  Start missed call polling
    if (!intervalId) {
        intervalId = setInterval(function() {

            if (verified) return; // stop if already verified

            attempt++;

            $.ajax({
                url: 'https://calleasy.in/api/verify/missed-called-data',
                type: 'GET',
                data: { phone_number: phone },
                success: function(response) {
                   
                    if (response.status === true && response.data) {

                        verified = true;
                        clearInterval(intervalId);

                        toastr.success("Verified via Missed Call!");

                        $('#auth_type').val('missed_call');
                        $('#auto-submit').submit();
                    }
                }
            });

            if (attempt >= maxAttempts) {
                clearInterval(intervalId);
                toastr.error("Verification timeout");
            }

        }, 2000);
    }

    //  OTP FLOW
    if (!otpSent) {
        isProcessing = true;
        button.prop('disabled', true);
        button.text('Sending OTP...');

        $.ajax({
            url: '{{ route("send.otp") }}',
            type: 'POST',
            data: {
                username: phone,
               _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                toastr.success(response?.message || "OTP Sent");

                otpSent = true;

                // Change button behavior
                button.prop('disabled', false);
                button.text('Verify OTP');
            },
            error: function(err) {
                toastr.error("Error sending OTP");
                button.prop('disabled', false);
                button.text('Retry OTP');
            },
            complete: function() {
                isProcessing = false;
               
            }
        });

    } else {

        // OTP SUBMIT FLOW
        if (verified) return; // prevent double login

        verified = true;
        isProcessing = true;

        button.prop('disabled', true);
        button.text('Logging in...');

        $('#auth_type').val('otp');
        $('#auto-submit').submit();
    }
});
</script>

</html>