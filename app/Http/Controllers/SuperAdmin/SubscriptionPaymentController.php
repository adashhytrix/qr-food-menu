<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SubscriptionPaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = SubscriptionPayment::with([
            'restaurant',
            'subscription.plan',
        ])->latest();

        if ($request->filled('status')) {
            $request->validate([
                'status' => [
                    Rule::in(['pending', 'paid', 'failed', 'refunded']),
                ],
            ]);

            $query->where('status', $request->status);
        }

        $payments = $query->paginate(15)->withQueryString();

        $totalRevenue = SubscriptionPayment::where('status', 'paid')
            ->sum('amount');

        $pendingAmount = SubscriptionPayment::where('status', 'pending')
            ->sum('amount');

        return view('super-admin.subscription-payments.index', compact(
            'payments',
            'totalRevenue',
            'pendingAmount'
        ));
    }

    public function create()
    {
        $subscriptions = Subscription::with(['restaurant', 'plan'])
            ->whereIn('status', ['active', 'trial'])
            ->latest()
            ->get();

        return view(
            'super-admin.subscription-payments.create',
            compact('subscriptions')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subscription_id' => [
                'required',
                'exists:subscriptions,id',
            ],
            'payment_method' => [
                'required',
                Rule::in(['cash', 'upi', 'bank_transfer']),
            ],
            'transaction_id' => [
                'nullable',
                'string',
                'max:150',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        DB::transaction(function () use ($validated) {
            $subscription = Subscription::with('plan')
                ->lockForUpdate()
                ->findOrFail($validated['subscription_id']);

            abort_unless(
                in_array($subscription->status, ['active', 'trial'], true),
                422,
                'Payments can only be recorded for active or trial subscriptions.'
            );

            SubscriptionPayment::create([
                'subscription_id' => $subscription->id,
                'restaurant_id' => $subscription->restaurant_id,
                'payment_number' => 'SUBPAY-' . strtoupper(Str::random(10)),
                'payment_method' => $validated['payment_method'],
                'transaction_id' => $validated['transaction_id'] ?? null,
                'amount' => $subscription->amount,
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('super-admin.subscription-payments.index')
            ->with('success', 'Payment record created with pending status.');
    }

    public function show(SubscriptionPayment $subscriptionPayment)
    {
        $subscriptionPayment->load([
            'restaurant',
            'subscription.plan',
        ]);

        return view(
            'super-admin.subscription-payments.show',
            compact('subscriptionPayment')
        );
    }

    public function markPaid(SubscriptionPayment $subscriptionPayment)
    {
        DB::transaction(function () use ($subscriptionPayment) {
            $payment = SubscriptionPayment::whereKey($subscriptionPayment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->status !== 'pending') {
                abort(422, 'Only pending payments can be marked as paid.');
            }

            $payment->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);
        });

        return back()->with('success', 'Payment marked as paid.');
    }
}
