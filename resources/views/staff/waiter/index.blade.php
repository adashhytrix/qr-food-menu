@extends('staff.app')

@section('title', 'Floor Service · '.auth('staff')->user()->restaurant->name)

@section('content')
<div class="staff-page">
    <div class="staff-page-heading">
        <div>
            <p class="staff-eyebrow">Floor service</p>
            <h1>Tables &amp; service</h1>
            <p>Take orders, check table activity, and deliver meals when they are ready.</p>
        </div>
        <span class="staff-role-pill">{{ $readyOrders->count() }} ready to serve</span>
    </div>

    @if($readyOrders->isNotEmpty())
        <div class="staff-section-heading">
            <h2>Ready to serve</h2>
        </div>
        <div class="row g-3">
            @foreach($readyOrders as $order)
                <div class="col-md-6 col-xl-4">
                    <article class="staff-card">
                        <div class="staff-card-body">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <p class="staff-eyebrow mb-1">Table {{ $order->table?->table_number ?? 'N/A' }}</p>
                                    <strong>{{ $order->order_number }}</strong>
                                </div>
                                <span class="badge text-bg-success">Ready</span>
                            </div>
                            <div class="mt-3">
                                @foreach($order->items as $item)
                                    <div class="d-flex justify-content-between gap-3 py-2 border-bottom">
                                        <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                                        <strong class="text-nowrap">₹{{ number_format($item->total, 2) }}</strong>
                                    </div>
                                @endforeach
                            </div>
                            <div class="d-flex justify-content-between mt-3">
                                <span class="text-muted">Order total</span>
                                <strong>₹{{ number_format($order->total, 2) }}</strong>
                            </div>
                            <form action="{{ route('staff.waiter.serve', $order->id) }}"
                                  method="POST" class="mt-3">
                                @csrf
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-check-circle me-1" aria-hidden="true"></i>
                                    Mark as served
                                </button>
                            </form>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    @endif

    <div class="staff-section-heading">
        <h2>Active tables</h2>
        <span class="text-muted small">{{ $tables->count() }} tables</span>
    </div>

    <div class="row g-3">
        @forelse($tables as $table)
            @php
                $activeTableOrders = $table->orders->whereIn('status', [
                    'pending', 'accepted', 'preparing', 'ready',
                ]);
                $latestTableOrder = $table->orders->first();
            @endphp
            <div class="col-md-6 col-xl-4">
                <article class="staff-card">
                    <div class="staff-card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="staff-eyebrow mb-1">Dining table</p>
                                <h3 class="h5 mb-0">Table {{ $table->table_number }}</h3>
                            </div>
                            <span class="staff-metric-icon">
                                <i class="bi bi-people" aria-hidden="true"></i>
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3 py-3 border-top border-bottom">
                            <span class="text-muted small">Active orders</span>
                            <span class="badge text-bg-{{ $activeTableOrders->isNotEmpty() ? 'primary' : 'light' }}">
                                {{ $activeTableOrders->count() }}
                            </span>
                        </div>

                        @if($latestTableOrder)
                            <p class="small text-muted mt-3 mb-0">
                                Latest: <strong>{{ $latestTableOrder->order_number }}</strong>
                                · {{ ucfirst($latestTableOrder->status) }}
                            </p>
                        @else
                            <p class="small text-muted mt-3 mb-0">No orders for this table yet.</p>
                        @endif

                        <div class="d-flex gap-2 mt-3">
                            <a class="btn btn-primary flex-grow-1"
                               href="{{ route('staff.waiter.create-order', $table->id) }}">
                                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>
                                New order
                            </a>
                            <a class="btn btn-outline-secondary"
                               href="{{ route('staff.waiter.table-orders', $table->id) }}"
                               aria-label="View orders for table {{ $table->table_number }}">
                                <i class="bi bi-clock-history" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="staff-card">
                    <div class="staff-empty">
                        <i class="bi bi-grid-3x3-gap fs-3 d-block mb-2" aria-hidden="true"></i>
                        No active tables are set up yet. Ask your restaurant manager to add tables.
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    @if($servedOrders->isNotEmpty())
        <div class="staff-section-heading">
            <h2>Recently served</h2>
        </div>
        <div class="staff-table-wrap">
            <table class="table staff-table align-middle">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Table</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Served status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($servedOrders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong></td>
                            <td>{{ $order->table?->table_number ?? 'N/A' }}</td>
                            <td>{{ $order->items->count() }}</td>
                            <td>₹{{ number_format($order->total, 2) }}</td>
                            <td><span class="badge text-bg-secondary">Served</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
