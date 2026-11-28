<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\Subscription;
use App\Models\Plan;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRestaurants = Restaurant::count();

        $activeRestaurants = Restaurant::where('status', true)->count();

        $totalPlans = Plan::where('is_active', true)->count();

        $activeSubscriptions = Subscription::whereIn(
            'status',
            ['active', 'trial']
        )
        ->where(function ($query) {
            $query->whereNull('ends_at')
                ->orWhere('ends_at', '>', now());
        })
        ->count();

        $expiredSubscriptions = Subscription::where('status', 'expired')
            ->count();

        // These are recorded restaurant-order payments, not SaaS
        // subscription revenue. Keep the two revenue types separate.
        $restaurantOrderPayments = Payment::sum('amount');

        return view('super-admin.dashboard', compact(
            'totalRestaurants',
            'activeRestaurants',
            'totalPlans',
            'activeSubscriptions',
            'expiredSubscriptions',
            'restaurantOrderPayments'
        ));
    }
}
