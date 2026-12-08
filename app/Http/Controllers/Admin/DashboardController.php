<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CurrentRestaurant;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $restaurant = app(CurrentRestaurant::class)
            ->get()
            ->load('currentSubscription.plan');

        $subscription = $restaurant->currentSubscription;
        $orders = $restaurant->orders();
        $month = now();

        $totalOrders = (clone $orders)
            ->whereYear('created_at', $month->year)
            ->whereMonth('created_at', $month->month)
            ->count();

        $paidSales = (clone $orders)
            ->where('payment_status', 'paid')
            ->whereYear('created_at', $month->year)
            ->whereMonth('created_at', $month->month)
            ->sum('total');

        $pendingOrders = (clone $orders)
            ->whereIn('status', ['pending', 'accepted', 'preparing'])
            ->count();

        $productsCount = $restaurant->products()->count();
        $recentOrders = $restaurant->orders()
            ->with('table')
            ->latest()
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact(
            'restaurant',
            'subscription',
            'totalOrders',
            'paidSales',
            'pendingOrders',
            'productsCount',
            'recentOrders'
        ));
    }
}
