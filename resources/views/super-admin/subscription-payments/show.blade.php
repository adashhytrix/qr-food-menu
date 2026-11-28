
@extends('super-admin.app')

@section('content')
<main class="main-content flex-grow-1">
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Payment Receipt</h4>
        <button onclick="window.print()" class="btn btn-dark">
            Print Receipt
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card" id="receipt">
        <div class="card-body p-4">

            <h4 class="mb-3">Subscription Payment Receipt</h4>

            <hr>

            <p><strong>Payment Number:</strong>
                {{ $subscriptionPayment->payment_number }}</p>

            <p><strong>Restaurant:</strong>
                {{ $subscriptionPayment->restaurant->name }}</p>

            <p><strong>Plan:</strong>
                {{ $subscriptionPayment->subscription->plan->name }}</p>

            <p><strong>Billing Cycle:</strong>
                {{ ucfirst($subscriptionPayment->subscription->billing_cycle) }}</p>

            <p><strong>Payment Method:</strong>
                {{ ucfirst(str_replace('_', ' ', $subscriptionPayment->payment_method)) }}</p>

            <p><strong>Transaction ID:</strong>
                {{ $subscriptionPayment->transaction_id ?: 'N/A' }}</p>

            <p><strong>Amount:</strong>
                ₹{{ number_format($subscriptionPayment->amount, 2) }}</p>

            <p><strong>Status:</strong>
                {{ ucfirst($subscriptionPayment->status) }}</p>

            <p><strong>Paid At:</strong>
                {{ $subscriptionPayment->paid_at?->format('d M Y, h:i A') ?? 'Not paid yet' }}</p>

            <p><strong>Notes:</strong>
                {{ $subscriptionPayment->notes ?: 'N/A' }}</p>

            @if($subscriptionPayment->status === 'pending')
                <hr>

                <form method="POST"
                      action="{{ route('super-admin.subscription-payments.mark-paid', $subscriptionPayment) }}"
                      onsubmit="return confirm('Have you verified this payment?')">
                    @csrf
                    @method('PATCH')

                    <button class="btn btn-success">
                        Confirm Payment Received
                    </button>
                </form>
            @endif

        </div>
    </div>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }

    #receipt, #receipt * {
        visibility: visible;
    }

    #receipt {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        border: none;
    }
}
</style>
</main>
@endsection
