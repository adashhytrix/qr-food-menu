<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Services\CurrentRestaurant;

class OrderController extends Controller
{
    private function restaurant(): Restaurant
    {
        return app(CurrentRestaurant::class)->get();
    }

    public function index(Request $request)
    {
        $restaurant = $this->restaurant();

        $query = $restaurant->orders()
            ->with(['items', 'table'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = $this->restaurant()
            ->orders()
            ->with(['items', 'table'])
            ->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'accepted',
                    'preparing',
                    'ready',
                    'completed',
                    'cancelled',
                ]),
            ],
        ]);

        $order = $this->restaurant()
            ->orders()
            ->findOrFail($id);

        $allowedTransitions = [
            'pending' => ['accepted', 'cancelled'],
            'accepted' => ['preparing', 'cancelled'],
            'preparing' => ['ready', 'cancelled'],
            'ready' => ['completed', 'cancelled'],
            'completed' => [],
            'cancelled' => [],
        ];

        $newStatus = $validated['status'];

        if (!in_array($newStatus, $allowedTransitions[$order->status] ?? [], true)) {
            return back()->with('error', 'This order status change is not allowed.');
        }

        DB::transaction(function () use ($order, $newStatus) {
            $order->update([
                'status' => $newStatus,
            ]);

            if ($newStatus === 'cancelled') {
                $order->upiPaymentSubmission()
                    ->where('status', 'pending')
                    ->update([
                        'status' => 'rejected',
                        'reviewed_at' => now(),
                        'review_notes' => 'Order was cancelled.',
                    ]);
            }
        });

        return back()->with('success', 'Order status updated successfully.');
    }
}