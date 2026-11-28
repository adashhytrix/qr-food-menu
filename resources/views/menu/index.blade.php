
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $restaurant->name }} | Digital Menu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f8f8f8;
            font-family: Arial, sans-serif;
        }

        .restaurant-header {
            background: #212529;
            color: white;
            padding: 35px 15px;
            text-align: center;
        }

        .restaurant-logo {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            object-fit: cover;
            background: white;
            padding: 4px;
        }

        .category-link {
            color: #333;
            text-decoration: none;
            white-space: nowrap;
            border: 1px solid #ddd;
            padding: 8px 16px;
            border-radius: 20px;
            background: white;
        }

        .category-link:hover {
            background: #212529;
            color: white;
        }

        .food-card {
            background: white;
            border: 0;
            border-radius: 12px;
            overflow: hidden;
            height: 100%;
        }

        .food-image {
            width: 100%;
            height: 170px;
            object-fit: cover;
        }

        .food-price {
            color: #198754;
            font-weight: bold;
            font-size: 18px;
        }

        .food-type {
            width: 12px;
            height: 12px;
            display: inline-block;
            border: 2px solid;
            margin-right: 5px;
        }

        .veg {
            border-color: green;
        }

        .non-veg {
            border-color: red;
        }

        .category-section {
            scroll-margin-top: 90px;
        }
    </style>
</head>

<body>

    <!-- Restaurant Header -->
    <header class="restaurant-header">

        @if($restaurant->logo)
            <img src="{{ asset('storage/'.$restaurant->logo) }}"
                 class="restaurant-logo mb-3"
                 alt="{{ $restaurant->name }}">
        @endif

        <h2>{{ $restaurant->name }}</h2>

        @if($restaurant->address)
            <p class="mb-1">{{ $restaurant->address }}</p>
        @endif

        @if($restaurant->phone)
            <p class="mb-0">
                <a href="tel:{{ $restaurant->phone }}"
                   class="text-white text-decoration-none">
                    {{ $restaurant->phone }}
                </a>
            </p>
        @endif

        <span class="badge bg-success mt-3">Digital Food Menu</span>
    </header>


    <main class="container py-4">
        @if($table)
    <div class="container mt-3 text-end">
        <a href="{{ route('menu.order.cart', [
            'slug' => $restaurant->slug,
            'token' => $table->qr_token
        ]) }}" class="btn btn-dark">
            View Cart
        </a>
    </div>
@endif
@if($table)
    <div class="badge bg-warning text-dark mt-2">
        Table: {{ $table->table_number }}
    </div>
@endif
        <!-- Category Navigation -->
        <div class="d-flex gap-2 overflow-auto pb-3 mb-3">
            @foreach($categories as $category)
                <a href="#category-{{ $category->id }}"
                   class="category-link">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>


        <!-- Food Products -->
        @forelse($categories as $category)

            @if($category->products->isNotEmpty())

                <section id="category-{{ $category->id }}"
                         class="category-section mb-5">

                    <h4 class="fw-bold mb-3">
                        {{ $category->name }}
                    </h4>

                    @if($category->description)
                        <p class="text-muted">
                            {{ $category->description }}
                        </p>
                    @endif

                    <div class="row g-3">

                        @foreach($category->products as $product)

                            <div class="col-6 col-md-4 col-lg-3">

                                <div class="card food-card shadow-sm">

                                    @if($product->image)
                                        <img src="{{ asset('storage/'.$product->image) }}"
                                             class="food-image"
                                             alt="{{ $product->name }}">
                                    @else
                                        <div class="food-image bg-light d-flex align-items-center justify-content-center">
                                            <span class="text-muted">No Image</span>
                                        </div>
                                    @endif

                                    <div class="card-body">

                                        <div class="mb-2">
                                            <span class="food-type {{ $product->food_type }}"></span>

                                            <small class="text-muted">
                                                {{ $product->food_type === 'veg' ? 'Veg' : 'Non-Veg' }}
                                            </small>
                                        </div>

                                        <h6 class="fw-bold">
                                            {{ $product->name }}
                                        </h6>

                                        <p class="text-muted small">
                                            {{ Str::limit($product->description, 65) }}
                                        </p>

                                        <div class="food-price">
                                            ₹{{ number_format($product->price, 2) }}
                                        </div>
@if($table)
    <form action="{{ route('menu.order.add', [
        'slug' => $restaurant->slug,
        'token' => $table->qr_token
    ]) }}" method="POST">

        @csrf

        <input type="hidden"
               name="product_id"
               value="{{ $product->id }}">

        <input type="hidden" name="quantity" value="1">

        <button type="submit" class="btn btn-success btn-sm w-100 mt-2">
            + Add to Cart
        </button>
    </form>
@endif
                                    </div>
                                </div>

                            </div>

                        @endforeach

                    </div>

                </section>

            @endif

        @empty

            <div class="text-center py-5">
                <h4>No menu available</h4>
                <p class="text-muted">
                    Please check back later.
                </p>
            </div>

        @endforelse

    </main>


    <footer class="text-center py-4 text-muted">
        <small>Powered by QR Food Menu</small>
    </footer>

</body>
</html>
