@props(['titlePage', 'section' => 'Workspace'])

<nav class="navbar service-topbar" aria-label="Page navigation">
    <div class="service-breadcrumb">
        <span>{{ $section }}</span>
        <i class="fa-solid fa-angle-right" aria-hidden="true"></i>
        <strong>{{ $titlePage }}</strong>
    </div>

    <div class="dropdown">
        <button class="account-button" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu">
            <span class="account-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="account-name">{{ auth()->user()->name }}</span>
            <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
        </button>
        <div class="dropdown-menu dropdown-menu-end account-menu">
            <div class="account-identity"><strong>{{ auth()->user()->name }}</strong><span>{{ auth()->user()->email }}</span></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item"><i class="fa-solid fa-arrow-right-from-bracket me-2" aria-hidden="true"></i> Sign out</button>
            </form>
        </div>
    </div>
</nav>
