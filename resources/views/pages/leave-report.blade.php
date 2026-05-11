@extends('layouts.master')
@section('title', 'Leave Report')

@section('content')
<!--app-content open-->
<div class="main-content app-content mt-0">
    <div class="side-app">

        <!-- CONTAINER -->
        <div class="main-container container-fluid">

            <!-- PAGE-HEADER -->
            <!-- <div class="page-header">
                <h1 class="page-title">ATTRIBUTES</h1>
                <div>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:void(0)">leads</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Lead Source</li>
                    </ol>
                </div>
            </div> -->
            <!-- PAGE-HEADER END -->


            <div class="row">

                <div class="col-12 col-sm-12 mt-5">
                    <div class="card">

                        <div class="card-header d-flex justify-content-between">
                            <h3 class="card-title mb-0">Leave Report</h3>

                            <div>
                                <!-- <button class="btn btn-sm btn-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#addModal">
                                    Add Source
                                </button> -->
                                <!-- <button class="btn btn-sm btn-gray">Search</button> -->
                            </div>

                        </div>

                        <div class="card-body py-1">
                            <form method="GET" action="">
                                <div class="row">

                                    <!-- User -->
                                    <div class="col-6 col-md-2 mb-3">
                                        <label class="form-label">User</label>
                                        <select name="user_id" class="form-control">
                                            <option value="">Select User</option>
                                            @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>


                                    <!-- Next Follow From -->
                                    <div class="col-6 col-md-2 mb-3">
                                        <label class="form-label">Leave Start Date</label>
                                        <input type="date" name="start_date" class="form-control"
                                            value="{{ request('start_date') }}">
                                    </div>

                                    <!-- Next Follow To -->
                                    <div class="col-6 col-md-2 mb-3">
                                        <label class="form-label">Leave End Date</label>
                                        <input type="date" name="end_date" class="form-control"
                                            value="{{ request('end_date') }}">
                                    </div>

                                    <div class="col-lg-2 col-md-2 mb-3">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-control">
                                            <option value="">All</option>
                                            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Pending</option>
                                            <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Approved</option>
                                            <option value="2" {{ request('status') == '2' ? 'selected' : '' }}>Rejected</option>
                                        </select>
                                    </div>

                                    <!-- Buttons -->
                                    <div class="col-6 col-md-2 mb-5 d-flex align-items-end">
                                        <div class="d-flex gap-2">
                                            <button title="Search" type="submit" class="btn btn-sm btn-primary"><i class="fa-solid fa-magnifying-glass"></i></button>
                                            <button title="Filter" type="button" id="toggleFilter" class="btn btn-sm btn-info ">
                                                <i class="fa-solid fa-filter" title="Hidden Filters"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-secondary"
                                                onclick="window.location.href='{{ route('leave.report') }}'">
                                                <i class="fa-solid fa-x" title="Clear Filters"></i>
                                            </button>
                                        </div>
                                    </div>

                                </div>

                                <!-- Hidden Filters -->
                                <div class="row mt-2" id="moreFilters" style="display: none;">

                                    <!-- To Date -->

                                    <div class="col-6 col-md-2 mb-3">
                                        <label class="form-label">Search</label>
                                        <input type="text" name="search" class="form-control"
                                            placeholder="Name / Reason"
                                            value="{{ request('search') }}">
                                    </div>

                                    <!-- Requested Date -->
                                    <div class="col-lg-2 col-md-2 mb-3">
                                        <label class="form-label">Requested On Date</label>
                                        <input type="date" name="created_at" class="form-control"
                                            value="{{ request('created_at') }}">
                                    </div>

                                    <!-- Approved By -->
                                    <div class="col-lg-2 col-md-2 mb-3">
                                        <label class="form-label">Approved / Rejected By</label>
                                        <input type="text" name="approved_by" class="form-control"
                                            placeholder="Enter name"
                                            value="{{ request('approved_by') }}">
                                    </div>

                                    <!-- Leave Type -->
                                    <div class="col-lg-2 col-md-2 mb-3">
                                        <label class="form-label">Leave Type</label>
                                        <!-- <input type="text" name="leave_type" class="form-control"
                                            placeholder="Leave Type"
                                            value="{{ request('leave_type') }}"> -->
                                        <select name="leave_type" class="form-control">
                                            <option value="">All</option>
                                            <option value="Full Day" {{ request('leave_type') == 'Full Day' ? 'selected' : '' }}>Full Day</option>
                                            <option value="Half Day" {{ request('leave_type') == 'Half Day' ? 'selected' : '' }}>Half Day</option>
                                        </select>
                                    </div>

                                </div>

                            </form>
                        </div>
                        <div class="card-body pt-4 ">

                            <div class="table-responsive">
                                <table id="data-table"
                                    class="table text-nowrap text-md-nowrap mb-0 table-striped table-bordered table-sm">
                                    <thead class="border-top">
                                        <tr class="table-primary text-center">
                                            <th class="bg-transparent border-bottom-0" style="width: 10px;">
                                                Sr .<br> No</th>
                                            <th
                                                class="bg-transparent border-bottom-0" style="width: 120px;">
                                                Employee Name</th>
                                            <th
                                                class="bg-transparent border-bottom-0">
                                                Leave Reason</th>
                                            <th
                                                class="bg-transparent border-bottom-0" style="width: 140px;">
                                                Requested On</th>
                                            <th
                                                class="bg_transparent border-bottom-0" >Leave Type</th>
                                            <th
                                                class="bg-transparent border-bottom-0" style="width: 130px;">
                                                Leave <br> Start-Date</th>
                                            <th
                                                class="bg-transparent border-bottom-0" style="width: 13px;">
                                                Start-Time</th>
                                            <th
                                                class="bg-transparent border-bottom-0" style="width: 130px;">
                                                Leave <br> End-Date</th>
                                            <th
                                                class="bg-transparent border-bottom-0" style="width: 13px;">
                                                End-Time</th>
                                            <th
                                                class="bg-transparent border-bottom-0" style="width: 10px;">
                                                Total <br>Days</th>
                                            <th
                                                class="bg-transparent border-bottom-0" style="width: 10px;">
                                                Status</th>
                                            <th
                                                class="bg-transparent border-bottom-0" style="width: 100px;">
                                                Approved /<br> Rejected By</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($leaves as $l)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $l->user->name }}</td>
                                            <td style="white-space: normal; word-wrap: break-word;">{{ $l->reason ? $l->reason : '-' }}</td>
                                            <td>{{ $l->created_at ? dMY($l->created_at) : '-'}}</td>
                                            <td>{{ $l->leave_type ? $l->leave_type : '-'}}</td>
                                            <td>{{ $l->leave_start_date ? dMY($l->leave_start_date) : '-' }}</td>
                                            <td>{{ $l->start_time ? \Carbon\Carbon::parse($l->start_time)->format('h:i A') : '-' }}</td>
                                            <td>{{ $l->leave_end_date ? dMY($l->leave_end_date) : '' }}</td>
                                            <td>{{ $l->end_time ? \Carbon\Carbon::parse($l->end_time)->format('h:i A') : '-'}}</td>
                                            <td>{{ ($l->leave_start_date && $l->leave_end_date)
                                                ? \Carbon\Carbon::parse($l->leave_start_date)
                                                    ->diffInDays(\Carbon\Carbon::parse($l->leave_end_date)) + 1
                                                : '' }}
                                            </td>
                                            <td>
                                                @if($l->status == 1)
                                                <span class="badge bg-success">Approved</span>
                                                @elseif($l->status == 2)
                                                <span class="badge bg-danger">Rejected</span>
                                                @else
                                                <span class="badge bg-warning">Pending</span>
                                                @endif

                                            </td>
                                            <td>{{ $l->approved_by }}</td>
                                        </tr>

                                        @empty
                                        <tr>
                                            <td colspan="12" class="text-center text-info">No Record Found</td>
                                        </tr>
                                        @endforelse
                                    </tbody>

                                </table>
                            </div>
                            <div class="mt-4">
                                {{ $leaves->links('pagination::bootstrap-5') }}
                            </div>

                        </div>



                    </div>
                </div>
            </div>
        </div>
        <!-- CONTAINER END -->
    </div>
</div>
<!--app-content close-->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('#toggleFilter').click(function() {
        $('#moreFilters').slideToggle();
    });
    // $('#toggleFilter').click(function() {
    //     $('#moreFilters').slideUp();
    // });
</script>


@endsection