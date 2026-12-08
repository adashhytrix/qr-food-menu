
  <aside class="sidebar" id="sidebar">
    <a class="brand restaurant-brand" href="{{ route('admin.dashboard') }}" title="{{ $currentRestaurant->name }}">
      @if($currentRestaurant->logo)
        <img class="brand-logo" src="{{ asset('storage/'.$currentRestaurant->logo) }}" alt="">
      @else
        <span class="brand-icon"><i class="bi bi-shop" aria-hidden="true"></i></span>
      @endif
      <span class="brand-name">{{ $currentRestaurant->name }}</span>
    </a>
    <nav class="nav-area">
      <a class="side-link {{ Request::is('admin/dashboard*') ? 'active' : '' }} " href="{{ route('admin.dashboard') }}" data-page="Dashboard"><i class="bi bi-house"></i>Dashboard</a>
      <a class="side-link {{ Request::is('admin/orders*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}" data-page="Orders"><i class="bi bi-bar-chart-line"></i>Orders</a>
      {{-- <a class="side-link {{ Request::is('admin/orders*') ? 'active' : '' }}" href="#" data-page="Messages"><i class="bi bi-envelope-paper"></i>Messages</a> --}}
      {{-- <a class="side-link {{ Request::is('admin/kitchen*') ? 'active' : '' }}" href="{{ route('admin.kitchen.index') }}" data-page="Kitchen"><i class="bi bi-fire"></i>Kitchen Display</a> --}}
      <a class="side-link {{ Request::is('admin/staff*') ? 'active' : '' }}" href="{{ route('admin.staff.index') }}" data-page="Staff"><i class="bi bi-people"></i>Staff Management</a>
      <a class="side-link {{ Request::is('admin/tables*') ? 'active' : '' }}" href="{{ route('admin.tables.index') }}" data-page="Tables"><i class="bi bi-layout-wtf"></i>Tables</a>
     
     
      <a class="side-link {{ Request::is('admin/categories*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}" data-page="Categories"><i class="bi bi-tags"></i>Categories</a>
      <a class="side-link {{ Request::is('admin/products*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}" data-page="Products"><i class="bi bi-box"></i>Products</a>
      {{-- <a class="side-link {{ Request::is('admin/reports*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}" data-page="Reports"><i class="bi bi-graph-up"></i>Reports & Analytics</a> --}}
      {{-- <a class="side-link {{ Request::is('admin/reports*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}" data-page="Reports"><i class="bi bi-graph-up"></i>Reports & Analytics</a> --}}
      <a class="side-link {{ Request::is('admin/payments*') ? 'active' : '' }}" href="{{ route('admin.payments.index') }}" data-page="Payments"><i class="bi bi-credit-card"></i>Payments</a>
      {{-- <a class="side-link {{ Request::is('admin/settings*') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}" data-page="Settings"><i class="bi bi-gear"></i>Settings</a> --}}
      {{-- <a class="side-link {{ Request::is('admin/payments*') ? 'active' : '' }}" href="{{ route('admin.payments.index') }}" data-page="Payments"><i class="bi bi-credit-card"></i>Payments</a> --}}
      <a class="side-link {{ Request::is('admin/profile*') ? 'active' : '' }}" href="{{ route('admin.profile.index') }}" data-page="Profile"><i class="bi bi-person"></i>Profile</a>

    
      <form id="logoutForm" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
    @csrf
</form>

<a class="side-link" href="#"
   onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
    <i class="bi bi-box-arrow-right"></i>
    Logout
</a>
  
    </nav>
  </aside>