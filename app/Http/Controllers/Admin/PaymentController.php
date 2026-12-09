<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\UpiPaymentSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use App\Services\CurrentRestaurant;

class PaymentController extends Controller
{
    private function restaurant()
    {
        return app(CurrentRestaurant::class)->get();
    }

    public function index()
    {
        $restaurant = $this->restaurant();

        $pendingUpiSubmissions = $restaurant->upiPaymentSubmissions()
            ->where('status', 'pending')
            ->with('order.table')
            ->latest('submitted_at')
            ->paginate(10, ['*'], 'upi_page');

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
            'restaurant',
            'pendingUpiSubmissions',
            'pendingOrders',
            'payments'
        ));
    }

    public function updateSettings(Request $request)
    {
        $restaurant = $this->restaurant();

        $validated = $request->validate([
            'upi_id' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[A-Za-z0-9._-]+@[A-Za-z0-9.-]+$/',
                'required_with:upi_qr',
            ],
            'upi_qr' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_upi_qr' => ['nullable', 'boolean'],
        ]);

        $oldQrCode = $restaurant->upi_qr_code;
        $removeQrCode = $request->boolean('remove_upi_qr');
        unset($validated['remove_upi_qr']);

        if ($request->hasFile('upi_qr')) {
            $validated['upi_qr_code'] = $request->file('upi_qr')
                ->store("restaurants/{$restaurant->id}/payment", 'public');
        } elseif ($removeQrCode || (array_key_exists('upi_id', $validated) && !$validated['upi_id'])) {
            $validated['upi_qr_code'] = null;
        }

        unset($validated['upi_qr']);
        $restaurant->update($validated);

        if ($oldQrCode && array_key_exists('upi_qr_code', $validated) && $oldQrCode !== $validated['upi_qr_code']) {
            Storage::disk('public')->delete($oldQrCode);
        }

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'UPI payment settings updated.');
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

            $submission = $order->upiPaymentSubmission()
                ->where('status', 'pending')
                ->first();

            if ($submission) {
                $submission->update([
                    'status' => $validated['payment_method'] === 'upi' ? 'approved' : 'rejected',
                    'reviewed_at' => now(),
                    'review_notes' => $validated['payment_method'] === 'upi'
                        ? 'Payment verified and recorded by staff.'
                        : 'Order payment was recorded directly by staff.',
                ]);
            }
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

        return view('admin.payments.show', compact('payment', 'restaurant'));
    }

    public function approveUpiSubmission(int $id)
    {
        $restaurant = $this->restaurant();

        DB::transaction(function () use ($restaurant, $id) {
            $submissionQuery = $restaurant->upiPaymentSubmissions()
                ->whereKey($id);
            $order = $restaurant->orders()
                ->whereKey($submissionQuery->value('order_id'))
                ->lockForUpdate()
                ->firstOrFail();
            $submission = $submissionQuery
                ->lockForUpdate()
                ->firstOrFail();

            if ($submission->status !== 'pending') {
                throw ValidationException::withMessages([
                    'payment' => 'This UPI submission has already been reviewed.',
                ]);
            }

            if ($order->status === 'cancelled' || $order->payment_status === 'paid' || $order->payment()->exists()) {
                throw ValidationException::withMessages([
                    'payment' => 'This order cannot receive another payment.',
                ]);
            }

            Payment::create([
                'restaurant_id' => $restaurant->id,
                'order_id' => $order->id,
                'payment_method' => 'upi',
                'amount' => $order->total,
                'reference' => $submission->reference,
                'notes' => 'UPI reference verified by restaurant.',
                'paid_at' => now(),
            ]);

            $order->update(['payment_status' => 'paid']);
            $submission->update([
                'status' => 'approved',
                'reviewed_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'UPI payment approved and recorded.');
    }

    public function rejectUpiSubmission(Request $request, int $id)
    {
        $validated = $request->validate([
            'review_notes' => ['nullable', 'string', 'max:1000'],
        ]);
        $restaurant = $this->restaurant();

        DB::transaction(function () use ($restaurant, $id, $validated) {
            $submissionQuery = $restaurant->upiPaymentSubmissions()
                ->whereKey($id);
            $order = $restaurant->orders()
                ->whereKey($submissionQuery->value('order_id'))
                ->lockForUpdate()
                ->firstOrFail();
            $submission = $submissionQuery
                ->lockForUpdate()
                ->firstOrFail();

            if ($submission->status !== 'pending' || $order->payment_status === 'paid' || $order->status === 'cancelled') {
                throw ValidationException::withMessages([
                    'payment' => 'This UPI submission has already been reviewed.',
                ]);
            }

            $submission->update([
                'status' => 'rejected',
                'reviewed_at' => now(),
                'review_notes' => $validated['review_notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'UPI payment submission rejected.');
    }
}