@extends('admin.app')

@section('title', $restaurant->name . ' Dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">{{ $restaurant->name }}</h2>
            <p class="text-muted mb-0">Restaurant overview for {{ now()->format('F Y') }}</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Add product
            </a>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-outline-primary">
                <i class="bi bi-tag me-1" aria-hidden="true"></i>Add category
            </a>
            <a href="{{ route('admin.tables.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-qr-code me-1" aria-hidden="true"></i>Manage QR tables
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted">Orders this month</div>
                    <div class="fs-3 fw-bold">{{ $totalOrders }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted">Paid sales this month</div>
                    <div class="fs-3 fw-bold">₹{{ number_format($paidSales, 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted">Open orders</div>
                    <div class="fs-3 fw-bold">{{ $pendingOrders }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted">Products</div>
                    <div class="fs-3 fw-bold">{{ $productsCount }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title">Subscription</h5>
            @if($subscription && $subscription->plan)
                <p class="mb-1">
                    <strong>{{ $subscription->plan->name }}</strong>
                    <span class="badge text-bg-secondary">{{ ucfirst($subscription->status) }}</span>
                </p>
                <p class="text-muted mb-0">
                    {{ $subscription->ends_at ? 'Expires ' . $subscription->ends_at->format('d M Y') : 'No expiry date' }}
                </p>
            @else
                <p class="text-danger mb-0">No active subscription found.</p>
            @endif
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold">Recent orders</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Table</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Placed</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $order->id) }}">{{ $order->order_number }}</a></td>
                            <td>{{ $order->table?->table_number ?? 'N/A' }}</td>
                            <td>{{ $order->customer_name ?: 'Guest' }}</td>
                            <td>₹{{ number_format($order->total, 2) }}</td>
                            <td>
                                <span class="badge {{ $order->payment_status === 'paid' ? 'text-bg-success' : 'text-bg-warning' }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                                <div class="small text-muted">{{ strtoupper($order->payment_method) }}</div>
                            </td>
                            <td>{{ ucfirst($order->status) }}</td>
                            <td>{{ $order->created_at->format('d M, h:i A') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No orders yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
