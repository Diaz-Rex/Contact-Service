<x-layout bodyClass="g-sidenav-show  bg-gray-200">

    <x-navbars.sidebar activePage="dashboard"></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-navbars.navs.auth titlePage="Dashboard"></x-navbars.navs.auth>

        <style>
            #itrtable .dashboard-date { white-space: nowrap; }
        </style>

        <div class="container-fluid py-4 service-content">
            <section class="dashboard-banner">
                <div>
                    <h1>Dashboard</h1>
                    <p>Welcome, {{ $userinfo->name }}.</p>
                </div>
                <span class="dashboard-banner-icon" aria-hidden="true"><i class="fa-solid fa-screwdriver-wrench"></i></span>
            </section>

            @if ($canViewUsers || $canViewAuthority)
                @include('dashboard.superadmin.summary')
                @if ($canViewUsers)
                    @include('dashboard.superadmin.recent-users')
                @endif
            @else
                <section class="service-panel">
                    <div class="service-panel-header"><h2>Your account</h2></div>
                    <div class="service-panel-body">
                        <dl class="account-details mb-0">
                            <div><dt>Name</dt><dd>{{ $userinfo->name }}</dd></div>
                            <div><dt>Email</dt><dd>{{ $userinfo->email }}</dd></div>
                            <div><dt>Status</dt><dd><span class="service-badge service-badge-active">Active</span></dd></div>
                            @if ($data->isNotEmpty())
                                <div><dt>Assigned authority</dt><dd>{{ $data->pluck('linkName')->implode(', ') }}</dd></div>
                            @endif
                        </dl>
                    </div>
                </section>
            @endif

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

                @if ($canViewUsers)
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
                            pageLength: 10,
                            order: [[3, 'desc']],
                            dom: 'frtip',
                            ajax: {
                                url: @json(route('dashboard')),
                                type: 'POST',
                                data: { getting: 'recent_users' },
                                error: function (xhr) {
                                    AppToast.error(xhr.responseJSON?.message || 'Could not load recent users.');
                                }
                            },
                            columns: [
                                { data: 'name', name: 'name' },
                                { data: 'email', name: 'email' },
                                { data: 'status', name: 'active', searchable: false },
                                { data: 'created_dateText', name: 'created_at', searchable: false, className: 'dashboard-date' }
                            ]
                        });
                    });

                    $('#refreshUsers').click(function () {
                        $('#proceed').click();
                    });

                    $('#proceed').click();
                @endif
            });
        </script>
    @endpush
</x-layout>
