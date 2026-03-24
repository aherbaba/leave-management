@extends('layouts.master')
@section('title', "Testing")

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
                                <p> <b class="fw-bold">Employee Name:</b> {{ Auth()->user()->name}} </p>
                                <p> <b class="fw-bold">Mobile Number:</b> {{ Auth()->user()->number}} </p>
                                <p> <b class="fw-bold">Email:</b> {{ Auth()->user()->email}} </p>
                                @php
                                $today = \Carbon\Carbon::today()->format('Y-m-d');
                                $tomorrow = \Carbon\Carbon::tomorrow()->format('Y-m-d');
                                @endphp
                                <label class="fw-bold">Request Leave:</label> <input type="date" id="start" name="start_date" value="{{ $today }}" min="{{ $today }}" /> <input type="date" id="end" name="end_date" value="{{ $tomorrow  }}" min="{{ $today }}" /><br>
                                <label for="message" class="fw-bold">Enter Reason:</label><br>
                                <textarea id="message" name="message" rows="5" cols="42" placeholder="State your reason here..."></textarea>
                                <br><br>
                                <button type="submit" id="submitBtn" class="btn btn-sm btn-primary me-2">Seek Approval</button>
                               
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
    document.getElementById('start').addEventListener('keydown', function(e) {
        e.preventDefault();
    });
    document.getElementById('end').addEventListener('keydown', function(e) {
        e.preventDefault();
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
            let tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            tomorrow = tomorrow.toISOString().split('T')[0];

            document.getElementById('start').value = today;
            document.getElementById('end').value = tomorrow;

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