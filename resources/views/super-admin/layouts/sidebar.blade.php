<aside class="sidebar" id="sidebar">

    <button type="button" id="closeSidebar">☰</button>

    <div id="sidebarContent">

        <h4 class="sidebar-text mb-4">My Dashboard</h4>

        <ul class="nav flex-column gap-3">

            <li class="nav-item {{ request()->routeIs('super-admin.dashboard') ? 'active' : '' }}">
                <a href="{{ route('super-admin.dashboard') }}" class="nav-link">
                    <span>🏠</span>
                    <span class="sidebar-text">Dashboard</span>
                </a>
            </li>

            <li class="nav-item {{ request()->routeIs('super-admin.restaurants.*') ? 'active' : '' }}">
                <a href="{{ route('super-admin.restaurants.index') }}" class="nav-link">
                    <span>🏢</span>
                    <span class="sidebar-text">Manage Restaurants</span>
                </a>
            </li>

            <li class="nav-item {{ request()->routeIs('super-admin.plans.*') ? 'active' : '' }}">
                <a href="{{ route('super-admin.plans.index') }}" class="nav-link">
                    <span>📦</span>
                    <span class="sidebar-text">Manage Plans</span>
                </a>
            </li>

            <li class="nav-item {{ request()->routeIs('super-admin.subscriptions.*') ? 'active' : '' }}">
                <a href="{{ route('super-admin.subscriptions.index') }}" class="nav-link">
                    <span>📋</span>
                    <span class="sidebar-text">Manage Subscriptions</span>
                </a>
            </li>

            <li class="nav-item {{ request()->routeIs('super-admin.subscription-payments.*') ? 'active' : '' }}">
                <a href="{{ route('super-admin.subscription-payments.index') }}" class="nav-link">
                    <span>💳</span>
                    <span class="sidebar-text">Subscription Payments</span>
                </a>
            </li>

        </ul>

    </div>
</aside>