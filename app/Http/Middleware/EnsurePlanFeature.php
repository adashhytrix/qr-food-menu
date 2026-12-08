<?php

namespace App\Http\Middleware;

use App\Services\CurrentRestaurant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class EnsurePlanFeature
{
    public function handle(
        Request $request,
        Closure $next,
        string $feature
    ): Response {
        if (Auth::guard('staff')->check()) {
            $restaurant = Auth::guard('staff')->user()->restaurant;
            abort_unless($restaurant && $restaurant->status, 403);
        } else {
            $restaurant = app(CurrentRestaurant::class)->get();
        }

        $restaurant->load('currentSubscription.plan');

        $subscription = $restaurant->currentSubscription;

        if (!$subscription || !$subscription->isValid() || !$subscription->plan) {
            return redirect()
                ->route(
                    Auth::guard('staff')->check()
                        ? 'staff.dashboard'
                        : 'admin.dashboard'
                )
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