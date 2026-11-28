@extends('admin.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Payment Receipt</h3>

        <button onclick="window.print()" class="btn btn-primary">
            Print Receipt
        </button>
    </div>

    <div class="card">
        <div class="card-body">

            <h4 class="text-center mb-4">Payment Receipt</h4>

            <hr>

            <p><strong>Receipt ID:</strong> {{ $payment->id }}</p>

            <p>
                <strong>Order Number:</strong>
                {{ $payment->order->order_number }}
            </p>

            <p>
                <strong>Table:</strong>
                {{ $payment->order->table?->table_number ?? 'N/A' }}
            </p>

            <p>
                <strong>Customer:</strong>
                {{ $payment->order->customer_name ?? 'Guest' }}
            </p>

            <p>
                <strong>Payment Method:</strong>
                {{ strtoupper($payment->payment_method) }}
            </p>

            <p>
                <strong>Transaction Reference:</strong>
                {{ $payment->reference ?? 'N/A' }}
            </p>

            <p>
                <strong>Payment Date:</strong>
                {{ $payment->paid_at->format('d M Y, h:i A') }}
            </p>

            <hr>

            <h4 class="text-end">
                Total Paid: ₹{{ number_format($payment->amount, 2) }}
            </h4>

            <p class="text-center text-success mt-4">
                Payment Successfully Received
            </p>

        </div>
    </div>

</div>
@endsection