@extends('layouts.master')
@section('title', 'Lead Source')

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
                        <div class="card-body pt-4 " >
                            <div class="table-responsive" >
                                <table id="data-table"
                                    class="table text-nowrap text-md-nowrap mb-0 table-striped table-bordered table-sm">
                                    <thead class="border-top">
                                        <tr class="table-primary text-center">
                                            <th
                                                class="bg-transparent border-bottom-0" style="width: 150px;">
                                                Employee Name</th>
                                            <th
                                                class="bg-transparent border-bottom-0">
                                                Leave Reason</th>
                                            <th
                                                class="bg-transparent border-bottom-0" style="width: 140px;">
                                                Requested On</th>
                                            <th
                                                class="bg-transparent border-bottom-0" style="width: 130px;">
                                                Leave <br> Start-Date</th>
                                            <th
                                                class="bg-transparent border-bottom-0" style="width: 130px;">
                                                Leave <br> End-Date</th>
                                            <th
                                                class="bg-transparent border-bottom-0" style="width: 10px;">
                                                Total Days</th>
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
                                            <td>{{ $l->user->name }}</td>
                                            <td>{{ $l->reason }}</td>
                                            <td>{{ $l->created_at ? dMY($l->created_at) : ''}}</td>
                                            <td>{{ $l->leave_start_date ? dMY($l->leave_start_date) : '' }}</td>
                                            <td>{{ $l->leave_end_date ? dMY($l->leave_end_date) : '' }}</td>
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
                                            <td colspan="4" class="text-center">No Record Found</td>
                                        </tr>
                                        @endforelse
                                    </tbody>

                                </table>
                            </div>
                            <div class="mt-3 d-flex justify-content-right">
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



@endsection