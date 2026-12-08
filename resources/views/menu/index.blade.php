<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#183c2e">
    <title>{{ $restaurant->name }} | Digital Menu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --menu-green: #183c2e;
            --menu-green-light: #2b6048;
            --menu-cream: #f7f5ef;
            --menu-orange: #d78a42;
            --menu-muted: #777d75;
        }

        body {
            min-width: 320px;
            background: var(--menu-cream);
            color: #242a25;
            font-family: "DM Sans", sans-serif;
        }

        .restaurant-hero {
            position: relative;
            overflow: hidden;
            padding: 48px 16px 76px;
            color: white;
            background:
                radial-gradient(ellipse at 85% 20%, #ffffff16 0 1px, transparent 2px) 0 0 / 24px 24px,
                linear-gradient(125deg, #16382a 0%, #23513a 58%, #35704c 100%);
        }

        .restaurant-hero::after {
            position: absolute;
            right: -85px;
            bottom: -180px;
            width: 360px;
            height: 360px;
            border: 1px solid #ffffff20;
            border-radius: 50%;
            content: "";
            box-shadow: 0 0 0 34px #ffffff08, 0 0 0 70px #ffffff06;
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 1100px;
            margin: auto;
        }

        .restaurant-logo {
            width: 76px;
            height: 76px;
            flex: 0 0 76px;
            border: 3px solid #ffffffb8;
            border-radius: 22px;
            object-fit: cover;
            background: white;
            box-shadow: 0 12px 28px #10271d40;
        }

        .restaurant-monogram {
            display: grid;
            width: 76px;
            height: 76px;
            flex: 0 0 76px;
            place-items: center;
            border: 1px solid #ffffff55;
            border-radius: 22px;
            color: var(--menu-green);
            background: #f6e8cc;
            font-family: "Playfair Display", serif;
            font-size: 34px;
            font-weight: 700;
        }

        .restaurant-name {
            margin: 0;
            font-family: "Playfair Display", Georgia, serif;
            font-size: clamp(32px, 5vw, 48px);
            font-weight: 700;
            letter-spacing: -.7px;
        }

        .restaurant-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 18px;
            margin-top: 10px;
            color: #e2ebe4;
            font-size: 14px;
        }

        .restaurant-meta a {
            color: inherit;
            text-decoration: none;
        }

        .menu-eyebrow {
            margin-bottom: 8px;
            color: #e9bd7a;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2.4px;
            text-transform: uppercase;
        }

        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 20px;
            padding: 8px 13px;
            border: 1px solid #ffffff33;
            border-radius: 30px;
            color: #f7f4e9;
            background: #ffffff10;
            font-size: 12px;
            font-weight: 600;
        }

        .hero-pill::before {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #a7d890;
            content: "";
        }

        .menu-main {
            max-width: 1100px;
            margin: -38px auto 0;
            padding: 0 16px 52px;
            position: relative;
            z-index: 2;
        }

        .service-panel {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 22px;
            padding: 16px 20px;
            border: 1px solid #eae8df;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 9px 28px #24372b0d;
        }

        .table-label {
            color: var(--menu-muted);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .table-number {
            color: var(--menu-green);
            font-size: 16px;
            font-weight: 700;
        }

        .category-nav {
            position: sticky;
            top: 0;
            z-index: 10;
            display: flex;
            gap: 9px;
            overflow-x: auto;
            margin: 0 -16px 30px;
            padding: 13px 16px;
            border-bottom: 1px solid #eae8df;
            background: #f7f5eff2;
            backdrop-filter: blur(12px);
            scrollbar-width: none;
        }

        .category-nav::-webkit-scrollbar { display: none; }

        .category-link {
            flex: 0 0 auto;
            padding: 9px 15px;
            border: 1px solid #e5e3d9;
            border-radius: 24px;
            color: #51594f;
            background: #fff;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: background .18s ease, color .18s ease, border-color .18s ease;
        }

        .category-link:hover,
        .category-link:focus-visible {
            border-color: var(--menu-green);
            color: #fff;
            background: var(--menu-green);
        }

        .category-section {
            margin-bottom: 42px;
            scroll-margin-top: 78px;
        }

        .category-heading {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 18px;
        }

        .category-image {
            width: 72px;
            height: 62px;
            flex: 0 0 72px;
            border-radius: 14px;
            object-fit: cover;
            box-shadow: 0 5px 15px #1c302515;
        }

        .category-title {
            margin: 0;
            color: #263a2d;
            font-family: "Playfair Display", Georgia, serif;
            font-size: 25px;
            font-weight: 700;
        }

        .category-description {
            margin: 4px 0 0;
            color: var(--menu-muted);
            font-size: 13px;
        }

        .food-card {
            height: 100%;
            overflow: hidden;
            border: 1px solid #ebe9e1;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 4px 16px #28382d08;
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .food-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 26px #28382d14;
        }

        .food-image {
            display: block;
            width: 100%;
            height: 176px;
            object-fit: cover;
            background: #eeece4;
        }

        .food-card-body {
            display: flex;
            min-height: 194px;
            flex-direction: column;
            padding: 15px;
        }

        .food-type {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #72796f;
            font-size: 11px;
            font-weight: 600;
        }

        .food-type::before {
            width: 11px;
            height: 11px;
            border: 1.5px solid currentColor;
            content: "";
        }

        .food-type.veg::before {
            border-color: #318454;
            background: radial-gradient(circle, #318454 0 3px, transparent 3.5px);
        }

        .food-type.non_veg::before {
            border-color: #bd5548;
            background: radial-gradient(circle, #bd5548 0 3px, transparent 3.5px);
        }

        .food-name {
            margin: 8px 0 5px;
            color: #27382d;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.35;
        }

        .food-description {
            margin-bottom: 14px;
            color: #7c817b;
            font-size: 12px;
            line-height: 1.5;
        }

        .food-card-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: auto;
        }

        .food-price {
            color: var(--menu-green);
            font-size: 17px;
            font-weight: 700;
            white-space: nowrap;
        }

        .add-button,
        .cart-button {
            border: 0;
            border-radius: 10px;
            color: #fff;
            background: var(--menu-green);
            font-size: 12px;
            font-weight: 700;
            transition: background .18s ease, transform .18s ease;
        }

        .add-button {
            padding: 9px 11px;
            white-space: nowrap;
        }

        .add-button:hover,
        .cart-button:hover {
            color: white;
            background: var(--menu-green-light);
            transform: translateY(-1px);
        }

        .cart-button {
            padding: 10px 16px;
            text-decoration: none;
        }

        .menu-alert {
            margin-bottom: 18px;
            border: 0;
            border-radius: 12px;
            font-size: 14px;
        }

        .empty-menu {
            padding: 55px 20px;
            border: 1px dashed #d8d8ca;
            border-radius: 18px;
            color: var(--menu-muted);
            background: #ffffffa8;
            text-align: center;
        }

        .menu-footer {
            padding: 22px 16px;
            border-top: 1px solid #e8e6dd;
            color: #81867d;
            font-size: 12px;
            text-align: center;
        }

        @media (max-width: 575.98px) {
            .restaurant-hero { padding: 36px 16px 68px; }
            .restaurant-logo,
            .restaurant-monogram { width: 62px; height: 62px; flex-basis: 62px; border-radius: 18px; }
            .restaurant-monogram { font-size: 28px; }
            .restaurant-meta { font-size: 12px; }
            .menu-main { padding-right: 12px; padding-left: 12px; }
            .category-nav { margin-right: -12px; margin-left: -12px; padding-right: 12px; padding-left: 12px; }
            .category-title { font-size: 22px; }
            .category-image { width: 62px; height: 56px; flex-basis: 62px; }
            .food-image { height: 132px; }
            .food-card-body { min-height: 188px; padding: 12px; }
            .food-name { font-size: 14px; }
            .food-description { font-size: 11px; }
            .food-price { font-size: 15px; }
            .add-button { padding: 8px 9px; font-size: 11px; }
            .service-panel { padding: 13px 14px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
    </style>
</head>

<body>
    <header class="restaurant-hero">
        <div class="hero-content">
            <div class="d-flex align-items-center gap-3">
                @if($restaurant->logo)
                    <img src="{{ asset('storage/'.$restaurant->logo) }}"
                         class="restaurant-logo"
                         alt="{{ $restaurant->name }} logo">
                @else
                    <div class="restaurant-monogram" aria-hidden="true">
                        {{ mb_strtoupper(mb_substr($restaurant->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <div class="menu-eyebrow">Freshly prepared, warmly served</div>
                    <h1 class="restaurant-name">{{ $restaurant->name }}</h1>
                    <div class="restaurant-meta">
                        @if($restaurant->address)
                            <span>{{ $restaurant->address }}</span>
                        @endif
                        @if($restaurant->phone)
                            <a href="tel:{{ $restaurant->phone }}">{{ $restaurant->phone }}</a>
                        @endif
                    </div>
                </div>
            </div>
            <span class="hero-pill">Digital food menu</span>
        </div>
    </header>

    <main class="menu-main">
        @if($table)
            <div class="service-panel">
                <div>
                    <div class="table-label">Ordering at</div>
                    <div class="table-number">Table {{ $table->table_number }}</div>
                </div>
                <a href="{{ route('menu.order.cart', [
                    'slug' => $restaurant->slug,
                    'token' => $table->qr_token
                ]) }}" class="cart-button">View cart <span aria-hidden="true">&rarr;</span></a>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success menu-alert" role="status">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger menu-alert" role="alert">{{ session('error') }}</div>
        @endif

        @php($menuCategories = $categories->filter(fn ($category) => $category->products->isNotEmpty()))

        @if($menuCategories->isNotEmpty())
            <nav class="category-nav" aria-label="Menu categories">
                @foreach($menuCategories as $category)
                    <a href="#category-{{ $category->id }}" class="category-link">
                        {{ $category->name }}
                    </a>
                @endforeach
            </nav>
        @endif

        @forelse($menuCategories as $category)
            <section id="category-{{ $category->id }}" class="category-section">
                    <div class="category-heading">
                        @if($category->image)
                            <img src="{{ asset('storage/'.$category->image) }}"
                                 class="category-image"
                                 alt="{{ $category->name }}">
                        @endif
                        <div>
                            <h2 class="category-title">{{ $category->name }}</h2>
                            @if($category->description)
                                <p class="category-description">{{ $category->description }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="row g-3">
                        @foreach($category->products as $product)
                            <div class="col-6 col-md-4 col-lg-3">
                                <article class="food-card">
                                    @if($product->image)
                                        <img src="{{ asset('storage/'.$product->image) }}"
                                             class="food-image"
                                             alt="{{ $product->name }}"
                                             loading="lazy">
                                    @else
                                        <div class="food-image d-flex align-items-center justify-content-center">
                                            <span class="text-muted small">Image coming soon</span>
                                        </div>
                                    @endif

                                    <div class="food-card-body">
                                        <span class="food-type {{ $product->food_type }}">
                                            {{ $product->food_type === 'veg' ? 'Veg' : 'Non-veg' }}
                                        </span>
                                        <h3 class="food-name">{{ $product->name }}</h3>
                                        @if($product->description)
                                            <p class="food-description">{{ Str::limit($product->description, 75) }}</p>
                                        @endif

                                        <div class="food-card-bottom">
                                            <span class="food-price">₹{{ number_format($product->price, 2) }}</span>
                                            @if($table)
                                                <form action="{{ route('menu.order.add', [
                                                    'slug' => $restaurant->slug,
                                                    'token' => $table->qr_token
                                                ]) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button type="submit" class="add-button">+ Add</button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
            </section>
        @empty
            <div class="empty-menu">
                <h2 class="category-title mb-2">Menu coming soon</h2>
                <p class="mb-0">Please check back later for our dishes.</p>
            </div>
        @endforelse
    </main>

    <footer class="menu-footer">
        <small>Powered by QR Food Menu</small>
    </footer>
</body>
</html>
