<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StaffDashboardController extends Controller
{
    public function __invoke()
    {
        $staff = Auth::guard('staff')->user();
        $restaurant = $staff->restaurant;
        abort_unless($restaurant && $restaurant->status, 403);

        $restaurant->loadMissing('currentSubscription.plan');
        $subscription = $restaurant->currentSubscription;
        $canUseKitchen = $subscription
            && $subscription->isValid()
            && $subscription->plan
            && collect($subscription->plan->features ?? [])->contains(
                fn ($feature) => Str::slug($feature) === Str::slug('Kitchen Display')
            );

        $todayOrdersCount = $restaurant->orders()
            ->whereDate('created_at', today())
            ->count();
        $activeOrdersCount = $restaurant->orders()
            ->whereIn('status', ['pending', 'accepted', 'preparing', 'ready'])
            ->count();
        $readyOrdersCount = $restaurant->orders()
            ->where('status', 'ready')
            ->count();
        $activeTablesCount = $restaurant->tables()
            ->where('status', true)
            ->count();
        $recentOrders = $restaurant->orders()
            ->with('table')
            ->latest()
            ->take(6)
            ->get();

        return view('staff.dashboard', compact(
            'staff',
            'restaurant',
            'canUseKitchen',
            'todayOrdersCount',
            'activeOrdersCount',
            'readyOrdersCount',
            'activeTablesCount',
            'recentOrders'
        ));
    }
}
