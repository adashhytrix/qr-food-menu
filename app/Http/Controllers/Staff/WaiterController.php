<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Restaurant;
use App\Models\RestaurantTable;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class WaiterController extends Controller
{
    private function restaurant(): Restaurant
    {
        return Auth::guard('staff')->user()->restaurant;
    }

    // public function index()
    // {
    //     $restaurant = $this->restaurant();

    //     $tables = $restaurant->tables()
    //         ->where('status', true)
    //         ->with(['orders' => function ($query) {
    //             $query->whereIn('status', [
    //                 'pending', 'accepted', 'preparing', 'ready'
    //             ])->latest();
    //         }])
    //         ->get();

    //     return view('staff.waiter.index', compact('tables'));
    // }

    public function index()
{
    // dd('s');
    $restaurant = $this->restaurant();

    $tables = $restaurant->tables()
        ->where('status', true)
        ->with(['orders' => function ($query) {
            $query->whereIn('status', [
                'pending',
                'accepted',
                'preparing',
                'ready',
                'served'
            ])
            ->with('items')
            ->latest();
        }])
        ->get();

    $readyOrders = $restaurant->orders()
        ->with('items')
        ->where('status', 'ready')
        ->latest()
        ->get();

    $servedOrders = $restaurant->orders()
        ->with('items')
        ->where('status', 'served')
        ->latest()
        ->take(10)
        ->get();

    return view('staff.waiter.index', compact(
        'tables',
        'readyOrders',
        'servedOrders'
    ));
}
public function serveOrder($id)
{
    $restaurant = $this->restaurant();

    $order = DB::transaction(function () use (
        $restaurant,
        $id
    ) {
        $order = $restaurant->orders()
            ->where('id', $id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($order->status !== 'ready') {
            return false;
        }

        $order->update([
            'status' => 'served',
        ]);

        return true;
    });

    if (!$order) {
        return back()->with(
            'error',
            'Only ready orders can be served.'
        );
    }

    return back()->with(
        'success',
        'Order marked as served successfully.'
    );
}
    public function createOrder($tableId)
    {
        $restaurant = $this->restaurant();

        $table = $restaurant->tables()
            ->where('status', true)
            ->findOrFail($tableId);

        $products = $restaurant->products()
            ->where('is_available', true)
            ->whereHas('category', function ($query) {
                $query->where('status', true);
            })
            ->with('category')
            ->orderBy('name')
            ->get();

        return view('staff.waiter.create-order', compact(
            'table',
            'products'
        ));
    }

    public function storeOrder(Request $request, $tableId)
    {
        $restaurant = $this->restaurant();

        $table = $restaurant->tables()
            ->where('status', true)
            ->findOrFail($tableId);

        $validated = $request->validate([
            'customer_name' => 'nullable|string|max:100',
            'customer_phone' => [
                'nullable',
                'regex:/^[0-9]{10}$/',
            ],
            'notes' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.product_id' => [
                'required',
                'integer',
                'distinct',
            ],
            'items.*.quantity' => 'required|integer|min:1|max:20',
        ]);

        $order = DB::transaction(function () use (
            $validated,
            $restaurant,
            $table
        ) {
            $items = collect($validated['items']);

            $products = Product::where('restaurant_id', $restaurant->id)
                ->whereIn('id', $items->pluck('product_id'))
                ->where('is_available', true)
                ->whereHas('category', function ($query) {
                    $query->where('status', true);
                })
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== $items->count()) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'items' => 'One or more products are unavailable.',
                ]);
            }

            $subtotal = 0;

            foreach ($items as $item) {
                $subtotal += $products[$item['product_id']]->price
                    * $item['quantity'];
            }

            $order = $restaurant->orders()->create([
                'restaurant_table_id' => $table->id,
                'order_number' => 'ORD-' . Str::upper(Str::random(10)),
                'customer_name' => $validated['customer_name'] ?? null,
                'customer_phone' => $validated['customer_phone'] ?? null,
                'subtotal' => $subtotal,
                'tax' => 0,
                'total' => $subtotal,
                'payment_method' => 'counter',
                'payment_status' => 'pending',
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($items as $item) {
                $product = $products[$item['product_id']];
                $quantity = $item['quantity'];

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

        return redirect()
            ->route('staff.waiter.index')
            ->with('success', 'Order created successfully: ' . $order->order_number);
    }

    public function tableOrders($tableId)
    {
        $restaurant = $this->restaurant();

        $table = $restaurant->tables()
            ->findOrFail($tableId);

        $orders = $restaurant->orders()
            ->with('items')
            ->where('restaurant_table_id', $table->id)
            ->latest()
            ->paginate(10);

        return view('staff.waiter.table-orders', compact(
            'table',
            'orders'
        ));
    }
}

