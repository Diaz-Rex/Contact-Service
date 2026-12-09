@props(['activePage'])

@php
    $userinfo = auth()->user();
    $data = $userinfo?->active
        ? App\Models\AuthorityModel::join('table_urls', 'table_urls.id', '=', 'authority.linkName_id')
            ->where('authority.user_id', $userinfo->id)
            ->get(['table_urls.linkName'])
        : collect();

    $checker = false;
    $hasSuperAdmin = false;
    $hasAuthority = false;
    $hasUserManagement = false;
    $hasGuestAdmin = false;
@endphp

@foreach ($data as $item)
    @if ($item->linkName === 'dashboard')
        @php
            $checker = true;
        @endphp
    @endif
    @if ($item->linkName === 'superadmin')
        @php
            $hasSuperAdmin = true;
        @endphp
    @endif
    @if ($item->linkName === 'authority')
        @php
            $hasAuthority = true;
        @endphp
    @endif
    @if ($item->linkName === 'user_management')
        @php
            $hasUserManagement = true;
        @endphp
    @endif
    @if ($item->linkName === 'guest_admin')
        @php
            $hasGuestAdmin = true;
        @endphp
    @endif
@endforeach

@php
    $hasSuperAdminMenu = $hasSuperAdmin && ($hasAuthority || $hasUserManagement);
    $superAdminOpen = ($hasAuthority && $activePage === 'usermanagement.authority')
        || ($hasUserManagement && $activePage === 'usermanagement.index');
    $superAdminItems = implode(' ', array_filter([
        $hasAuthority ? 'sidebarAuthority' : null,
        $hasUserManagement ? 'sidebarUserManagement' : null,
    ]));
@endphp

<aside class="sidenav navbar navbar-vertical navbar-expand-xs fixed-start" id="sidenav-main" aria-label="Main navigation">
    <div class="sidenav-header">
        <div class="sidebar-brand-shell">
            <a class="navbar-brand" href="{{ route('dashboard') }}" aria-label="Service Gomeco dashboard">
                <span class="brand-mark"><i class="fa-solid fa-screwdriver-wrench" aria-hidden="true"></i></span>
                <span class="sidebar-text brand-wordmark">Service Gomeco</span>
            </a>
            <button type="button" class="sidebar-toggle-button" id="closeBtn" title="Collapse sidebar" aria-label="Collapse sidebar">
                <i class="fa-solid fa-angle-left" aria-hidden="true"></i>
            </button>
            <button type="button" class="sidebar-toggle-button" id="openBtn" title="Expand sidebar" aria-label="Expand sidebar">
                <i class="fa-solid fa-bars" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <hr class="horizontal">

    <div class="sidenav-navigation" id="sidenav-collapse-main">
        @if ($checker || $hasGuestAdmin || $hasSuperAdminMenu)
            <p class="sidebar-heading sidebar-text">Workspace</p>
        @endif

        <ul class="navbar-nav">
            {{-- Dashboard --}}
            @if ($checker)
                <li class="nav-item">
                    <a class="nav-link {{ $activePage === 'dashboard' ? 'active' : '' }}"
                        href="{{ route('dashboard') }}" data-mobile-link aria-label="Dashboard"
                        @if ($activePage === 'dashboard') aria-current="page" @endif>
                        <div class="nav-icon"><i class="fa-solid fa-table-columns" aria-hidden="true"></i></div>
                        <span class="nav-link-text sidebar-text">Dashboard</span>
                    </a>
                </li>
            @endif

            {{-- Guest Admin --}}
            @if ($hasGuestAdmin)
                <li class="nav-item">
                    <a class="nav-link {{ $activePage === 'guest-admin.index' ? 'active' : '' }}"
                        href="{{ route('guest-admin.index') }}" data-mobile-link aria-label="Guest Admin"
                        @if ($activePage === 'guest-admin.index') aria-current="page" @endif>
                        <div class="nav-icon"><i class="fa-solid fa-users-gear" aria-hidden="true"></i></div>
                        <span class="nav-link-text sidebar-text">Guest Admin</span>
                    </a>
                </li>
            @endif

            {{-- Super Admin --}}
            @if ($hasSuperAdminMenu)
                <li class="nav-item">
                    <button type="button" class="nav-link sa-toggle div-toggle {{ $superAdminOpen ? 'group-active' : '' }}"
                        aria-controls="{{ $superAdminItems }}" aria-expanded="{{ $superAdminOpen ? 'true' : 'false' }}"
                        aria-label="Super Admin">
                        <div class="nav-icon"><i class="fa-solid fa-user-shield" aria-hidden="true"></i></div>
                        <span class="nav-link-text sidebar-text">Super Admin</span>
                        <i class="fas {{ $superAdminOpen ? 'fa-sort-up' : 'fa-sort-down' }} arrows sidebar-text" aria-hidden="true"></i>
                    </button>
                </li>

                @if ($hasAuthority)
                    <li class="nav-item sa" id="sidebarAuthority" @if (! $superAdminOpen) style="display: none" @endif>
                        <a class="nav-link {{ $activePage === 'usermanagement.authority' ? 'active' : '' }}"
                            href="{{ route('superadmin.authority') }}" aria-label="Authority"
                            @if ($activePage === 'usermanagement.authority') aria-current="page" @endif>
                            <div class="nav-icon"><i class="fas fa-circle-notch" aria-hidden="true"></i></div>
                            <span class="nav-link-text sidebar-text">Authority</span>
                        </a>
                    </li>
                @endif

                @if ($hasUserManagement)
                    <li class="nav-item sa" id="sidebarUserManagement" @if (! $superAdminOpen) style="display: none" @endif>
                        <a class="nav-link {{ $activePage === 'usermanagement.index' ? 'active' : '' }}"
                            href="{{ route('usermanagement.index') }}" aria-label="User Management"
                            @if ($activePage === 'usermanagement.index') aria-current="page" @endif>
                            <div class="nav-icon"><i class="fas fa-circle-notch" aria-hidden="true"></i></div>
                            <span class="nav-link-text sidebar-text">User Management</span>
                        </a>
                    </li>
                @endif

            @endif
            {{-- End Super Admin --}}
        </ul>
    </div>

    <div class="sidebar-footer sidebar-text"><i class="fa-solid fa-building" aria-hidden="true"></i> Gomeco Services</div>
</aside>

@if ($checker || $hasGuestAdmin || $hasSuperAdminMenu)
    <nav class="mobile-bottom-navigation" aria-label="Mobile navigation">
        <div class="mobile-bottom-navigation-track" id="mobileBottomNavigationTrack"></div>
    </nav>
@endif

@if ($hasSuperAdminMenu)
    <section class="offcanvas offcanvas-bottom mobile-submodule-panel" tabindex="-1" id="mobileSubmodulePanel" aria-labelledby="mobileSubmoduleTitle">
        <div class="offcanvas-header">
            <h2 class="offcanvas-title h5 mb-0" id="mobileSubmoduleTitle">Super Admin</h2>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body mobile-submodule-grid" id="mobileSubmoduleGrid"></div>
    </section>
@endif

@push('js')
    <script>
        $(document).ready(function () {
            const sidebar = $('#sidenav-main');
            const superAdminToggle = sidebar.find('.sa-toggle');
            const superAdminItems = sidebar.find('.nav-item.sa');
            const compactKey = 'gomeco.sidebar.compact';
            const motion = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 150;

            function setSuperAdminOpen(open, duration) {
                superAdminToggle.attr('aria-expanded', String(open)).toggleClass('group-active', open);
                superAdminToggle.find('.arrows').toggleClass('fa-sort-up', open).toggleClass('fa-sort-down', !open);

                if (open) {
                    superAdminItems.stop(true, true).fadeIn(duration);
                } else {
                    superAdminItems.stop(true, true).fadeOut(duration);
                }
            }

            function setCompact(compact) {
                sidebar.toggleClass('sidebar_close', compact);

                if (compact) {
                    setSuperAdminOpen(false, 0);
                } else if (superAdminItems.find('[aria-current="page"]').length) {
                    setSuperAdminOpen(true, 0);
                }
            }

            $('#openBtn, #closeBtn').click(function () {
                const compact = this.id === 'closeBtn';
                setCompact(compact);
                localStorage.setItem(compactKey, String(compact));
                $(compact ? '#openBtn' : '#closeBtn').trigger('focus');
            });

            $('.sa-toggle').click(function () {
                if (sidebar.hasClass('sidebar_close')) {
                    sidebar.removeClass('sidebar_close');
                    localStorage.setItem(compactKey, 'false');
                }

                setSuperAdminOpen($(this).attr('aria-expanded') !== 'true', motion);
            });

            const mobileTrack = $('#mobileBottomNavigationTrack');
            const mobileGrid = $('#mobileSubmoduleGrid');

            function mobileLink(link) {
                const mobile = $('<a>').attr('href', link.attr('href'));

                if (link.is('[aria-current="page"]')) {
                    mobile.addClass('active').attr('aria-current', 'page');
                }

                return mobile.append(link.find('.nav-icon i').clone(), $('<span>').text(link.find('.sidebar-text').text()));
            }

            sidebar.find('[data-mobile-link]').each(function () {
                mobileTrack.append(mobileLink($(this)));
            });

            if (superAdminToggle.length) {
                const mobileToggle = $('<button>', {
                    type: 'button',
                    'data-bs-toggle': 'offcanvas',
                    'data-bs-target': '#mobileSubmodulePanel',
                    'aria-controls': 'mobileSubmodulePanel'
                });

                mobileToggle.toggleClass('active', superAdminItems.find('[aria-current="page"]').length > 0);
                mobileToggle.append(superAdminToggle.find('.nav-icon i').clone(), $('<span>').text(superAdminToggle.find('.nav-link-text').text()));
                mobileTrack.append(mobileToggle);

                superAdminItems.find('.nav-link').each(function () {
                    mobileGrid.append(mobileLink($(this)));
                });
            }

            setCompact(localStorage.getItem(compactKey) === 'true');
        });
    </script>
@endpush
