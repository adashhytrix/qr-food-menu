@php
    $staffMember = auth('staff')->user();
    $staffRestaurant = $staffMember?->restaurant;
    $staffRestaurant?->loadMissing('currentSubscription.plan');
    $staffSubscription = $staffRestaurant?->currentSubscription;
    $staffKitchenEnabled = $staffSubscription
        && $staffSubscription->isValid()
        && $staffSubscription->plan
        && collect($staffSubscription->plan->features ?? [])->contains(
            fn ($feature) => \Illuminate\Support\Str::slug($feature) === \Illuminate\Support\Str::slug('Kitchen Display')
        );
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Staff Workspace · '.$staffRestaurant->name)</title>
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/staff.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="staff-body">
    <aside class="staff-sidebar" id="staffSidebar" aria-label="Staff navigation">
        <a class="staff-brand" href="{{ route('staff.dashboard') }}">
            @if($staffRestaurant->logo)
                <img src="{{ asset('storage/'.$staffRestaurant->logo) }}" alt="" class="staff-brand-logo">
            @else
                <span class="staff-brand-mark" aria-hidden="true">
                    {{ mb_strtoupper(mb_substr($staffRestaurant->name, 0, 1)) }}
                </span>
            @endif
            <span class="staff-brand-copy">
                <strong>{{ $staffRestaurant->name }}</strong>
                <small>Staff workspace</small>
            </span>
        </a>

        @include('staff.layouts.sidebar')

        <div class="staff-sidebar-footer">
            <div class="staff-user-summary">
                <span class="staff-user-avatar" aria-hidden="true">
                    {{ mb_strtoupper(mb_substr($staffMember->name, 0, 1)) }}
                </span>
                <span class="staff-user-copy">
                    <strong>{{ $staffMember->name }}</strong>
                    <small>{{ ucfirst($staffMember->role) }}</small>
                </span>
            </div>
            <form method="POST" action="{{ route('staff.logout') }}">
                @csrf
                <button class="staff-nav-link staff-logout" type="submit">
                    <i class="bi bi-box-arrow-left" aria-hidden="true"></i>
                    <span>Sign out</span>
                </button>
            </form>
        </div>
    </aside>

    <button class="staff-sidebar-overlay" id="staffSidebarOverlay" type="button"
            aria-label="Close navigation" tabindex="-1"></button>

    <div class="staff-main">
        <header class="staff-topbar">
            <button type="button" class="staff-menu-toggle" id="staffMenuToggle"
                    aria-label="Open menu" aria-controls="staffSidebar" aria-expanded="false">
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>
            <div class="staff-topbar-label">
                <span>Restaurant operations</span>
                <strong>{{ $staffRestaurant->name }}</strong>
            </div>
            <span class="staff-role-pill">{{ ucfirst($staffMember->role) }}</span>
        </header>

        <main class="staff-content">
            @if(session('success'))
                <div class="alert alert-success staff-flash" role="status">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger staff-flash" role="alert">{{ session('error') }}</div>
            @endif
            @yield('content')
        </main>
    </div>

    <script>
        const staffSidebar = document.getElementById('staffSidebar');
        const staffOverlay = document.getElementById('staffSidebarOverlay');
        const staffMenuToggle = document.getElementById('staffMenuToggle');
        const staffMobileQuery = window.matchMedia('(max-width: 900px)');

        function setStaffMenuOpen(isOpen) {
            const shouldOpen = isOpen && staffMobileQuery.matches;
            const wasOpen = staffSidebar.classList.contains('is-open');
            staffSidebar.classList.toggle('is-open', shouldOpen);
            staffOverlay.classList.toggle('is-visible', shouldOpen);
            staffMenuToggle.setAttribute('aria-expanded', String(shouldOpen));
            staffMenuToggle.setAttribute('aria-label', shouldOpen ? 'Close menu' : 'Open menu');
            staffSidebar.inert = staffMobileQuery.matches && !shouldOpen;
            staffSidebar.setAttribute('aria-hidden', String(staffMobileQuery.matches && !shouldOpen));

            if (shouldOpen && !wasOpen) {
                staffSidebar.querySelector('.staff-nav-link')?.focus();
            } else if (!shouldOpen && wasOpen) {
                staffMenuToggle.focus();
            }
        }

        setStaffMenuOpen(false);
        staffMenuToggle.addEventListener('click', () => {
            setStaffMenuOpen(!staffSidebar.classList.contains('is-open'));
        });
        staffOverlay.addEventListener('click', () => setStaffMenuOpen(false));
        staffSidebar.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setStaffMenuOpen(false));
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') setStaffMenuOpen(false);
        });
        staffMobileQuery.addEventListener('change', () => setStaffMenuOpen(false));
    </script>
    @stack('scripts')
</body>
</html>
