@extends('admin.template')

@section('title', 'Data Users')
@section('page-heading', 'Data Users')

@section('content')
    <div class="container-fluid px-4">

        <div class="d-flex justify-content-between align-items-center py-3 mb-3">
            <h3 class="mb-0">Data Users</h3>

            <button type="button" class="btn btn-primary" id="btnAdd">
                Tambah User
            </button>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card border-0 shadow-sm rounded-3 mb-5">
            <div class="card-body p-3">

                <table class="table table-bordered w-100" id="tabel_user">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>

            </div>
        </div>

    </div>

    {{-- Modal Tambah / Edit User --}}
    <div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="userModalLabel">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="userForm">
                    <div class="modal-body">
                        <input type="hidden" id="user_id" name="id">

                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password">
                                <button type="button" class="btn btn-outline-secondary" id="togglePassword" aria-label="Toggle Password">
                                    <svg id="iconEyeOpen" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"/>
                                        <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/>
                                    </svg>
                                    <svg id="iconEyeClosed" class="d-none" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7 7 0 0 0-2.79.588l.77.771A6 6 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755q-.247.248-.517.486z"/>
                                        <path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829"/>
                                        <path d="M3.35 5.47q-.27.24-.518.487A13 13 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7 7 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="phone" name="phone">
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control" id="address" name="address" rows="2"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select class="form-select" id="role" name="role">
                                <option value="user">User</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" id="btnSave">Simpan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        $(document).ready(function () {
            const table = $('#tabel_user').DataTable({

                processing: true,

                ajax: {
                    url: "{{ route('admin.list-users') }}",
                    type: "GET",
                    dataSrc: 'data',
                    headers: API_TOKEN ? {
                        'Authorization': 'Bearer ' + API_TOKEN,
                        'Accept': 'application/json'
                    } : {
                        'Accept': 'application/json'
                    },
                    error: function (xhr, error, thrown) {
                        toastr.error('Gagal memuat data users.');
                    }
                },

                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],

                searching: true,
                ordering: true,
                paging: true,
                info: true,

                language: {
                    emptyTable: "No data available in table",
                    zeroRecords: "No matching records found",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    infoEmpty: "Showing 0 to 0 of 0 entries",
                    lengthMenu: "_MENU_ entries per page",
                    search: "Search:",
                    paginate: {
                        first: "«",
                        last: "»",
                        previous: "‹",
                        next: "›"
                    }
                },

                dom:
                    '<"row mb-2"<"col-sm-6"l><"col-sm-6 text-end"f>>' +
                    'rt' +
                    '<"row mt-3"<"col-sm-6"i><"col-sm-6"p>>',

                columns: [
                    {
                        data: null,
                        render: function (data, type, row, meta) {
                            return meta.row + 1;
                        }
                    },
                    { data: 'name' },
                    { data: 'email' },
                    { data: 'phone', defaultContent: '-' },
                    { data: 'address', defaultContent: '-' },
                    { data: 'role', defaultContent: 'user' },
                    {
                        data: 'id',
                        orderable: false,
                        searchable: false,
                        render: function (id) {
                            return `
                                <button type="button"
                                    class="btn btn-sm btn-warning btn-edit"
                                    data-id="${id}">
                                    Edit
                                </button>

                                <button type="button"
                                    class="btn btn-sm btn-danger btn-delete"
                                    data-id="${id}">
                                    Hapus
                                </button>
                            `;
                        }
                    }
                ],

                initComplete: function (settings, json) {
                    if (typeof toastr !== 'undefined') {
                        if (json && json.message) {
                            toastr.success(json.message);
                        } else {
                            toastr.success('Data users berhasil dimuat.');
                        }
                    }
                }

            });

            function resetPasswordVisibility() {
                $('#password').attr('type', 'password');
                $('#iconEyeOpen').removeClass('d-none');
                $('#iconEyeClosed').addClass('d-none');
            }

            $('#togglePassword').click(function () {
                const input = $('#password');
                const isPassword = input.attr('type') === 'password';
                input.attr('type', isPassword ? 'text' : 'password');
                $('#iconEyeOpen').toggleClass('d-none', isPassword);
                $('#iconEyeClosed').toggleClass('d-none', !isPassword);
            });

            $('#userModal').on('hidden.bs.modal', function () {
                resetPasswordVisibility();
            });

            $('#btnAdd').click(function () {
                $('#userForm')[0].reset();
                $('#user_id').val('');
                $('#password').prop('required', true);
                resetPasswordVisibility();
                $('#userModalLabel').text('Tambah User');
                $('#userModal').modal('show');
            });

            $('#tabel_user').on('click', '.btn-edit', function () {
                const id = $(this).data('id');

                $.ajax({
                    url: `/api/users/${id}`,
                    method: 'GET',
                    headers: {
                        'Authorization': 'Bearer ' + API_TOKEN,
                        'Accept': 'application/json'
                    },
                    success: function (response) {
                        const user = response.data;
                        $('#userForm')[0].reset();
                        $('#user_id').val(user.id);
                        $('#name').val(user.name);
                        $('#email').val(user.email);
                        $('#password').val('').prop('required', false);
                        resetPasswordVisibility();
                        $('#phone').val(user.phone ?? '');
                        $('#address').val(user.address ?? '');
                        $('#role').val(user.role ?? 'user');
                        $('#userModalLabel').text('Edit User');
                        $('#userModal').modal('show');
                    },
                    error: function () {
                        toastr.error('Gagal mengambil detail data user.');
                    }
                });
            });

            $('#userForm').submit(function (e) {
                e.preventDefault();

                const id = $('#user_id').val();
                const url = id ? `/api/users/${id}` : '/api/users';
                const method = id ? 'PUT' : 'POST';

                let formData = {
                    name: $('#name').val(),
                    email: $('#email').val(),
                    phone: $('#phone').val(),
                    address: $('#address').val(),
                    role: $('#role').val()
                };

                const passwordVal = $('#password').val();
                if (passwordVal) {
                    formData.password = passwordVal;
                }

                $.ajax({
                    url: url,
                    method: method,
                    data: formData,
                    headers: {
                        'Authorization': 'Bearer ' + API_TOKEN,
                        'Accept': 'application/json'
                    },
                    success: function (response) {
                        $('#userModal').modal('hide');
                        table.ajax.reload(null, false);
                        toastr.success((response && response.message) ? response.message : 'Data user berhasil disimpan.');
                    },
                    error: function (xhr) {
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            const firstError = Object.values(xhr.responseJSON.errors)[0][0];
                            toastr.error(firstError);
                        } else {
                            toastr.error((xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menyimpan data user.');
                        }
                    }
                });
            });

            $('#tabel_user').on('click', '.btn-delete', function () {
                const id = $(this).data('id');

                if (!confirm('Yakin ingin menghapus user ini?')) {
                    return;
                }

                $.ajax({
                    url: `/api/users/${id}`,
                    method: 'DELETE',
                    headers: {
                        'Authorization': 'Bearer ' + API_TOKEN,
                        'Accept': 'application/json'
                    },
                    success: function (response) {
                        table.ajax.reload(null, false);
                        toastr.success((response && response.message) ? response.message : 'User berhasil dihapus.');
                    },
                    error: function (xhr) {
                        toastr.error((xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menghapus user.');
                    }
                });
            });
        });
    </script>
@endsection
