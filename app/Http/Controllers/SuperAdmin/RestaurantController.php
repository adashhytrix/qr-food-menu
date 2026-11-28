<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    public function index(Request $request)
    {
        $query = Restaurant::with('currentSubscription.plan')
            ->withCount([
                'products',
                'tables',
                'orders',
                'staff',
            ]);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Status filter
        // if ($request->filled('status')) {
        //     $query->where(
        //         'status',
        //         $request->status === 'active'
        //     );
        // }

        if ($request->filled('status')) {
    $request->validate([
        'status' => ['required', 'in:active,inactive'],
    ]);

    $query->where(
        'status',
        $request->status === 'active'
    );
}
        $restaurants = $query->latest()->paginate(10)->withQueryString();

        return view('super-admin.restaurants.index', compact('restaurants'));
    }

    public function show(int $id)
    {
        $restaurant = Restaurant::with([
            'currentSubscription.plan',
            'subscriptions.plan',
        ])
        ->withCount([
            'products',
            'tables',
            'orders',
            'staff',
        ])
        ->findOrFail($id);

        return view('super-admin.restaurants.show', compact('restaurant'));
    }

    public function updateStatus(int $id)
    {
        $restaurant = Restaurant::findOrFail($id);

        $restaurant->update([
            'status' => !$restaurant->status,
        ]);

        return redirect()
            ->route('super-admin.restaurants.index')
            ->with(
                'success',
                $restaurant->status
                    ? 'Restaurant activated successfully.'
                    : 'Restaurant suspended successfully.'
            );
    }
}