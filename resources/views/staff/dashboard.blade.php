@extends('staff.app')

@section('title', 'Staff Overview · '.$restaurant->name)

@section('content')
<div class="staff-page">
    <div class="staff-page-heading">
        <div>
            <p class="staff-eyebrow">{{ ucfirst($staff->role) }} workspace</p>
            <h1>Welcome back, {{ $staff->name }}</h1>
            <p>Here is the latest activity at {{ $restaurant->name }}.</p>
        </div>
        <span class="staff-role-pill">{{ ucfirst($staff->role) }}</span>
    </div>

    <div class="row g-3">
        <div class="col-6 col-xl-3">
            <div class="staff-card">
                <div class="staff-card-body d-flex justify-content-between align-items-start">
                    <div>
                        <div class="staff-metric-label">Orders today</div>
                        <div class="staff-metric-value">{{ $todayOrdersCount }}</div>
                    </div>
                    <span class="staff-metric-icon"><i class="bi bi-receipt" aria-hidden="true"></i></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="staff-card">
                <div class="staff-card-body d-flex justify-content-between align-items-start">
                    <div>
                        <div class="staff-metric-label">Active orders</div>
                        <div class="staff-metric-value">{{ $activeOrdersCount }}</div>
                    </div>
                    <span class="staff-metric-icon"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="staff-card">
                <div class="staff-card-body d-flex justify-content-between align-items-start">
                    <div>
                        <div class="staff-metric-label">Ready to serve</div>
                        <div class="staff-metric-value">{{ $readyOrdersCount }}</div>
                    </div>
                    <span class="staff-metric-icon"><i class="bi bi-bell" aria-hidden="true"></i></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="staff-card">
                <div class="staff-card-body d-flex justify-content-between align-items-start">
                    <div>
                        <div class="staff-metric-label">Open tables</div>
                        <div class="staff-metric-value">{{ $activeTablesCount }}</div>
                    </div>
                    <span class="staff-metric-icon"><i class="bi bi-grid" aria-hidden="true"></i></span>
                </div>
            </div>
        </div>
    </div>

    <div class="staff-section-heading">
        <h2>Quick actions</h2>
    </div>
    <div class="row g-3">
        @if(in_array($staff->role, ['manager', 'kitchen'], true))
            @if($canUseKitchen)
                <div class="col-md-6">
                    <a class="staff-action-card" href="{{ route('staff.kitchen') }}">
                        <span class="staff-action-icon"><i class="bi bi-fire" aria-hidden="true"></i></span>
                        <span>
                            <strong>Open kitchen display</strong>
                            <small>Accept incoming orders and update preparation status.</small>
                        </span>
                        <i class="bi bi-arrow-up-right ms-auto" aria-hidden="true"></i>
                    </a>
                </div>
            @else
                <div class="col-md-6">
                    <div class="staff-action-card" role="note">
                        <span class="staff-action-icon"><i class="bi bi-lock" aria-hidden="true"></i></span>
                        <span>
                            <strong>Kitchen display unavailable</strong>
                            <small>Ask the restaurant owner about the current plan.</small>
                        </span>
                    </div>
                </div>
            @endif
        @endif

        @if(in_array($staff->role, ['manager', 'waiter'], true))
            <div class="col-md-6">
                <a class="staff-action-card" href="{{ route('staff.waiter.index') }}">
                    <span class="staff-action-icon"><i class="bi bi-table" aria-hidden="true"></i></span>
                    <span>
                        <strong>Open floor service</strong>
                        <small>Manage tables, place orders, and serve ready meals.</small>
                    </span>
                    <i class="bi bi-arrow-up-right ms-auto" aria-hidden="true"></i>
                </a>
            </div>
        @endif
    </div>

    <div class="staff-section-heading">
        <h2>Recent orders</h2>
    </div>
    <div class="staff-table-wrap">
        <table class="table staff-table align-middle">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Table</th>
                    <th>Placed</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>{{ $order->table?->table_number ?? 'N/A' }}</td>
                        <td>{{ $order->created_at->format('d M, h:i A') }}</td>
                        <td>
                            <span class="badge text-bg-{{ [
                                'pending' => 'warning',
                                'accepted' => 'primary',
                                'preparing' => 'info',
                                'ready' => 'success',
                                'served' => 'secondary',
                                'completed' => 'secondary',
                                'cancelled' => 'danger',
                            ][$order->status] ?? 'secondary' }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="staff-empty">No orders have been placed yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
