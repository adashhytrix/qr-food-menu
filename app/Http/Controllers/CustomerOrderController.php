<?php

namespace App\Http\Controllers;


use App\Models\Order;
use App\Models\Product;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CustomerOrderController extends Controller
{
    private function getRestaurant(string $slug)
    {
        return Restaurant::where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();
    }

    private function getTable(Restaurant $restaurant, string $token)
    {
        return $restaurant->tables()
            ->where('qr_token', $token)
            ->where('status', true)
            ->firstOrFail();
    }

    private function cartKey(Restaurant $restaurant, $table): string
    {
        return "qr_cart_{$restaurant->id}_{$table->id}";
    }

    public function add(Request $request, string $slug, string $token)
    {
        $request->validate([
            'product_id' => ['required', 'integer'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $restaurant = $this->getRestaurant($slug);
        $table = $this->getTable($restaurant, $token);

        $product = Product::where('restaurant_id', $restaurant->id)
            ->where('id', $request->product_id)
            ->where('is_available', true)
            ->whereHas('category', function ($query) {
                $query->where('status', true);
            })
            ->firstOrFail();

        $key = $this->cartKey($restaurant, $table);
        $cart = session()->get($key, []);

        $quantity = (int) ($request->quantity ?? 1);
        $newQuantity = ($cart[$product->id] ?? 0) + $quantity;

        if ($newQuantity > 20) {
            return back()->with('error', 'Maximum 20 units per product.');
        }

        $cart[$product->id] = $newQuantity;

        session()->put($key, $cart);

        return back()->with('success', 'Product added to cart.');
    }

    public function cart(string $slug, string $token)
    {
        $restaurant = $this->getRestaurant($slug);
        $table = $this->getTable($restaurant, $token);

        $key = $this->cartKey($restaurant, $table);
        $cart = session()->get($key, []);

        $products = Product::where('restaurant_id', $restaurant->id)
            ->whereIn('id', array_keys($cart))
            ->where('is_available', true)
            ->get();

        $items = $products->map(function ($product) use ($cart) {
            $product->cart_quantity = $cart[$product->id];
            $product->line_total =
                $product->price * $product->cart_quantity;

            return $product;
        });

        $subtotal = $items->sum('line_total');

        return view('menu.cart', compact(
            'restaurant',
            'table',
            'items',
            'subtotal'
        ));
    }

    public function update(Request $request, string $slug, string $token)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $restaurant = $this->getRestaurant($slug);
        $table = $this->getTable($restaurant, $token);

        $product = Product::where('restaurant_id', $restaurant->id)
            ->where('id', $validated['product_id'])
            ->where('is_available', true)
            ->firstOrFail();

        $key = $this->cartKey($restaurant, $table);
        $cart = session()->get($key, []);

        abort_unless(isset($cart[$product->id]), 404);

        $cart[$product->id] = (int) $validated['quantity'];

        session()->put($key, $cart);

        return back()->with('success', 'Cart updated.');
    }

    public function remove(string $slug, string $token, int $productId)
    {
        $restaurant = $this->getRestaurant($slug);
        $table = $this->getTable($restaurant, $token);

        $key = $this->cartKey($restaurant, $table);
        $cart = session()->get($key, []);

        unset($cart[$productId]);

        session()->put($key, $cart);

        return back()->with('success', 'Product removed from cart.');
    }

    public function checkout(Request $request, string $slug, string $token)
    {
        $validated = $request->validate([
            'payment_method' => ['required', 'in:counter,upi'],
            'customer_name' => ['nullable', 'string', 'max:100'],
            'customer_phone' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[0-9+\-\s()]+$/',
            ],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $restaurant = $this->getRestaurant($slug);
        $table = $this->getTable($restaurant, $token);

        if ($validated['payment_method'] === 'upi' && !$restaurant->upi_id) {
            return back()
                ->withErrors(['payment_method' => 'UPI payments are not configured for this restaurant.'])
                ->withInput();
        }

        $key = $this->cartKey($restaurant, $table);
        $cart = session()->get($key, []);

        if (empty($cart)) {
            return back()->with('error', 'Your cart is empty.');
        }

        $order = DB::transaction(function () use (
            $restaurant,
            $table,
            $cart,
            $validated
        ) {
            $products = Product::where('restaurant_id', $restaurant->id)
                ->whereIn('id', array_keys($cart))
                ->where('is_available', true)
                ->whereHas('category', function ($query) {
                    $query->where('status', true);
                })
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== count($cart)) {
                abort(422, 'One or more products are no longer available.');
            }

            $subtotal = 0;

            foreach ($cart as $productId => $quantity) {
                $product = $products->get($productId);

                if (!$product || $quantity < 1 || $quantity > 20) {
                    abort(422, 'Invalid cart item.');
                }

                $subtotal += $product->price * $quantity;
            }

            $tax = 0;
            $total = $subtotal + $tax;

            $order = Order::create([
                'restaurant_id' => $restaurant->id,
                'restaurant_table_id' => $table->id,
                'order_number' => 'ORD-' . strtoupper(Str::random(10)),
                'customer_name' => $validated['customer_name'] ?? null,
                'customer_phone' => $validated['customer_phone'] ?? null,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'pending',
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($cart as $productId => $quantity) {
                $product = $products->get($productId);

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $quantity,
                    'total' => $product->price * $quantity,
                ]);
            }

            return $order;
        });

        session()->forget($key);

        return redirect()->route('menu.order.success', [
            'slug' => $restaurant->slug,
            'order' => $order->order_number,
        ]);
    }

    public function submitUpiReference(Request $request, string $slug, string $orderNumber)
    {
        $validated = $request->validate([
            'reference' => ['required', 'string', 'min:4', 'max:255'],
        ]);
        $restaurant = $this->getRestaurant($slug);

        abort_unless($restaurant->upi_id, 404);

        $isAwaitingPayment = DB::transaction(function () use ($restaurant, $orderNumber, $validated) {
            $order = $restaurant->orders()
                ->where('order_number', $orderNumber)
                ->where('payment_method', 'upi')
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status === 'cancelled' || $order->payment_status === 'paid' || $order->payment()->exists()) {
                return false;
            }

            $order->upiPaymentSubmission()->updateOrCreate(
                ['order_id' => $order->id],
                [
                    'restaurant_id' => $restaurant->id,
                    'reference' => $validated['reference'],
                    'status' => 'pending',
                    'submitted_at' => now(),
                    'reviewed_at' => null,
                    'review_notes' => null,
                ]
            );

            return true;
        });

        if (!$isAwaitingPayment) {
            return back()->with('error', 'This order is not awaiting a UPI payment.');
        }

        return back()->with('success', 'UPI reference submitted. The restaurant will verify your payment.');
    }

    public function success(string $slug, string $order)
    {
        $restaurant = $this->getRestaurant($slug);

        $order = Order::with(['items', 'table', 'upiPaymentSubmission'])
            ->where('restaurant_id', $restaurant->id)
            ->where('order_number', $order)
            ->firstOrFail();

        return view('menu.success', compact('restaurant', 'order'));
    }
}