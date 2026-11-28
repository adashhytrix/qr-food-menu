<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Super Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link href="{{ asset('assets/css/custom.css') }}"
          rel="stylesheet">

</head>

<body class="bg-light">






<nav class="navbar navbar-dark bg-dark px-4" style="    position: fixed;
    top: 0;
    right: 0;
    width: 100%;
    z-index: 9999;">
    <span class="navbar-brand">QR Food Menu - Super Admin</span>

    <form method="POST" action="{{ route('super-admin.logout') }}">
        @csrf

        <button class="btn btn-outline-light btn-sm">
            Logout
        </button>
    </form>
</nav>

   @include('super-admin.layouts.sidebar')

    <!-- Main content -->
  @yield('content')

    <script>

        const sidebar = document.getElementById('sidebar');
        const closeSidebar = document.getElementById('closeSidebar');
        const overlay = document.getElementById('sidebarOverlay');

        const isMobile = () => window.innerWidth <= 768;

        closeSidebar.addEventListener('click', function () {

            if (isMobile()) {

                sidebar.classList.toggle('mobile-open');

                overlay.classList.toggle('active');

                closeSidebar.innerText =
                    sidebar.classList.contains('mobile-open') ? '✕' : '☰';

            } else {

                sidebar.classList.toggle('collapsed');

                document.body.classList.toggle('sidebar-collapsed');

                closeSidebar.innerText =
                    sidebar.classList.contains('collapsed') ? '☰' : '✕';

            }

        });

        // Close sidebar when clicking outside on mobile
        overlay.addEventListener('click', function () {

            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('active');

            closeSidebar.innerText = '☰';

        });

        // Reset layout when screen size changes
        window.addEventListener('resize', function () {

            if (!isMobile()) {

                sidebar.classList.remove('mobile-open');
                overlay.classList.remove('active');

            } else {

                sidebar.classList.remove('collapsed');
                document.body.classList.remove('sidebar-collapsed');

            }

            closeSidebar.innerText = '☰';

        });

    </script>

</body>
</html>