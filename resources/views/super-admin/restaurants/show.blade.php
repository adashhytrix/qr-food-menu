<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Restaurant Details</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4">
    <a href="{{ route('super-admin.dashboard') }}"
       class="navbar-brand">Super Admin</a>
</nav>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Restaurant Details</h3>

        <a href="{{ route('super-admin.restaurants.index') }}"
           class="btn btn-secondary">Back</a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <h4>{{ $restaurant->name }}</h4>

            <p class="text-muted">{{ $restaurant->slug }}</p>

            <hr>

            <p><strong>Phone:</strong> {{ $restaurant->phone ?? 'N/A' }}</p>
            <p><strong>Address:</strong> {{ $restaurant->address ?? 'N/A' }}</p>

            <p>
                <strong>Status:</strong>

                @if($restaurant->status)
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-danger">Suspended</span>
                @endif
            </p>

        </div>
    </div>

    <h5 class="mb-3">Restaurant Statistics</h5>

    <div class="row g-3 mb-4">

        @foreach([
            'Products' => $restaurant->products_count,
            'Tables' => $restaurant->tables_count,
            'Orders' => $restaurant->orders_count,
            'Staff' => $restaurant->staff_count,
        ] as $label => $count)

            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <p class="text-muted mb-1">{{ $label }}</p>
                        <h3>{{ $count }}</h3>
                    </div>
                </div>
            </div>

        @endforeach

    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <h5>Current Subscription</h5>

            @if($restaurant->currentSubscription)

                <p>
                    <strong>Plan:</strong>
                    {{ $restaurant->currentSubscription->plan->name }}
                </p>

                <p>
                    <strong>Status:</strong>
                    {{ ucfirst($restaurant->currentSubscription->status) }}
                </p>

                <p>
                    <strong>Start Date:</strong>
                    {{ $restaurant->currentSubscription->starts_at->format('d M Y') }}
                </p>

                <p>
                    <strong>Expiry Date:</strong>
                    {{ $restaurant->currentSubscription->ends_at?->format('d M Y') ?? 'Unlimited' }}
                </p>

            @else

                <p class="text-danger mb-0">No active subscription.</p>

            @endif

        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h5>Subscription History</h5>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Plan</th>
                            <th>Billing Cycle</th>
                            <th>Amount</th>
                            <th>Start</th>
                            <th>Expiry</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($restaurant->subscriptions as $subscription)
                        <tr>
                            <td>{{ $subscription->plan->name }}</td>
                            <td>{{ ucfirst($subscription->billing_cycle) }}</td>
                            <td>₹{{ number_format($subscription->amount, 2) }}</td>
                            <td>{{ $subscription->starts_at->format('d M Y') }}</td>
                            <td>{{ $subscription->ends_at?->format('d M Y') ?? 'Unlimited' }}</td>
                            <td>{{ ucfirst($subscription->status) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                No subscription history.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

</body>
</html>