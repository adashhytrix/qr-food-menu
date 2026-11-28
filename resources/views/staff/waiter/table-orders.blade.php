
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Table Orders</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <div class="d-flex justify-content-between mb-4">
        <h3>Table {{ $table->table_number }} Orders</h3>

        <a href="{{ route('staff.waiter.index') }}"
           class="btn btn-secondary">Back</a>
    </div>

    @foreach($orders as $order)

        <div class="card shadow-sm mb-3">
            <div class="card-body">

                <div class="d-flex justify-content-between">
                    <strong>{{ $order->order_number }}</strong>
                    <span class="badge bg-primary">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>

                <hr>

                @foreach($order->items as $item)
                    <div class="d-flex justify-content-between">
                        <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                        <span>₹{{ number_format($item->total, 2) }}</span>
                    </div>
                @endforeach

                <hr>

                <h5 class="text-end">
                    Total: ₹{{ number_format($order->total, 2) }}
                </h5>

            </div>
        </div>

    @endforeach

    {{ $orders->links() }}

</div>

</body>
</html>
