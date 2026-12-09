<aside class="sidebar" id="sidebar" aria-label="Restaurant administration">
    <a class="brand restaurant-brand" href="{{ route('admin.dashboard') }}" title="{{ $currentRestaurant->name }}">
        @if($currentRestaurant->logo)
            <img class="brand-logo" src="{{ asset('storage/'.$currentRestaurant->logo) }}" alt="">
        @else
            <span class="brand-icon"><i class="bi bi-shop" aria-hidden="true"></i></span>
        @endif
        <span class="brand-name">{{ $currentRestaurant->name }}</span>
    </a>

    <nav class="nav-area" aria-label="Main navigation">
        <span class="nav-heading">Workspace</span>
        <a class="side-link {{ Request::is('admin/dashboard*') ? 'active' : '' }}"
           href="{{ route('admin.dashboard') }}"
           @if(Request::is('admin/dashboard*')) aria-current="page" @endif>
            <i class="bi bi-grid-1x2" aria-hidden="true"></i><span>Dashboard</span>
        </a>
        <a class="side-link {{ Request::is('admin/orders*') ? 'active' : '' }}"
           href="{{ route('admin.orders.index') }}"
           @if(Request::is('admin/orders*')) aria-current="page" @endif>
            <i class="bi bi-receipt" aria-hidden="true"></i><span>Orders</span>
        </a>
        @if($hasPlanFeature('Kitchen Display'))
            <a class="side-link {{ Request::is('admin/kitchen*') ? 'active' : '' }}"
               href="{{ route('admin.kitchen.index') }}"
               @if(Request::is('admin/kitchen*')) aria-current="page" @endif>
                <i class="bi bi-fire" aria-hidden="true"></i><span>Kitchen Display</span>
            </a>
        @endif

        <span class="nav-heading">Restaurant</span>
        <a class="side-link {{ Request::is('admin/categories*') ? 'active' : '' }}"
           href="{{ route('admin.categories.index') }}"
           @if(Request::is('admin/categories*')) aria-current="page" @endif>
            <i class="bi bi-tags" aria-hidden="true"></i><span>Categories</span>
        </a>
        <a class="side-link {{ Request::is('admin/products*') ? 'active' : '' }}"
           href="{{ route('admin.products.index') }}"
           @if(Request::is('admin/products*')) aria-current="page" @endif>
            <i class="bi bi-egg-fried" aria-hidden="true"></i><span>Products</span>
        </a>
        <a class="side-link {{ Request::is('admin/tables*') ? 'active' : '' }}"
           href="{{ route('admin.tables.index') }}"
           @if(Request::is('admin/tables*')) aria-current="page" @endif>
            <i class="bi bi-grid-3x3-gap" aria-hidden="true"></i><span>Tables &amp; QR codes</span>
        </a>
        <a class="side-link {{ Request::is('admin/staff*') ? 'active' : '' }}"
           href="{{ route('admin.staff.index') }}"
           @if(Request::is('admin/staff*')) aria-current="page" @endif>
            <i class="bi bi-people" aria-hidden="true"></i><span>Staff</span>
        </a>

        <span class="nav-heading">Finance</span>
        <a class="side-link {{ Request::is('admin/payments*') ? 'active' : '' }}"
           href="{{ route('admin.payments.index') }}"
           @if(Request::is('admin/payments*')) aria-current="page" @endif>
            <i class="bi bi-credit-card" aria-hidden="true"></i><span>Payments</span>
        </a>
        @if($hasPlanFeature('Reports'))
            <a class="side-link {{ Request::is('admin/reports*') ? 'active' : '' }}"
               href="{{ route('admin.reports.index') }}"
               @if(Request::is('admin/reports*')) aria-current="page" @endif>
                <i class="bi bi-graph-up" aria-hidden="true"></i><span>Reports</span>
            </a>
        @endif

        <span class="nav-heading">Account</span>
        <a class="side-link {{ Request::is('admin/profile*') ? 'active' : '' }}"
           href="{{ route('admin.profile.index') }}"
           @if(Request::is('admin/profile*')) aria-current="page" @endif>
            <i class="bi bi-shop-window" aria-hidden="true"></i><span>Restaurant profile</span>
        </a>

        <form class="logout-form" action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="side-link side-button">
                <i class="bi bi-box-arrow-right" aria-hidden="true"></i><span>Sign out</span>
            </button>
        </form>
    </nav>
</aside>
