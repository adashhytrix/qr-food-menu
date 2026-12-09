@php
    $currentRestaurant = auth('web')->user()->restaurant;
    $currentRestaurant?->loadMissing('currentSubscription.plan');
    $currentPlanFeatures = $currentRestaurant?->currentSubscription?->plan?->features ?? [];
    $hasPlanFeature = fn (string $feature) => collect($currentPlanFeatures)->contains(
        fn ($item) => \Illuminate\Support\Str::slug($item) === \Illuminate\Support\Str::slug($feature)
    );
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $currentRestaurant->name . ' Admin')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/dashboard.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    @include('admin.layout.aside')
    <button class="sidebar-overlay" id="sidebarOverlay" type="button" aria-label="Close navigation" tabindex="-1"></button>

    <main class="main">
        @include('admin.layout.header')
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const sidebarQuery = window.matchMedia('(max-width: 991.98px)');

        function setSidebarOpen(isOpen) {
            if (!menuToggle || !sidebar || !sidebarOverlay) return;

            const wasOpen = sidebar.classList.contains('show');
            const shouldOpen = isOpen && sidebarQuery.matches;
            sidebar.classList.toggle('show', shouldOpen);
            sidebarOverlay.classList.toggle('show', shouldOpen);
            menuToggle.setAttribute('aria-expanded', String(shouldOpen));
            menuToggle.setAttribute('aria-label', shouldOpen ? 'Close menu' : 'Open menu');
            sidebar.inert = sidebarQuery.matches && !shouldOpen;
            sidebar.setAttribute('aria-hidden', String(sidebarQuery.matches && !shouldOpen));

            if (shouldOpen && !wasOpen) {
                sidebar.querySelector('.nav-area a, .nav-area button')?.focus();
            } else if (!shouldOpen && wasOpen) {
                menuToggle.focus();
            }
        }

        if (menuToggle && sidebar && sidebarOverlay) {
            setSidebarOpen(false);
            menuToggle.addEventListener('click', () => {
                setSidebarOpen(!sidebar.classList.contains('show'));
            });
            sidebarOverlay.addEventListener('click', () => setSidebarOpen(false));
            sidebar.querySelectorAll('.nav-area a').forEach((link) => {
                link.addEventListener('click', () => setSidebarOpen(false));
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') setSidebarOpen(false);
            });
            sidebarQuery.addEventListener('change', () => setSidebarOpen(false));
        }
    </script>
    @stack('scripts')
</body>
</html>
