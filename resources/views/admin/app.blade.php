@php($currentRestaurant = auth('web')->user()->restaurant)
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $currentRestaurant->name . ' Admin')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/dashboard.css') }}" rel="stylesheet">
    <style>
        .brand.restaurant-brand {
            min-width: 0;
            overflow: hidden;
            color: #20202b;
            font-size: 15px;
            text-decoration: none;
        }

        .restaurant-brand .brand-logo,
        .restaurant-brand .brand-icon {
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            display: grid;
            place-items: center;
            overflow: hidden;
            border-radius: 10px;
            color: #fff;
            background: #1c704f;
        }

        .restaurant-brand .brand-logo { object-fit: cover; }
        .restaurant-brand .brand-icon i { color: #fff; font-size: 20px; }
        .restaurant-brand .brand-name {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .restaurant-profile {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: inherit;
            text-decoration: none;
        }

        .restaurant-profile .avatar-fallback {
            display: grid;
            place-items: center;
            color: #fff;
            background: #1c704f;
            font-weight: 700;
        }

        .top-actions { margin-left: auto; }
    </style>
    @stack('styles')
</head>
<body>
    @include('admin.layout.aside')

    <main class="main">
        @include('admin.layout.header')
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');

        if (menuToggle && sidebar) {
            menuToggle.addEventListener('click', () => sidebar.classList.toggle('show'));
        }
    </script>
    @stack('scripts')
</body>
</html>
