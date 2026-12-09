<nav class="staff-navigation" aria-label="Staff tools">
    <span class="staff-nav-label">Workspace</span>

    <a href="{{ route('staff.dashboard') }}"
       class="staff-nav-link {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2" aria-hidden="true"></i>
        <span>Overview</span>
    </a>

    @if(in_array(auth('staff')->user()->role, ['manager', 'kitchen'], true) && $staffKitchenEnabled)
        <a href="{{ route('staff.kitchen') }}"
           class="staff-nav-link {{ request()->routeIs('staff.kitchen*') ? 'active' : '' }}">
            <i class="bi bi-fire" aria-hidden="true"></i>
            <span>Kitchen display</span>
        </a>
    @endif

    @if(in_array(auth('staff')->user()->role, ['manager', 'waiter'], true))
        <a href="{{ route('staff.waiter.index') }}"
           class="staff-nav-link {{ request()->routeIs('staff.waiter.*') ? 'active' : '' }}">
            <i class="bi bi-table" aria-hidden="true"></i>
            <span>Floor service</span>
        </a>
    @endif
</nav>
