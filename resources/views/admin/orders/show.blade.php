
@extends('admin.app')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Order Details</h3>

        <a href="{{ route('admin.orders.index') }}"
           class="btn btn-secondary">
            Back to Orders
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5>{{ $order->order_number }}</h5>

            <p class="mb-1">
                <strong>Customer:</strong>
                {{ $order->customer_name ?: 'Guest' }}
            </p>

            <p class="mb-1">
                <strong>Phone:</strong>
                {{ $order->customer_phone ?: 'N/A' }}
            </p>

            <p class="mb-1">
                <strong>Table:</strong>
                {{ $order->table?->table_number ?? 'N/A' }}
            </p>

            <p class="mb-1">
                <strong>Payment:</strong>
                {{ ucfirst($order->payment_method) }}
                ({{ ucfirst($order->payment_status) }})
            </p>

            <p class="mb-1">
                <strong>Order Status:</strong>
                {{ ucfirst($order->status) }}
            </p>

            <p class="mb-0">
                <strong>Notes:</strong>
                {{ $order->notes ?: 'No notes' }}
            </p>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <strong>Ordered Products</strong>
        </div>

        <div class="card-body table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>₹{{ number_format($item->price, 2) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>₹{{ number_format($item->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="text-end">
                <p>Subtotal: ₹{{ number_format($order->subtotal, 2) }}</p>
                <p>Tax: ₹{{ number_format($order->tax, 2) }}</p>
                <h5>Total: ₹{{ number_format($order->total, 2) }}</h5>
            </div>
        </div>
    </div>

    @php
        $allowedTransitions = [
            'pending' => ['accepted', 'cancelled'],
            'accepted' => ['preparing', 'cancelled'],
            'preparing' => ['ready', 'cancelled'],
            'ready' => ['completed', 'cancelled'],
            'completed' => [],
            'cancelled' => [],
        ];

        $nextStatuses = $allowedTransitions[$order->status] ?? [];
    @endphp

    @if(count($nextStatuses))
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Update Order Status</h5>

                <form method="POST"
                      action="{{ route('admin.orders.status', $order->id) }}">
                    @csrf
                    @method('PATCH')

                    <div class="row g-2">
                        <div class="col-md-4">
                            <select name="status" class="form-select" required>
                                @foreach($nextStatuses as $status)
                                    <option value="{{ $status }}">
                                        {{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary">
                                Update Status
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @else
        <div class="alert alert-secondary">
            This order is {{ $order->status }}. No further status changes are available.
        </div>
    @endif

</div>

@endsection
