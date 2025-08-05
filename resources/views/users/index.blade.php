@extends('layouts.app')
@section('content')
<div class="container mt-5">
    <h1>Users</h1>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#userModal">Add User</button>
    <table id="usersTable" class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<!-- User Modal -->
<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="userForm">
                <div class="modal-body">
                    <input type="hidden" id="userId">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password">
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var table = $('#usersTable').DataTable({
            ajax: '/users',
            columns: [
                { data: 'id' },
                { data: 'name' },
                { data: 'email' },
                {
                    data: null,
                    render: function(data, type, row) {
                        return `
                            <button class="btn btn-sm btn-warning edit-btn" data-id="${row.id}">Edit</button>
                            <button class="btn btn-sm btn-danger delete-btn" data-id="${row.id}">Delete</button>
                        `;
                    }
                }
            ]
        });

        // Reset form and modal when closed
        $('#userModal').on('hidden.bs.modal', function() {
            $('#userForm')[0].reset();
            $('#userId').val('');
            $('#modalTitle').text('Add User');
            $('.invalid-feedback').text('');
            $('.form-control').removeClass('is-invalid');
        });

        // Add/Edit User
        $('#userForm').submit(function(e) {
            e.preventDefault();

            var id = $('#userId').val();
            var url = id ? `/users/${id}` : '/users';
            var method = id ? 'PUT' : 'POST';
            $.ajax({
                url: url,
                method: method,
                data: $(this).serialize(),
                success: function(response) {
                    $('#userModal').modal('hide');
                    table.ajax.reload();
                },
                error: function(xhr) {
                    var errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        $(`#${key}`).addClass('is-invalid');
                        $(`#${key}`).next('.invalid-feedback').text(value[0]);
                    });
                }
            });
        });

        // Edit User
        $(document).on('click', '.edit-btn', function() {
            var id = $(this).data('id');

            $.get(`/users/${id}`, function(response) {
                $('#userId').val(response.id);
                $('#name').val(response.name);
                $('#email').val(response.email);
                $('#password').val('');
                $('#modalTitle').text('Edit User');
                $('#userModal').modal('show');
            });
        });

        // Delete User
        $(document).on('click', '.delete-btn', function() {
            if (confirm('Are you sure you want to delete this user?')) {
                var id = $(this).data('id');

                $.ajax({
                    url: `/users/${id}`,
                    method: 'DELETE',
                    success: function() {
                        table.ajax.reload();
                    }
                });
            }
        });
    });
</script>
@endpush
