<x-layout bodyClass="g-sidenav-show  bg-gray-200">

    <x-navbars.sidebar activePage="usermanagement.index"></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-navbars.navs.auth titlePage="User Management" section="Super Admin"></x-navbars.navs.auth>

        <style>
            #itrtable .user-email {
                overflow-wrap: anywhere;
                min-width: 12rem;
            }
        </style>

        <div class="container-fluid py-4 service-content">
            <header class="service-page-heading">
                <div>
                    <h1>User Management</h1>
                    <p>Create accounts and manage user status.</p>
                </div>
                <button type="button" class="btn btn-service" id="addUser"><i class="fa-solid fa-user-plus me-2"
                        aria-hidden="true"></i>Add user</button>
            </header>

            <section class="service-panel" aria-labelledby="usersTitle">
                <div class="service-panel-header">
                    <h2 id="usersTitle">Users</h2>
                    <div class="service-table-tools">
                        <label for="filterActive" class="visually-hidden">Account status</label>
                        <select id="filterActive" class="form-select">
                            <option value="">All statuses</option>
                            <option value="1" @selected(request('active') === '1')>Active</option>
                            <option value="0" @selected(request('active') === '0')>Inactive</option>
                        </select>
                        <button type="button" class="btn btn-service-outline" id="refreshUsers"><i
                                class="fa-solid fa-rotate me-2" aria-hidden="true"></i>Refresh</button>
                    </div>
                </div>
                <div class="service-panel-body table-responsive">
                    <button type="button" id="proceed" hidden>Refresh</button>
                    <table class="table table-hover styled-table w-100" id="itrtable" aria-labelledby="usersTitle">
                        <thead>
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Status</th>
                                <th scope="col">Created</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </section>

            @include('pages.user.modal.user')
            <x-footers.auth></x-footers.auth>
        </div>
    </main>
    <x-plugins></x-plugins>

    @push('js')
        <script>
            $(document).ready(function () {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                const endpoint = @json(route('usermanagement.index'));
                const modal = bootstrap.Modal.getOrCreateInstance('#userModal');
                const form = $('#userForm');

                $('#proceed').click(function () {
                    if ($.fn.DataTable.isDataTable('#itrtable')) {
                        var table = $('#itrtable').DataTable();
                        table.destroy();
                    }

                    $('#itrtable').DataTable({
                        processing: true,
                        serverSide: true,
                        deferRender: true,
                        searchDelay: 500,
                        autoWidth: false,
                        pageLength: 25,
                        order: [[0, 'asc']],
                        dom: 'frtip',
                        ajax: {
                            url: endpoint,
                            type: 'POST',
                            data: function (request) {
                                request.getting = 'users';
                                request.filter_active = $('#filterActive').val();
                            },
                            error: function (xhr) {
                                AppToast.error(xhr.responseJSON?.message || 'Could not load users.');
                            }
                        },
                        columns: [
                            { data: 'name', name: 'name' },
                            { data: 'email', name: 'email', className: 'user-email' },
                            { data: 'status', name: 'active', searchable: false },
                            { data: 'created_dateText', name: 'created_at', searchable: false },
                            { data: 'action', name: 'action', orderable: false, searchable: false }
                        ]
                    });
                });

                $('#filterActive').change(function () { $('#proceed').click(); });
                $('#refreshUsers').click(function () { $('#proceed').click(); });

                function openUser(user) {
                    form[0].reset();
                    $('#userFormError').addClass('d-none').text('');
                    $('#userModalTitle').text(user ? 'Edit user' : 'Add user');
                    form.find('[name="type"]').val(user ? 'update_user' : 'create_user');
                    form.find('[name="id"]').val(user?.id ?? '');
                    $('#userName').val(user?.name ?? '');
                    $('#userEmail').val(user?.email ?? '');
                    $('#userPassword, #userPasswordConfirmation').prop('required', !user);
                    $('#passwordHint').text(user ? 'Leave blank to keep the current password.' : 'Use at least 8 characters.');
                    modal.show();
                }

                $('#addUser').click(function () { openUser(null); });

                $('#itrtable').on('click', '.edit-user', function () {
                    const button = $(this).prop('disabled', true);
                    $.post(endpoint, { type: 'get_user', id: button.data('id') })
                        .done(openUser)
                        .fail(function (xhr) { AppToast.error(xhr.responseJSON?.message || 'Could not load this user.'); })
                        .always(function () { button.prop('disabled', false); });
                });

                form.on('submit', function (event) {
                    event.preventDefault();
                    $('#userFormError').addClass('d-none');
                    $('#saveUser').prop('disabled', true);

                    $.post(endpoint, form.serialize())
                        .done(function (response) {
                            modal.hide();
                            AppToast.success(response.message);
                            $('#proceed').click();
                        })
                        .fail(function (xhr) {
                            const errors = Object.values(xhr.responseJSON?.errors || {}).flat();
                            $('#userFormError').text(errors.join(' ') || xhr.responseJSON?.message || 'Could not save the user.').removeClass('d-none');
                        })
                        .always(function () { $('#saveUser').prop('disabled', false); });
                });

                $('#itrtable').on('click', '.toggle-user', async function () {
                    const button = $(this);
                    const activate = button.data('type') === 'enable';
                    const action = activate ? 'Activate' : 'Deactivate';
                    const result = await Swal.fire({
                        titleText: action + ' user?',
                        text: button.attr('data-name'),
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: action,
                        confirmButtonColor: activate ? '#087a69' : '#bb2d3b'
                    });

                    if (!result.isConfirmed) return;

                    button.prop('disabled', true);
                    $.post(endpoint, { type: button.data('type'), id: button.data('id') })
                        .done(function (response) {
                            AppToast.success(response.message);
                            $('#proceed').click();
                        })
                        .fail(function (xhr) { AppToast.error(xhr.responseJSON?.message || 'Could not update the user status.'); })
                        .always(function () { button.prop('disabled', false); });
                });

                $('#proceed').click();
            });
        </script>
    @endpush
</x-layout>