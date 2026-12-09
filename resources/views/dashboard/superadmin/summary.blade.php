<div class="row g-3 mb-4">
    @if ($canViewUsers)
    <div class="col-6 col-xl-3">
        <a class="summary-card" href="{{ route('usermanagement.index') }}">
            <span class="summary-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></span>
            <span class="summary-label">Total users</span>
            <strong>{{ number_format($summary['users']) }}</strong>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <a class="summary-card" href="{{ route('usermanagement.index', ['active' => 1]) }}">
            <span class="summary-icon summary-icon-green"><i class="fa-solid fa-user-check" aria-hidden="true"></i></span>
            <span class="summary-label">Active users</span>
            <strong>{{ number_format($summary['active']) }}</strong>
        </a>
    </div>
    @endif
    @if ($canViewAuthority)
    <div class="col-6 col-xl-3">
        <a class="summary-card" href="{{ route('superadmin.authority', ['tab' => 'links']) }}">
            <span class="summary-icon summary-icon-amber"><i class="fa-solid fa-key" aria-hidden="true"></i></span>
            <span class="summary-label">Access links</span>
            <strong>{{ number_format($summary['links']) }}</strong>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <a class="summary-card" href="{{ route('superadmin.authority') }}">
            <span class="summary-icon summary-icon-blue"><i class="fa-solid fa-user-shield" aria-hidden="true"></i></span>
            <span class="summary-label">Users with authority</span>
            <strong>{{ number_format($summary['assigned']) }}</strong>
        </a>
    </div>
    @endif
</div>
