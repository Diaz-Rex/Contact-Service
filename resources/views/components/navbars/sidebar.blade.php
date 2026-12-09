@props(['activePage'])

@php
    $superAdminOpen = in_array($activePage, ['usermanagement.authority', 'usermanagement.index'], true);
    $canViewDashboard = auth()->user()->can('dashboard');
    $canViewAuthority = auth()->user()->can('authority');
    $canViewUserManagement = auth()->user()->can('user_management');
    $hasSuperAdminMenu = $canViewAuthority || $canViewUserManagement;
@endphp

<aside class="sidenav navbar navbar-vertical navbar-expand-xs fixed-start" id="sidenav-main" aria-label="Main navigation">
    <div class="sidenav-header sidebar-brand-shell">
        <a class="navbar-brand" href="{{ route('dashboard') }}" aria-label="Service Gomeco dashboard">
            <span class="brand-mark"><i class="fa-solid fa-screwdriver-wrench" aria-hidden="true"></i></span>
            <span class="sidebar-text brand-wordmark">Service Gomeco</span>
        </a>
        <button type="button" class="sidebar-toggle-button" id="sidebarToggle" aria-label="Toggle compact sidebar" aria-pressed="false">
            <i class="fa-solid fa-angles-left" aria-hidden="true"></i>
        </button>
    </div>

    <div id="sidenav-collapse-main" class="sidenav-navigation">
        <p class="sidebar-heading sidebar-text">Workspace</p>

        <ul class="navbar-nav">
            @if ($canViewDashboard)
            <li class="nav-item">
                <a class="nav-link {{ $activePage === 'dashboard' ? 'active' : '' }}" href="{{ route('dashboard') }}"
                    aria-label="Dashboard" @if ($activePage === 'dashboard') aria-current="page" @endif>
                    <span class="nav-icon"><i class="fa-solid fa-table-columns" aria-hidden="true"></i></span>
                    <span class="nav-link-text sidebar-text">Dashboard</span>
                </a>
            </li>
            @endif

            @if ($hasSuperAdminMenu)
                <li class="nav-item superadmin-group">
                    <button type="button" class="nav-link sa-toggle div-toggle {{ $superAdminOpen ? 'group-active' : '' }}"
                        data-bs-toggle="collapse" data-bs-target="#superAdminModules" aria-controls="superAdminModules"
                        aria-expanded="{{ $superAdminOpen ? 'true' : 'false' }}" aria-label="Super Admin">
                        <span class="nav-icon"><i class="fa-solid fa-user-shield" aria-hidden="true"></i></span>
                        <span class="nav-link-text sidebar-text">Super Admin</span>
                        <i class="fa-solid fa-chevron-down arrows sidebar-text" aria-hidden="true"></i>
                    </button>

                    <ul class="navbar-nav sidebar-submenu collapse {{ $superAdminOpen ? 'show' : '' }}" id="superAdminModules">
                        @if ($canViewAuthority)
                        <li class="nav-item sa">
                            <a class="nav-link {{ $activePage === 'usermanagement.authority' ? 'active' : '' }}"
                                href="{{ route('superadmin.authority') }}" aria-label="Authority"
                                @if ($activePage === 'usermanagement.authority') aria-current="page" @endif>
                                <span class="nav-icon"><i class="fa-solid fa-key" aria-hidden="true"></i></span>
                                <span class="nav-link-text sidebar-text">Authority</span>
                            </a>
                        </li>
                        @endif
                        @if ($canViewUserManagement)
                        <li class="nav-item sa">
                            <a class="nav-link {{ $activePage === 'usermanagement.index' ? 'active' : '' }}"
                                href="{{ route('usermanagement.index') }}" aria-label="User Management"
                                @if ($activePage === 'usermanagement.index') aria-current="page" @endif>
                                <span class="nav-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></span>
                                <span class="nav-link-text sidebar-text">User Management</span>
                            </a>
                        </li>
                        @endif
                    </ul>
                </li>
            @endif
        </ul>
    </div>

    <div class="sidebar-footer sidebar-text"><i class="fa-solid fa-building" aria-hidden="true"></i> Gomeco Services</div>
</aside>

@if ($canViewDashboard || $hasSuperAdminMenu)
<nav class="mobile-bottom-navigation" aria-label="Mobile navigation">
    @if ($canViewDashboard)
    <a href="{{ route('dashboard') }}" class="{{ $activePage === 'dashboard' ? 'active' : '' }}"
        @if ($activePage === 'dashboard') aria-current="page" @endif>
        <i class="fa-solid fa-table-columns" aria-hidden="true"></i><span>Dashboard</span>
    </a>
    @endif
    @if ($hasSuperAdminMenu)
        <button type="button" class="{{ $superAdminOpen ? 'active' : '' }}" data-bs-toggle="offcanvas"
            data-bs-target="#mobileSubmodulePanel" aria-controls="mobileSubmodulePanel">
            <i class="fa-solid fa-user-shield" aria-hidden="true"></i><span>Super Admin</span>
        </button>
    @endif
</nav>
@endif

@if ($hasSuperAdminMenu)
    <section class="offcanvas offcanvas-bottom mobile-submodule-panel" tabindex="-1" id="mobileSubmodulePanel" aria-labelledby="mobileSubmoduleTitle">
        <div class="offcanvas-header">
            <h2 class="offcanvas-title h5 mb-0" id="mobileSubmoduleTitle">Super Admin</h2>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body mobile-submodule-grid">
            @if ($canViewAuthority)
            <a href="{{ route('superadmin.authority') }}" @if ($activePage === 'usermanagement.authority') aria-current="page" @endif>
                <i class="fa-solid fa-key" aria-hidden="true"></i> Authority
            </a>
            @endif
            @if ($canViewUserManagement)
            <a href="{{ route('usermanagement.index') }}" @if ($activePage === 'usermanagement.index') aria-current="page" @endif>
                <i class="fa-solid fa-users" aria-hidden="true"></i> User Management
            </a>
            @endif
        </div>
    </section>
@endif

@push('js')
    <script>
        $(document).ready(function () {
            const sidebar = $('#sidenav-main');
            const compact = $('#sidebarToggle');

            function setCompact(value) {
                sidebar.toggleClass('sidebar_close', value);
                compact.attr('aria-pressed', String(value));
            }

            setCompact(localStorage.getItem('gomeco.sidebar.compact') === 'true');

            compact.on('click', function () {
                const value = !sidebar.hasClass('sidebar_close');
                setCompact(value);
                localStorage.setItem('gomeco.sidebar.compact', String(value));
            });
        });
    </script>
@endpush
