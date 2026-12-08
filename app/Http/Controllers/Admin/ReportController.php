<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Services\CurrentRestaurant;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
        ]);

        $from = Carbon::parse(
            $validated['from'] ?? now()->toDateString()
        )->startOfDay();

        $to = Carbon::parse(
            $validated['to'] ?? now()->toDateString()
        )->endOfDay();

        $restaurant = app(CurrentRestaurant::class)->get();

        $ordersQuery = $restaurant->orders()
            ->whereBetween('created_at', [$from, $to]);

        // Order statistics
        $totalOrders = (clone $ordersQuery)->count();

        $completedOrders = (clone $ordersQuery)
            ->where('status', 'completed')
            ->count();

        $cancelledOrders = (clone $ordersQuery)
            ->where('status', 'cancelled')
            ->count();

        // Revenue includes only paid orders
        $totalSales = (clone $ordersQuery)
            ->where('payment_status', 'paid')
            ->sum('total');

        $pendingPayments = (clone $ordersQuery)
            ->where('payment_status', 'pending')
            ->sum('total');

        // Daily sales report
        $dailySales = (clone $ordersQuery)
            ->where('payment_status', 'paid')
            ->selectRaw('DATE(created_at) as sale_date')
            ->selectRaw('SUM(total) as total_sales')
            ->selectRaw('COUNT(*) as total_orders')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('sale_date')
            ->get();

        // Best-selling food items
        $bestSellingItems = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.restaurant_id', $restaurant->id)
            ->whereBetween('orders.created_at', [$from, $to])
            ->where('orders.payment_status', 'paid')
            ->where('orders.status', '!=', 'cancelled')
            ->select('order_items.product_name')
            ->selectRaw('SUM(order_items.quantity) as total_quantity')
            ->selectRaw('SUM(order_items.total) as total_revenue')
            ->groupBy('order_items.product_name')
            ->orderByDesc('total_quantity')
            ->limit(10)
            ->get();

        return view('admin.reports.index', compact(
            'from',
            'to',
            'totalOrders',
            'completedOrders',
            'cancelledOrders',
            'totalSales',
            'pendingPayments',
            'dailySales',
            'bestSellingItems'
        ));
    }
}

