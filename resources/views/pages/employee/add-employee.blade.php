@extends('layouts.master')
@section('title', 'Employee Details')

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
                        @if(auth()->user()->is_admin)
                        <div class="card-header d-flex justify-content-between">
                            <h3 class="card-title mb-0">Employee Details</h3>
                            <div>
                                <button class="btn btn-sm btn-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#addModal">
                                    Add Employee
                                </button>
                                <!-- <button class="btn btn-sm btn-gray">Search</button> -->
                            </div>

                        </div>


                        <div class="card-body pt-4 ">

                            <div class="table-responsive">
                                <table id="data-table"
                                    class="table text-nowrap text-md-nowrap mb-0 table-striped table-bordered table-sm">
                                    <thead class="border-top">
                                        <tr class="table-primary text-center">
                                            <th class="bg-transparent border-bottom-0" style="width: 10px;">
                                                Sr . No</th>
                                            <th
                                                class="bg-transparent border-bottom-0" style="width: 150px;">
                                                Employee Name</th>
                                            <th
                                                class="bg-transparent border-bottom-0" style="width: 150px;">
                                                Phone number</th>
                                            <th
                                                class="bg-transparent border-bottom-0" style="width: 150px;">
                                                Employee Email</th>
                                            <th
                                                class="bg-transparent border-bottom-0" style="width: 10px;">
                                                Action</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($user as $u)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $u->name }}</td>
                                            <td>{{ $u->number}}</td>
                                            <td>{{ $u->email }}</td>

                                            <td style="text-align: center">
                                                <button class="btn btn-sm btn-danger deleteUser" data-id="{{ $u->id }}"><i class="fe fe-trash"></i></button>
                                                <button class="btn btn-sm btn-secondary editUser"
                                                    data-id="{{ $u->id }}"
                                                    data-name="{{ $u->name }}"
                                                    data-number="{{ $u->number }}"
                                                    data-email="{{ $u->email }}"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editModal"><i class="fe fe-edit"></i></button>
                                            </td>
                                        </tr>

                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center">No Record Found</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @else
                        <h5 class="text-danger m-3">You are not authorized to view this page.</h5>
                        @endif
                        <!-- Add Employee Modal -->
                        <div class="modal fade" id="addModal" tabindex="-1">
                            <div class="modal-dialog">
                                <form id="employeeForm" action="{{ route('employee.store') }}" method="POST" novalidate>
                                    @csrf
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Add Employee</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <!-- Name -->
                                            <div class="mb-3">
                                                <label class="form-label">Name</label>
                                                <input type="text" name="name" class="form-control" required>
                                            </div>

                                            <!-- Phone -->
                                            <div class="mb-3">
                                                <label class="form-label">Phone</label>
                                                <input type="text" name="number" class="form-control" required>
                                            </div>

                                            <!-- Email -->
                                            <div class="mb-3">
                                                <label class="form-label">Email</label>
                                                <input type="email" name="email" class="form-control" required>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-primary">Save</button>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                        <!-- Edit Employee Modal -->
                        <div class="modal fade" id="editModal" tabindex="-1">
                            <div class="modal-dialog">
                                <form id="editEmployeeForm">
                                    @csrf
                                    <input type="hidden" name="id" id="edit_id">

                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5>Edit Employee</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">

                                            <div class="mb-3">
                                                <label>Name</label>
                                                <input type="text" name="name" id="edit_name" class="form-control">
                                            </div>

                                            <div class="mb-3">
                                                <label>Phone</label>
                                                <input type="text" name="number" id="edit_number" class="form-control">
                                            </div>

                                            <div class="mb-3">
                                                <label>Email</label>
                                                <input type="email" name="email" id="edit_email" class="form-control">
                                            </div>

                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </div>
                                    </div>

                                </form>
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
    // Add Form
    $('#employeeForm').submit(function(e) {
        e.preventDefault();

        let form = $(this);
        let url = form.attr('action');

        $('.text-danger').remove(); // remove old errors
        $('.form-control').removeClass('is-invalid');

        $.ajax({
            url: url,
            type: "POST",
            data: form.serialize(),
            success: function(res) {
                toastr.success(res.message);
                $('#addModal').modal('hide');
                form[0].reset();

                setTimeout(function() {
                    location.reload();
                }, 1000);
            },
            error: function(err) {
                if (err.status === 422) {
                    let errors = err.responseJSON.errors;

                    $.each(errors, function(key, value) {
                        let input = $('[name="' + key + '"]');

                        input.addClass('is-invalid');

                        input.after('<span class="text-danger">' + value[0] + '</span>');
                    });
                } else {
                    toastr.error('Something went wrong');
                }
            }
        });
    });

    // Delete Employee
    $(document).on('click', '.deleteUser', function() {

        let id = $(this).data('id');
        let row = $(this).closest('tr');

        if (!confirm('Are you sure you want to delete this employee?')) return;

        $.ajax({
            url: '/employee/delete/' + id,
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(res) {
                toastr.success(res.message);
                row.remove();
            },
            error: function() {
                toastr.error('Something went wrong');
            }
        });
    });
    // edit employee info
    $(document).on('click', '.editUser', function() {

        $('#edit_id').val($(this).data('id'));
        $('#edit_name').val($(this).data('name'));
        $('#edit_email').val($(this).data('email'));
        $('#edit_number').val($(this).data('number'));

    });
    //edit form submit
    $('#editEmployeeForm').submit(function(e) {
        e.preventDefault();

        let form = $(this);

        $('.text-danger').remove();
        $('.form-control').removeClass('is-invalid');

        $.ajax({
            url: "{{ route('employee.update') }}",
            type: "POST",
            data: form.serialize(),

            success: function(res) {
                toastr.success(res.message);

                let user = res.data;

                //  Update row in table without reload
                let row = $('.editUser[data-id="' + user.id + '"]').closest('tr');

                row.find('td:eq(1)').text(user.name);
                row.find('td:eq(2)').text(user.number);
                row.find('td:eq(3)').text(user.email);

                // also update button data
                let btn = $('.editUser[data-id="' + user.id + '"]');
                btn.data('name', user.name);
                btn.data('email', user.email);
                btn.data('number', user.number);

                $('#editModal').modal('hide');
            },

            error: function(err) {
                if (err.status === 422) {
                    let errors = err.responseJSON.errors;

                    $.each(errors, function(key, value) {
                        let input = form.find('[name="' + key + '"]');

                        input.addClass('is-invalid');
                        input.after('<span class="text-danger">' + value[0] + '</span>');
                    });
                } else {
                    toastr.error('Something went wrong');
                }
            }
        });
    });
</script>


@endsection