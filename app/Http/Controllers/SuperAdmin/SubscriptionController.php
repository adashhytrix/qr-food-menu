<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Restaurant;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = Subscription::with(['restaurant', 'plan'])
            ->latest()
            ->paginate(15);

        return view('super-admin.subscriptions.index', compact('subscriptions'));
    }

    public function create()
    {
        $restaurants = Restaurant::orderBy('name')->get();
        $plans = Plan::where('is_active', true)->orderBy('monthly_price')->get();

        return view('super-admin.subscriptions.create', compact(
            'restaurants',
            'plans'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'restaurant_id' => [
                'required',
                'exists:restaurants,id',
            ],
            'plan_id' => [
                'required',
                Rule::exists('plans', 'id')->where('is_active', true),
            ],
            'billing_cycle' => [
                'required',
                Rule::in(['monthly', 'yearly']),
            ],
        ]);

        DB::transaction(function () use ($validated) {
            $restaurant = Restaurant::whereKey($validated['restaurant_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Close any existing active/trial subscription.
            $restaurant->subscriptions()
                ->whereIn('status', ['active', 'trial'])
                ->update([
                    'status' => 'cancelled',
                    'cancelled_at' => now(),
                ]);

            $plan = Plan::whereKey($validated['plan_id'])
                ->where('is_active', true)
                ->firstOrFail();

            $amount = $validated['billing_cycle'] === 'yearly'
                ? $plan->yearly_price
                : $plan->monthly_price;

            $startsAt = now();

            $endsAt = $validated['billing_cycle'] === 'yearly'
                ? $startsAt->copy()->addYear()
                : $startsAt->copy()->addMonth();

            $restaurant->subscriptions()->create([
                'plan_id' => $plan->id,
                'billing_cycle' => $validated['billing_cycle'],
                'amount' => $amount,
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'status' => 'active',
            ]);
        });

        return redirect()
            ->route('super-admin.subscriptions.index')
            ->with('success', 'Subscription assigned successfully.');
    }

    public function show(Subscription $subscription)
    {
        $subscription->load(['restaurant', 'plan']);

        $history = Subscription::with('plan')
            ->where('restaurant_id', $subscription->restaurant_id)
            ->latest()
            ->get();

        return view('super-admin.subscriptions.show', compact(
            'subscription',
            'history'
        ));
    }

    public function extend(Request $request, Subscription $subscription)
    {
        $validated = $request->validate([
            'days' => ['required', 'integer', 'min:1', 'max:3650'],
        ]);

        if (!in_array($subscription->status, ['active', 'trial'], true)) {
            return back()->with('error', 'Only active subscriptions can be extended.');
        }

        if ($subscription->ends_at && $subscription->ends_at->isPast()) {
            return back()->with('error', 'This subscription has expired. Assign a new subscription instead.');
        }

        $baseDate = $subscription->ends_at ?? now();

        $subscription->update([
            'ends_at' => $baseDate->copy()->addDays((int) $validated['days']),
        ]);

        return back()->with('success', 'Subscription expiry date extended successfully.');
    }

    public function cancel(Subscription $subscription)
    {
        if (!in_array($subscription->status, ['active', 'trial'], true)) {
            return back()->with('error', 'This subscription is not active.');
        }

        $subscription->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        return back()->with('success', 'Subscription cancelled successfully.');
    }
}

