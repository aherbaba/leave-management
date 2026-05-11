@extends('layouts.master')
@section('title', "Leave Form")

@section('content')

<style>
    /* table th,
    td {
        border: 1px solid #000 !important;
        padding: 0.5rem 1rem !important;
    } */
</style>

<div class="main-content app-content mt-0">
    <div class="side-app">
        <div class="main-container container-fluid">
            <div class="col-12 col-sm-12 my-5">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h3 class="card-title mb-0">Leave Application</h3>
                        <!-- <div>
                            <button class="btn btn-sm btn-primary me-2">Add</button>
                        </div> -->
                    </div>
                    <div class="card-body pt-4">
                        <form method="POST" id="leaveForm" novalidate>
                            @csrf
                            <div class="form-control">
                                <div class="container mt-2">
                                    <div class="row g-4 mb-2">
                                        <!-- Left Employee Details -->
                                        <div class="col-md-6">
                                            <div class="p-4 border h-100">
                                                
                                                <p> <b class="fw-bold">Employee Name:</b> </p>
                                                <h2 class="text-primary">{{ Auth()->user()->name}}</h2>
                                                <p> <i class="fas fa-phone"></i> <b class="fw-bold ">Mobile Number:</b> <span class="text-primary">{{ Auth()->user()->number}} </span></p>
                                                <p> <i class="fas fa-envelope"></i> <b class="fw-bold">Email:</b> <span class="text-primary"> {{ Auth()->user()->email}} </span></p>
                                            </div>
                                        </div>
                                        <!-- right leave request -->
                                        <div class="col-md-6">
                                            @php
                                            $today = \Carbon\Carbon::today()->format('Y-m-d');
                                            @endphp
                                            <div class="leave-request-form p-4 border h-100">

                                                <label class="fw-bold mb-2 d-block">Request Leave</label><br>

                                                <!-- Leave type -->
                                                <small class="text-muted">Leave Type</small>
                                                <div class="d-flex gap-2 mb-2">

                                                    <input type="radio" class="btn-check" id="full_day_leave" name="leave_type" value="Full Day" data-type="full" checked>
                                                    <label class="btn btn-outline-primary px-4 py-2" for="full_day_leave">Full Day Leave</label>

                                                    <input type="radio" class="btn-check" id="half_day_leave" name="leave_type" value="Half Day" data-type="half">
                                                    <label class="btn btn-outline-primary px-4 py-2" for="half_day_leave">Half Day Leave</label>

                                                    
                                                </div>

                                                <!-- Date Selection -->
                                                <div class="mb-4">
                                                    <!-- <label class="form-label fw-semibold">Select Dates</label> -->
                                                    <div class="row g-2">
                                                        <div class="col">
                                                            <small class="text-muted">Start Date</small>
                                                            <input type="date" id="start" name="start_date" value="{{ $today }}" min="{{ $today }}" class="form-control">

                                                        </div>
                                                        <div class="col">
                                                            <small class="text-muted">End Date</small>
                                                            <input type="date" id="end" name="end_date" value="{{ $today }}" min="{{ $today }}" class="form-control">

                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Time Selection -->
                                                <div class="mb-4" id="time-section" style="display:none;">
                                                    <!-- <label class="form-label fw-semibold">Time</label> -->
                                                    <div class="row g-2 align-items-center">
                                                        <div class="col">
                                                            <small class="text-muted">Start Time</small>
                                                            <input type="time" name="start_time" class="form-control">

                                                        </div>
                                                        <div class="col">
                                                            <small class="text-muted">End Time</small>
                                                            <input type="time" name="end_time" class="form-control">

                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Reason -->
                                                <!-- <label for="message" class="fw-bold">Enter Reason:</label><br> -->
                                                <small class="text-muted">Enter Reason</small>
                                                <textarea id="message" name="message" rows="5" placeholder="State your reason here..." class="form-control mb-3"></textarea>
                                                <br><br>

                                                <!-- Submit for approval -->
                                                <button type="submit" id="submitBtn" class="btn btn-sm btn-primary w-100">Seek Approval</button>
                                            </div>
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
</div>
<!-- submit logic -->
<script>
    document.addEventListener('change', function (e) {

    if (e.target.name === 'leave_type') {

        const type = e.target.dataset.type;
        const section = document.getElementById('time-section');

        if (type === 'half') {
            section.style.display = 'block';
            $('#end').prop('readonly',true);
        } else {
            section.style.display = 'none';
            $('#end').prop('readonly',false);
        }

    }

});
    let startInput = document.getElementById('start');
    let endInput = document.getElementById('end');
    //  Prevent manual typing
    startInput.addEventListener('keydown', e => e.preventDefault());
    endInput.addEventListener('keydown', e => e.preventDefault());
    // If user clicks end first
    endInput.addEventListener('focus', function() {
        if (!startInput.value) {
            toastr.error("Please select From Date first");
            endInput.blur();
        }
    });

    //  When start date changes
    startInput.addEventListener('change', function() {
        if (startInput.value) {
            // Set end date same as start date
            endInput.value = startInput.value;

            // Prevent selecting smaller date
            endInput.min = startInput.value;
        }
    });

    // Prevent invalid range
    endInput.addEventListener('change', function() {
        if (endInput.value < startInput.value) {
            toastr.error("End date cannot be before Start date");
            endInput.value = startInput.value;
        }
    });
    document.getElementById('leaveForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        let form = this;
        let formData = new FormData(form);
        let submitBtn = document.getElementById('submitBtn');
        //disable btn to prevent duplicate entries...
        submitBtn.disabled = true;
        submitBtn.innerText = 'Submitting...';

        try {
            let response = await fetch("{{ route('leave.form.store') }}", {
                method: "POST",
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json'
                },
                body: formData
            });

            let data = await response.json();

            // Handle validation errors (Laravel 422)
            if (!response.ok) {
                if (data.errors) {
                    let errors = Object.values(data.errors).flat().join('<br>');
                    toastr.error(errors);
                } else {
                    toastr.error(data.message || "Something went wrong");
                }
                return;
            }

            // Success
            toastr.success(data.message || "Leave submitted successfully");

            form.reset();

            // Reset default dates again
            let today = new Date().toISOString().split('T')[0];
            startInput.value = today;
            endInput.value = today;
            endInput.min = today;

        } catch (error) {
            // Network / unexpected errors
            toastr.error("Network error. Please try again.");
            console.error(error);
        } finally {
            // re-enable button (success OR error)
            submitBtn.disabled = false;
            submitBtn.innerText = "Seek Approval";
        }
    });
</script>

@endsection