
@extends('admin.app')

@section('content') 

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Order Management</h3>
        <span class="badge bg-dark">
            Total: {{ $orders->total() }}
        </span>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="GET" action="{{ route('admin.orders.index') }}"
          class="row g-2 mb-3">

        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">All Orders</option>
                @foreach(['pending','accepted','preparing','ready','completed','cancelled'] as $status)
                    <option value="{{ $status }}"
                        @selected(request('status') === $status)>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary">Filter</button>
            <a href="{{ route('admin.orders.index') }}"
               class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Order No.</th>
                        <th>Customer</th>
                        <th>Table</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>

                            <td>
                                {{ $order->customer_name ?: 'Guest' }}
                                <br>
                                <small class="text-muted">
                                    {{ $order->customer_phone }}
                                </small>
                            </td>

                            <td>
                                {{ $order->table?->table_number ?? 'N/A' }}
                            </td>

                            <td>{{ $order->items->sum('quantity') }}</td>

                            <td>₹{{ number_format($order->total, 2) }}</td>

                            <td>
                                <span class="badge
                                    @class([
                                        'bg-warning text-dark' => $order->status === 'pending',
                                        'bg-primary' => $order->status === 'accepted',
                                        'bg-info text-dark' => $order->status === 'preparing',
                                        'bg-success' => in_array($order->status, ['ready', 'completed']),
                                        'bg-danger' => $order->status === 'cancelled',
                                    ])">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>

                            <td>{{ $order->created_at->format('d M Y, h:i A') }}</td>

                            <td>
                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                   class="btn btn-sm btn-dark">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                No orders found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $orders->links() }}

        </div>
    </div>
</div>

@endsection
