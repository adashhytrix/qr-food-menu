@extends('staff.app')
@section('content')
<main class="main-content">
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Waiter Dashboard</h4>
        
        <span class="badge bg-success">
            Ready Orders: {{ $readyOrders->count() }}
        </span>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <h5 class="mb-3">Ready Orders</h5>

    <div class="row">

        @forelse($readyOrders as $order)

            <div class="col-md-6 col-lg-4 mb-3">

                <div class="card shadow-sm h-100">

                    <div class="card-header d-flex justify-content-between">
                        <strong>{{ $order->order_number }}</strong>
                        <span class="badge bg-success">Ready</span>
                    </div>

                    <div class="card-body">

                        <p>
                            <strong>Table ID:</strong>
                            {{ $order->restaurant_table_id }}
                        </p>

                        <hr>

                        @foreach($order->items as $item)
                            <div class="d-flex justify-content-between mb-2">
                                <span>
                                    {{ $item->product_name }}
                                    × {{ $item->quantity }}
                                </span>

                                <span>
                                    ₹{{ number_format($item->total, 2) }}
                                </span>
                            </div>
                        @endforeach

                        <hr>

                        <div class="d-flex justify-content-between">
                            <strong>Total</strong>
                            <strong>
                                ₹{{ number_format($order->total, 2) }}
                            </strong>
                        </div>

                        <form
                            action="{{ route('staff.waiter.serve', $order->id) }}"
                            method="POST"
                            class="mt-3"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="btn btn-success w-100"
                                onclick="return confirm('Confirm food delivered?')"
                            >
                                <i class="bi bi-check-circle"></i>
                                Mark as Served
                            </button>

                        </form>

                    </div>
                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info">
                    No ready orders available right now.
                </div>
            </div>

        @endforelse

    </div>

</div>
</main>
@endsection
