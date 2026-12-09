
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your Cart | {{ $restaurant->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <h3>{{ $restaurant->name }}</h3>
    <p class="text-muted">{{ $table->table_number }} | Your Cart</p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($items->isEmpty())

        <div class="card border-0 shadow-sm p-4 text-center">
            <h5>Your cart is empty</h5>
            <a href="{{ route('menu.table', [
                'slug' => $restaurant->slug,
                'token' => $table->qr_token
            ]) }}" class="btn btn-primary mt-3">
                Browse Menu
            </a>
        </div>

    @else

        @foreach($items as $item)
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">

                    <div class="d-flex justify-content-between">
                        <div>
                            <h6>{{ $item->name }}</h6>
                            <p class="text-muted mb-1">
                                ₹{{ number_format($item->price, 2) }} each
                            </p>
                        </div>

                        <strong>
                            ₹{{ number_format($item->line_total, 2) }}
                        </strong>
                    </div>

                    <div class="d-flex gap-2 align-items-center mt-3">

                        <form action="{{ route('menu.order.update', [
                            'slug' => $restaurant->slug,
                            'token' => $table->qr_token
                        ]) }}" method="POST" class="d-flex gap-2">
                            @csrf

                            <input type="hidden"
                                   name="product_id"
                                   value="{{ $item->id }}">

                            <input type="number"
                                   name="quantity"
                                   value="{{ $item->cart_quantity }}"
                                   min="1"
                                   max="20"
                                   class="form-control"
                                   style="width:90px">

                            <button class="btn btn-outline-primary btn-sm">
                                Update
                            </button>
                        </form>

                        <form action="{{ route('menu.order.remove', [
                            'slug' => $restaurant->slug,
                            'token' => $table->qr_token,
                            'productId' => $item->id
                        ]) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-outline-danger btn-sm">
                                Remove
                            </button>
                        </form>

                    </div>
                </div>
            </div>
        @endforeach

        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body">

                <h5 class="d-flex justify-content-between">
                    <span>Subtotal</span>
                    <span>₹{{ number_format($subtotal, 2) }}</span>
                </h5>

                <p class="text-muted small">
                    Tax is not included in this MVP.
                    Pay at the counter or use UPI if the restaurant has enabled it.
                </p>

                <hr>

                <h5 class="mb-3">Customer Details</h5>

                <form action="{{ route('menu.order.checkout', [
                    'slug' => $restaurant->slug,
                    'token' => $table->qr_token
                ]) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Your Name</label>
                        <input type="text" name="customer_name"
                               value="{{ old('customer_name') }}"
                               class="form-control">
                        @error('customer_name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mobile Number</label>
                        <input type="text" name="customer_phone"
                               value="{{ old('customer_phone') }}"
                               class="form-control">
                        @error('customer_phone')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Special Instructions</label>
                        <textarea name="notes" class="form-control"
                                  rows="2">{{ old('notes') }}</textarea>
                    </div>

                    <fieldset class="mb-3">
                        <legend class="form-label fs-6 fw-semibold">Payment method</legend>
                        <div class="d-flex flex-column gap-2">
                            <label class="border rounded-3 p-3 d-flex align-items-start gap-2 bg-white">
                                <input
                                    class="form-check-input mt-1"
                                    type="radio"
                                    name="payment_method"
                                    value="counter"
                                    @checked(old('payment_method', 'counter') === 'counter')
                                >
                                <span>
                                    <span class="d-block fw-semibold">Pay at counter</span>
                                    <span class="small text-muted">Pay restaurant staff when your order is served.</span>
                                </span>
                            </label>

                            @if($restaurant->upi_id)
                                <label class="border rounded-3 p-3 d-flex align-items-start gap-2 bg-white">
                                    <input
                                        class="form-check-input mt-1"
                                        type="radio"
                                        name="payment_method"
                                        value="upi"
                                        @checked(old('payment_method') === 'upi')
                                    >
                                    <span>
                                        <span class="d-block fw-semibold">Pay with UPI</span>
                                        <span class="small text-muted">Pay {{ $restaurant->upi_id }} and submit your transaction reference.</span>
                                    </span>
                                </label>
                            @endif
                        </div>
                        @error('payment_method')
                            <small class="text-danger d-block mt-2">{{ $message }}</small>
                        @enderror
                    </fieldset>

                    <button class="btn btn-success btn-lg w-100">
                        Place Order · ₹{{ number_format($subtotal, 2) }}
                    </button>
                </form>

            </div>
        </div>

    @endif

</div>
</body>
</html>
