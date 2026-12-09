
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Confirmed</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    @if($order->payment_method === 'upi' && $restaurant->upi_id)
        @php
            $upiIntent = 'upi://pay?'.http_build_query([
                'pa' => $restaurant->upi_id,
                'pn' => $restaurant->name,
                'am' => number_format($order->total, 2, '.', ''),
                'cu' => 'INR',
                'tn' => 'Order '.$order->order_number,
            ], '', '&', PHP_QUERY_RFC3986);
        @endphp
    @endif
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card border-0 shadow-sm mx-auto text-center"
         style="max-width:550px">

        <div class="card-body p-4">

            <div class="display-3 text-success mb-3">✓</div>

            <h3>Order Placed Successfully!</h3>

            <p class="text-muted">
                Thank you for ordering from {{ $restaurant->name }}.
            </p>

            <hr>

            <h5>Order Number</h5>

            <h4 class="text-primary">
                {{ $order->order_number }}
            </h4>

            <p class="mb-1">
                Table: {{ $order->table?->table_number ?? 'N/A' }}
            </p>

            <p>
                Status:
                <span class="badge bg-warning text-dark">
                    {{ ucfirst($order->status) }}
                </span>
            </p>

            <hr>

            @foreach($order->items as $item)
                <div class="d-flex justify-content-between mb-2">
                    <span>
                        {{ $item->product_name }} × {{ $item->quantity }}
                    </span>

                    <strong>
                        ₹{{ number_format($item->total, 2) }}
                    </strong>
                </div>
            @endforeach

            <hr>

            <h5 class="d-flex justify-content-between">
                <span>Total</span>
                <span>₹{{ number_format($order->total, 2) }}</span>
            </h5>

            @if($order->payment_method === 'upi' && $order->payment_status !== 'paid' && $order->status !== 'cancelled' && $restaurant->upi_id)
                <hr>
                <h5 class="mb-2">Complete your UPI payment</h5>
                <p class="text-muted small">
                    Pay <strong>₹{{ number_format($order->total, 2) }}</strong> to
                    <strong>{{ $restaurant->upi_id }}</strong>. Then submit your UPI transaction reference.
                </p>

                @if($restaurant->upi_qr_code)
                    <div class="mb-3">
                        <img
                            src="{{ asset('storage/'.$restaurant->upi_qr_code) }}"
                            alt="UPI payment QR for {{ $restaurant->name }}"
                            style="width: 210px; height: 210px; max-width: 100%; object-fit: contain;"
                        >
                    </div>
                @endif

                <a href="{{ $upiIntent }}" class="btn btn-success w-100 mb-3">
                    Open UPI app
                </a>

                @if($order->upiPaymentSubmission?->status === 'pending')
                    <div class="alert alert-info text-start">
                        Reference <strong>{{ $order->upiPaymentSubmission->reference }}</strong> submitted.
                        The restaurant will verify it before marking the order paid.
                    </div>
                @else
                    @if($order->upiPaymentSubmission?->status === 'rejected')
                        <div class="alert alert-warning text-start">
                            The previous reference could not be verified.
                            @if($order->upiPaymentSubmission->review_notes)
                                {{ $order->upiPaymentSubmission->review_notes }}
                            @endif
                            Submit the correct reference to try again.
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success text-start">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger text-start">{{ session('error') }}</div>
                    @endif

                    <form
                        action="{{ route('menu.order.upi-reference', [
                            'slug' => $restaurant->slug,
                            'order' => $order->order_number
                        ]) }}"
                        method="POST"
                        class="text-start"
                    >
                        @csrf
                        <label for="reference" class="form-label">UPI transaction reference / UTR</label>
                        <input
                            type="text"
                            id="reference"
                            name="reference"
                            class="form-control mb-2"
                            value="{{ old('reference') }}"
                            maxlength="255"
                            required
                        >
                        @error('reference')
                            <small class="text-danger d-block mb-2">{{ $message }}</small>
                        @enderror
                        <button type="submit" class="btn btn-outline-success w-100">
                            Submit payment reference
                        </button>
                    </form>
                @endif

                <p class="text-muted small mt-3 mb-0">
                    Payment remains pending until restaurant staff verify the transaction.
                </p>
            @elseif($order->payment_status === 'paid')
                <p class="text-success mt-3">Payment verified and received.</p>
            @elseif($order->status === 'cancelled')
                <p class="text-danger mt-3">This order was cancelled. Contact the restaurant if you already sent a payment.</p>
            @elseif($order->payment_method === 'upi')
                <p class="text-warning mt-3">
                    UPI payment details are currently unavailable. Please contact restaurant staff to complete payment.
                </p>
            @else
                <p class="text-muted mt-3">Payment: Pay at Counter</p>
            @endif

            <a href="{{ route('menu.index', $restaurant->slug) }}"
               class="btn btn-primary w-100 mt-3">
                Back to Menu
            </a>

        </div>
    </div>

</div>
</body>
</html>
