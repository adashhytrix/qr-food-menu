
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Confirmed</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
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

            <p class="text-muted mt-3">
                Payment: Pay at Counter
            </p>

            <a href="{{ route('menu.index', $restaurant->slug) }}"
               class="btn btn-primary w-100 mt-3">
                Back to Menu
            </a>

        </div>
    </div>

</div>
</body>
</html>
