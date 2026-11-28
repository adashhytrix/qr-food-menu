
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Create Table Order</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <div class="d-flex justify-content-between mb-4">
        <h3>Table {{ $table->table_number }} - New Order</h3>

        <a href="{{ route('staff.waiter.index') }}"
           class="btn btn-secondary">
            Back
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('staff.waiter.store-order', $table->id) }}">
        @csrf

        <div class="card shadow-sm mb-4">
            <div class="card-body">

                <h5>Customer Details</h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Customer Name</label>
                        <input type="text"
                               name="customer_name"
                               class="form-control"
                               value="{{ old('customer_name') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text"
                               name="customer_phone"
                               class="form-control"
                               value="{{ old('customer_phone') }}">
                    </div>
                </div>

                <label class="form-label">Order Notes</label>
                <textarea name="notes"
                          class="form-control"
                          rows="2">{{ old('notes') }}</textarea>

            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">

                <h5 class="mb-3">Select Food Items</h5>

                @foreach($products as $product)

                    <div class="row align-items-center border-bottom py-3">

                        <div class="col-7">
                            <strong>{{ $product->name }}</strong>
                            <br>
                            <small class="text-muted">
                                {{ $product->category->name }}
                                · ₹{{ number_format($product->price, 2) }}
                            </small>
                        </div>

                        <div class="col-5">
                            <input type="hidden"
                                   name="items[{{ $product->id }}][product_id]"
                                   value="{{ $product->id }}">

                            <input type="number"
                                   name="items[{{ $product->id }}][quantity]"
                                   class="form-control"
                                   min="0"
                                   max="20"
                                   value="0">
                        </div>

                    </div>

                @endforeach

                <button type="submit" class="btn btn-success w-100 mt-4">
                    Submit Order to Kitchen
                </button>

            </div>
        </div>

    </form>

</div>

</body>
</html>
