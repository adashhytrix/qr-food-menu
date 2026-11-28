<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Restaurant;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    private function restaurant()
    {
        // Temporary single-restaurant development setup.
        // Replace with the authenticated admin's restaurant when onboarding
        // multiple restaurants.
        return Restaurant::firstOrFail();
    }

    public function index()
    {
        $restaurant = $this->restaurant();

        $pendingOrders = $restaurant->orders()
            ->where('payment_status', 'pending')
            ->whereNotIn('status', ['cancelled'])
            ->with('table')
            ->latest()
            ->paginate(10, ['*'], 'pending_page');

        $payments = $restaurant->payments()
            ->with('order.table')
            ->latest('paid_at')
            ->paginate(10, ['*'], 'payments_page');

        return view('admin.payments.index', compact(
            'pendingOrders',
            'payments'
        ));
    }

    public function record(Request $request, int $id)
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:cash,upi',
            'reference' => 'nullable|required_if:payment_method,upi|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        $restaurant = $this->restaurant();

        DB::transaction(function () use ($restaurant, $id, $validated) {
            $order = $restaurant->orders()
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status === 'cancelled') {
                throw ValidationException::withMessages([
                    'payment' => 'Cancelled orders cannot receive payments.',
                ]);
            }

            if ($order->payment_status === 'paid' || $order->payment()->exists()) {
                throw ValidationException::withMessages([
                    'payment' => 'Payment has already been recorded for this order.',
                ]);
            }

            Payment::create([
                'restaurant_id' => $restaurant->id,
                'order_id' => $order->id,
                'payment_method' => $validated['payment_method'],
                'amount' => $order->total,
                'reference' => $validated['reference'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'paid_at' => now(),
            ]);

            $order->update([
                'payment_status' => 'paid',
            ]);
        });

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Payment recorded successfully.');
    }

    public function show(int $id)
    {
        $restaurant = $this->restaurant();

        $payment = $restaurant->payments()
            ->with('order.items', 'order.table')
            ->findOrFail($id);

        return view('admin.payments.show', compact('payment'));
    }
}