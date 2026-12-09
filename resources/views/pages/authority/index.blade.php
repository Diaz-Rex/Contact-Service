<x-layout bodyClass="g-sidenav-show  bg-gray-200">

    <x-navbars.sidebar activePage="usermanagement.authority"></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-navbars.navs.auth titlePage="Authority" section="Super Admin"></x-navbars.navs.auth>

        <style>
            #accessOptions .access-option { min-width: 0; overflow-wrap: anywhere; }
        </style>

        @php($showLinks = request('tab') === 'links')

        <div class="container-fluid py-4 service-content">
            <header class="service-page-heading">
                <div><h1>Authority</h1><p>Assign access links to Service Gomeco users.</p></div>
                <button type="button" class="btn btn-service" id="addLink"><i class="fa-solid fa-plus me-2" aria-hidden="true"></i>Add access link</button>
            </header>

            <ul class="nav nav-tabs service-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link {{ $showLinks ? '' : 'active' }}" id="authorityUsersTab" data-bs-toggle="tab"
                        data-bs-target="#authorityUsersPane" role="tab" aria-controls="authorityUsersPane" aria-selected="{{ $showLinks ? 'false' : 'true' }}">User access</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link {{ $showLinks ? 'active' : '' }}" id="authorityLinksTab" data-bs-toggle="tab"
                        data-bs-target="#authorityLinksPane" role="tab" aria-controls="authorityLinksPane" aria-selected="{{ $showLinks ? 'true' : 'false' }}">Access links</button>
                </li>
            </ul>

            <div class="tab-content">
                <section class="service-panel tab-pane {{ $showLinks ? '' : 'show active' }}" id="authorityUsersPane" role="tabpanel" aria-labelledby="authorityUsersTab">
                    <div class="service-panel-header">
                        <h2 id="userAccessTitle">User access</h2>
                        <button type="button" class="btn btn-service-outline" id="refreshAccess"><i class="fa-solid fa-rotate me-2" aria-hidden="true"></i>Refresh</button>
                    </div>
                    <div class="service-panel-body table-responsive">
                        <button type="button" id="proceed" hidden>Refresh</button>
                        <table class="table table-hover styled-table w-100" id="itrtable" aria-labelledby="userAccessTitle">
                            <thead>
                                <tr><th scope="col">Name</th><th scope="col">Email</th><th scope="col">Status</th><th scope="col">Access links</th><th scope="col">Actions</th></tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </section>

                <section class="service-panel tab-pane {{ $showLinks ? 'show active' : '' }}" id="authorityLinksPane" role="tabpanel" aria-labelledby="authorityLinksTab">
                    <div class="service-panel-header">
                        <h2 id="accessLinksTitle">Access links</h2>
                        <button type="button" class="btn btn-service-outline" id="refreshLinks"><i class="fa-solid fa-rotate me-2" aria-hidden="true"></i>Refresh</button>
                    </div>
                    <div class="service-panel-body table-responsive">
                        <button type="button" id="proceed_links" hidden>Refresh</button>
                        <table class="table table-hover styled-table w-100" id="itrtable_links" aria-labelledby="accessLinksTitle">
                            <thead><tr><th scope="col">Link name</th></tr></thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </section>
            </div>

            @include('pages.authority.modal.access')
            @include('pages.authority.modal.link')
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

                const endpoint = @json(route('superadmin.authority'));
                const accessModal = bootstrap.Modal.getOrCreateInstance('#accessModal');
                const linkModal = bootstrap.Modal.getOrCreateInstance('#linkModal');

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
                            data: { getting: 'employee' },
                            error: function (xhr) {
                                AppToast.error(xhr.responseJSON?.message || 'Could not load user access.');
                            }
                        },
                        columns: [
                            { data: 'name', name: 'name' },
                            { data: 'email', name: 'email' },
                            { data: 'status', name: 'active', searchable: false },
                            { data: 'authority_links_count', name: 'authority_links_count', searchable: false },
                            { data: 'action', name: 'action', orderable: false, searchable: false }
                        ]
                    });
                });

                $('#proceed_links').click(function () {
                    if ($.fn.DataTable.isDataTable('#itrtable_links')) {
                        var table = $('#itrtable_links').DataTable();
                        table.destroy();
                    }

                    $('#itrtable_links').DataTable({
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
                            data: { getting: 'url' },
                            error: function (xhr) {
                                AppToast.error(xhr.responseJSON?.message || 'Could not load access links.');
                            }
                        },
                        columns: [{ data: 'linkName', name: 'linkName' }]
                    });
                });

                $('#refreshAccess').click(function () { $('#proceed').click(); });
                $('#refreshLinks').click(function () { $('#proceed_links').click(); });
                $('#authorityUsersTab').on('shown.bs.tab', function () { $('#proceed').click(); });
                $('#authorityLinksTab').on('shown.bs.tab', function () { $('#proceed_links').click(); });

                $('#itrtable').on('click', '.edit-access', function () {
                    const button = $(this).prop('disabled', true);
                    const id = button.data('id');

                    $.post(endpoint, { type: 'user_access', id: id })
                        .done(function (response) {
                            const options = $('#accessOptions').empty();
                            const assigned = new Set(response.assigned.map(String));
                            const lockedLinks = new Set(response.locked.map(String));

                            $('#accessForm [name="id"]').val(id);
                            $('#accessUser').text(response.name);
                            $('#accessError').addClass('d-none').text('');
                            $('#accessSearch').val('');
                            $('#ownAdminHint').prop('hidden', !lockedLinks.size);

                            response.links.forEach(function (link) {
                                const locked = lockedLinks.has(String(link.id));
                                const input = $('<input>', {
                                    type: 'checkbox', name: 'linkName_ids[]', value: link.id, class: 'form-check-input'
                                }).prop('checked', locked || assigned.has(String(link.id))).prop('disabled', locked);

                                $('<label>', { class: 'access-option' })
                                    .append(input, $('<span>').text(link.linkName)).appendTo(options);
                            });

                            $('#accessSearch').trigger('input');
                            accessModal.show();
                        })
                        .fail(function (xhr) { AppToast.error(xhr.responseJSON?.message || 'Could not load this user’s access.'); })
                        .always(function () { button.prop('disabled', false); });
                });

                $('#accessSearch').on('input', function () {
                    const query = $(this).val().trim().toLowerCase();
                    let matches = 0;

                    $('#accessOptions .access-option').each(function () {
                        const match = $(this).text().toLowerCase().includes(query);
                        $(this).prop('hidden', !match);
                        if (match) matches++;
                    });

                    $('#accessEmpty').prop('hidden', matches > 0);
                });

                $('#accessForm').submit(function (event) {
                    event.preventDefault();
                    $('#accessError').addClass('d-none');
                    $('#saveAccess').prop('disabled', true);

                    $.post(endpoint, $(this).serialize())
                        .done(function (response) {
                            accessModal.hide();
                            AppToast.success(response.message);
                            $('#proceed').click();
                        })
                        .fail(function (xhr) {
                            const errors = Object.values(xhr.responseJSON?.errors || {}).flat();
                            $('#accessError').text(errors.join(' ') || xhr.responseJSON?.message || 'Could not save access.').removeClass('d-none');
                        })
                        .always(function () { $('#saveAccess').prop('disabled', false); });
                });

                $('#addLink').click(function () {
                    $('#linkForm')[0].reset();
                    $('#linkError').addClass('d-none').text('');
                    linkModal.show();
                });

                $('#linkForm').submit(function (event) {
                    event.preventDefault();
                    $('#linkError').addClass('d-none');
                    $('#saveLink').prop('disabled', true);

                    $.post(endpoint, $(this).serialize())
                        .done(function (response) {
                            linkModal.hide();
                            AppToast.success(response.message);

                            if ($('#authorityLinksTab').hasClass('active')) {
                                $('#proceed_links').click();
                            } else {
                                bootstrap.Tab.getOrCreateInstance('#authorityLinksTab').show();
                            }
                        })
                        .fail(function (xhr) {
                            const errors = Object.values(xhr.responseJSON?.errors || {}).flat();
                            $('#linkError').text(errors.join(' ') || xhr.responseJSON?.message || 'Could not add the access link.').removeClass('d-none');
                        })
                        .always(function () { $('#saveLink').prop('disabled', false); });
                });

                if ($('#authorityLinksTab').hasClass('active')) {
                    $('#proceed_links').click();
                } else {
                    $('#proceed').click();
                }
            });
        </script>
    @endpush
</x-layout>
