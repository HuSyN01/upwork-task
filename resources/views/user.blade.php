<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>User Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1>User Management</h1>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#userModal" onclick="openAddModal()">Add User</button>
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody id="usersTable"></tbody>
    </table>
</div>

<!-- Modal -->
<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="userModalLabel">Add User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                {!! html()->form()->id('userForm')->open() !!}
                {!! html()->input('hidden', 'userId')->id('userId') !!}
                <div class="mb-3">
                    {!! html()->label()->text('Name')->class('form-label')->for('name') !!}
                    {!! html()->input('text', 'name')->class('form-control')->required() !!}
                </div>
                <div class="mb-3">
                    {!! html()->label()->text('Email')->class('form-label')->for('email') !!}
                    {!! html()->input('email', 'email')->class('form-control')->required() !!}
                </div>
                <div class="mb-3">
                    {!! html()->label()->text('Password')->class('form-label')->for('password') !!}
                    {!! html()->input('password', 'password')->class('form-control')->id('password') !!}
                </div>
                {!! html()->div()->id('errorMessages')->class('text-danger') !!}
                {!! html()->form()->close() !!}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="saveUser()">Save</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    function loadUsers() {
        $.get('/api/users', function(data) {
            $('#usersTable').empty();
            data.forEach(user => {
                $('#usersTable').append(`
                        <tr>
                            <td>${user.id}</td>
                            <td>${user.name}</td>
                            <td>${user.email}</td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick="openEditModal(${user.id})">Edit</button>
                                <button class="btn btn-sm btn-danger" onclick="deleteUser(${user.id})">Delete</button>
                            </td>
                        </tr>
                    `);
            });
        });
    }

    function openAddModal() {
        $('#userModalLabel').text('Add User');
        $('#userForm')[0].reset();
        $('#userId').val('');
        $('#password').prop('required', true);
        $('#errorMessages').empty();
        $('#userModal').modal('show');
    }

    function openEditModal(id) {
        $.get(`/api/users/${id}`, function(user) {
            $('#userModalLabel').text('Edit User');
            $('#userId').val(user.id);
            $('#name').val(user.name);
            $('#email').val(user.email);
            $('#password').val('');
            $('#password').prop('required', false);
            $('#errorMessages').empty();
            $('#userModal').modal('show');
        });
    }

    function saveUser() {
        const id = $('#userId').val();
        const url = id ? `/api/users/${id}` : '/api/users';
        const method = id ? 'PUT' : 'POST';
        const data = {
            name: $('#name').val(),
            email: $('#email').val(),
            password: $('#password').val()
        };

        $.ajax({
            url: url,
            method: method,
            data: data,
            success: function(response) {
                $('#userModal').modal('hide');
                loadUsers();
                alert(response.message);
            },
            error: function(xhr) {
                const errors = xhr.responseJSON.errors;
                $('#errorMessages').empty();
                for (let field in errors) {
                    $('#errorMessages').append(`<p>${errors[field][0]}</p>`);
                }
            }
        });
    }

    function deleteUser(id) {
        if (confirm('Are you sure you want to delete this user?')) {
            $.ajax({
                url: `/api/users/${id}`,
                method: 'DELETE',
                success: function(response) {
                    loadUsers();
                    alert(response.message);
                }
            });
        }
    }

    $(document).ready(function() {
        loadUsers();
    });
</script>
</body>
</html>
