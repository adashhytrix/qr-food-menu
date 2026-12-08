<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Services\CurrentRestaurant;

class KitchenController extends Controller
{
        private function restaurant(): Restaurant
        {
            if (Auth::guard('staff')->check()) {
                $restaurant = Auth::guard('staff')->user()->restaurant;
                abort_unless($restaurant && $restaurant->status, 403);

                return $restaurant;
            }

            return app(CurrentRestaurant::class)->get();
        }

    public function index()
    {
        $restaurant = $this->restaurant();

        $orders = $restaurant->orders()
            ->with(['items', 'table'])
            ->whereIn('status', [
                'pending',
                'accepted',
                'preparing',
                'ready',
            ])
            ->oldest()
            ->get();

        return view('kitchen.index', compact('orders'));
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['accepted', 'preparing', 'ready']),
            ],
        ]);

        $order = $this->restaurant()
            ->orders()
            ->findOrFail($id);

        $transitions = [
            'pending' => ['accepted'],
            'accepted' => ['preparing'],
            'preparing' => ['ready'],
            'ready' => [],
        ];

        if (!in_array(
            $validated['status'],
            $transitions[$order->status] ?? [],
            true
        )) {
            return back()->with('error', 'Invalid kitchen status update.');
        }

        $order->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Order updated successfully.');
    }
}

