<?php

namespace App\Services;

use App\Models\Restaurant;
use Illuminate\Validation\ValidationException;

class PlanLimitService
{
    public function check(
        Restaurant $restaurant,
        string $type
    ): void {
        $subscription = $restaurant->currentSubscription;

        if (!$subscription || !$subscription->isValid()) {
            throw ValidationException::withMessages([
                'subscription' => 'Your subscription is expired. Please renew your plan.',
            ]);
        }

        $plan = $subscription->plan;
        if (!$plan) {
            throw ValidationException::withMessages([
                'subscription' => 'Your subscription plan is unavailable. Please contact support.',
            ]);
        }

        $limits = [
            'products' => [
                'column' => 'max_products',
                'model' => $restaurant->products(),
            ],
            'tables' => [
                'column' => 'max_tables',
                'model' => $restaurant->tables(),
            ],
            'staff' => [
                'column' => 'max_staff',
                'model' => $restaurant->staff(),
            ],
        ];
// dd($limits,!isset($limits[$type]));
        if (!isset($limits[$type])) {
            throw new \InvalidArgumentException('Invalid plan limit type.');
        }

        $limit = (int) $plan->{$limits[$type]['column']};
        $currentCount = $limits[$type]['model']->count();
// dd($currentCount,$limit,$currentCount >= $limit);
        if ($currentCount >= $limit) {
            throw ValidationException::withMessages([
                'subscription' => "Your {$plan->name} plan allows a maximum of {$limit} {$type}. Please upgrade your plan.",
            ]);
        }
    }
}