
@extends(auth('staff')->check() ? 'staff.app' : 'admin.app')

@section('content')
<main class="main-content">

    <div id="sidebarOverlay"></div>
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Kitchen Display System</h3>
            <p class="text-muted mb-0">Manage incoming food orders</p>
        </div>

        <span class="badge bg-dark fs-6">
            Active Orders: {{ $orders->count() }}
        </span>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row g-3">

        @forelse($orders as $order)

            <div class="col-xl-4 col-md-6">

                <div class="card shadow-sm h-100">

                    <div class="card-header d-flex justify-content-between align-items-center">
                        <strong>{{ $order->order_number }}</strong>

                        <span class="badge
                            @class([
                                'bg-warning text-dark' => $order->status === 'pending',
                                'bg-primary' => $order->status === 'accepted',
                                'bg-info text-dark' => $order->status === 'preparing',
                                'bg-success' => $order->status === 'ready',
                            ])">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>

                    <div class="card-body">

                        <div class="d-flex justify-content-between mb-3">
                            <div>
                                <strong>Table:</strong>
                                {{ $order->table?->table_number ?? 'N/A' }}
                            </div>

                            <small class="text-muted">
                                {{ $order->created_at->format('h:i A') }}
                            </small>
                        </div>

                        <hr>

                        <h6>Food Items</h6>

                        @foreach($order->items as $item)
                            <div class="d-flex justify-content-between border-bottom py-2">
                                <span>{{ $item->product_name }}</span>
                                <strong>× {{ $item->quantity }}</strong>
                            </div>
                        @endforeach

                        @if($order->notes)
                            <div class="alert alert-warning mt-3 mb-0">
                                <strong>Customer Note:</strong>
                                {{ $order->notes }}
                            </div>
                        @endif

                        <div class="mt-3">
                            <strong>Total:</strong>
                            ₹{{ number_format($order->total, 2) }}
                        </div>

                    </div>

                    <div class="card-footer bg-white">

                        @php
                            $nextStatus = [
                                'pending' => 'accepted',
                                'accepted' => 'preparing',
                                'preparing' => 'ready',
                            ][$order->status] ?? null;
                        @endphp

                        @if($nextStatus)
                            <form method="POST"
                                 action="{{ request()->routeIs('staff.*')
    ? route('staff.kitchen.status', $order->id)
    : route('admin.kitchen.status', $order->id) }}">
                                @csrf
                                @method('PATCH')

                                <input type="hidden"
                                       name="status"
                                       value="{{ $nextStatus }}">

                                <button class="btn btn-success w-100">
                                    @if($nextStatus === 'accepted')
                                        Accept Order
                                    @elseif($nextStatus === 'preparing')
                                        Start Preparing
                                    @else
                                        Mark as Ready
                                    @endif
                                </button>
                            </form>
                        @else
                            <button class="btn btn-secondary w-100" disabled>
                                Waiting for Pickup
                            </button>
                        @endif

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info text-center py-5">
                    <h5>No Active Orders</h5>
                    <p class="mb-0">New customer orders will appear here.</p>
                </div>
            </div>

        @endforelse

    </div>

</div>

<script>
    // Refresh kitchen orders every 10 seconds.
    setTimeout(function () {
        window.location.reload();
    }, 10000);
</script>
</main>
@endsection
