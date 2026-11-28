<?php

namespace App\Http\Middleware;

use App\Models\Restaurant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class EnsurePlanFeature
{
    public function handle(
        Request $request,
        Closure $next,
        string $feature
    ): Response {
        $restaurant = Restaurant::with('currentSubscription.plan')
            ->firstOrFail();

        $subscription = $restaurant->currentSubscription;

        if (!$subscription || !$subscription->isValid()) {
            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'Your subscription is expired. Please renew your plan.');
        }

        $features = $subscription->plan->features ?? [];

        $hasFeature = collect($features)->contains(
            fn ($item) => Str::slug($item) === Str::slug($feature)
        );

        if (!$hasFeature) {
            abort(403, 'This feature is not available in your current plan.');
        }

        return $next($request);
    }
}