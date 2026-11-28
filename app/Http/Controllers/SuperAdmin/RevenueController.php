<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RevenueController extends Controller
{
    public function index()
    {
        $today = now();

        // Total collected revenue
        $totalRevenue = SubscriptionPayment::where('status', 'paid')
            ->sum('amount');

        // Current month revenue
        $monthlyRevenue = SubscriptionPayment::where('status', 'paid')
            ->whereYear('paid_at', $today->year)
            ->whereMonth('paid_at', $today->month)
            ->sum('amount');

        // Current year revenue
        $yearlyRevenue = SubscriptionPayment::where('status', 'paid')
            ->whereYear('paid_at', $today->year)
            ->sum('amount');

        // Pending collections
        $pendingRevenue = SubscriptionPayment::where('status', 'pending')
            ->sum('amount');

        // Payment counts
        $totalPayments = SubscriptionPayment::count();

        $paidPayments = SubscriptionPayment::where('status', 'paid')
            ->count();

        $pendingPayments = SubscriptionPayment::where('status', 'pending')
            ->count();

        // Subscription status counts
        $activeSubscriptions = Subscription::where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>', now());
            })
            ->count();

        $trialSubscriptions = Subscription::where('status', 'trial')
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>', now());
            })
            ->count();

        $expiredSubscriptions = Subscription::where('status', 'expired')
            ->orWhere(function ($query) {
                $query->whereIn('status', ['active', 'trial'])
                    ->whereNotNull('ends_at')
                    ->where('ends_at', '<=', now());
            })
            ->count();

        $cancelledSubscriptions = Subscription::where('status', 'cancelled')
            ->count();

        // Last 12 months revenue
        $monthlyData = SubscriptionPayment::selectRaw(
                'YEAR(paid_at) as year, MONTH(paid_at) as month, SUM(amount) as revenue'
            )
            ->where('status', 'paid')
            ->whereNotNull('paid_at')
            ->where('paid_at', '>=', $today->copy()->subMonths(11)->startOfMonth())
            ->groupByRaw('YEAR(paid_at), MONTH(paid_at)')
            ->orderByRaw('YEAR(paid_at), MONTH(paid_at)')
            ->get()
            ->keyBy(fn ($item) => $item->year . '-' . $item->month);

        $chartLabels = [];
        $chartRevenue = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = $today->copy()->startOfMonth()->subMonths($i);
            $key = $date->year . '-' . $date->month;

            $chartLabels[] = $date->format('M Y');
            $chartRevenue[] = (float) ($monthlyData[$key]->revenue ?? 0);
        }

        // Plan-wise collected revenue
        $planRevenue = Plan::leftJoin(
                'subscriptions',
                'plans.id',
                '=',
                'subscriptions.plan_id'
            )
            ->leftJoin(
                'subscription_payments',
                function ($join) {
                    $join->on(
                        'subscriptions.id',
                        '=',
                        'subscription_payments.subscription_id'
                    )->where('subscription_payments.status', '=', 'paid');
                }
            )
            ->select(
                'plans.id',
                'plans.name'
            )
            ->selectRaw('COALESCE(SUM(subscription_payments.amount), 0) as revenue')
            ->groupBy('plans.id', 'plans.name')
            ->orderByDesc('revenue')
            ->get();

        // Recent payments
        $recentPayments = SubscriptionPayment::with([
                'restaurant',
                'subscription.plan',
            ])
            ->latest()
            ->limit(10)
            ->get();

        return view('super-admin.revenue.index', compact(
            'totalRevenue',
            'monthlyRevenue',
            'yearlyRevenue',
            'pendingRevenue',
            'totalPayments',
            'paidPayments',
            'pendingPayments',
            'activeSubscriptions',
            'trialSubscriptions',
            'expiredSubscriptions',
            'cancelledSubscriptions',
            'chartLabels',
            'chartRevenue',
            'planRevenue',
            'recentPayments'
        ));
    }
}

