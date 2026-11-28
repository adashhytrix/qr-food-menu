
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Restaurant Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="#">
            QR Food Menu
        </a>

        <form method="POST" action="{{ route('restaurant.logout') }}">
            @csrf
            <button class="btn btn-outline-danger btn-sm">
                <i class="bi bi-box-arrow-right"></i>
                Logout
            </button>
        </form>
    </div>
</nav>

<div class="container-fluid p-4">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-4">
        <h3>Welcome, {{ $user->name }}</h3>
        <p class="text-muted mb-0">
            Manage your restaurant from here.
        </p>
    </div>

    <div class="row g-3">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-shop fs-2 text-primary"></i>
                    <h5 class="mt-3">Restaurant Profile</h5>
                    <p class="text-muted">{{ $restaurant->name }}</p>
                    <p class="small mb-0">
                        Slug: {{ $restaurant->slug }}
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-envelope fs-2 text-success"></i>
                    <h5 class="mt-3">Owner Account</h5>
                    <p class="text-muted mb-0">{{ $user->email }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-calendar-check fs-2 text-warning"></i>
                    <h5 class="mt-3">Restaurant Menu</h5>
                    <a href="{{ route('menu.index', $restaurant->slug) }}"
                       target="_blank"
                       class="btn btn-sm btn-primary mt-2">
                        View Public Menu
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
</body>
</html>
