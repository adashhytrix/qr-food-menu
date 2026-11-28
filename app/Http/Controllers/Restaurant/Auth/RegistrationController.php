<?php

namespace App\Http\Controllers\Restaurant\Auth;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Restaurant;
use App\Models\User;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RegistrationController extends Controller
{
    public function create()
    {
        return view('restaurant.auth.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'restaurant_name' => [
                'required',
                'string',
                'max:150',
            ],
            'owner_name' => [
                'required',
                'string',
                'max:100',
            ],
            'email' => [
                'required',
                'email',
                'max:150',
                'unique:users,email',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        $user = DB::transaction(function () use ($validated) {

            $freePlan = Plan::where('slug', 'free')
                ->where('is_active', true)
                ->firstOrFail();

            $slug = Str::slug($validated['restaurant_name']);

            // Make restaurant slug unique.
            $baseSlug = $slug ?: 'restaurant';
            $slug = $baseSlug . '-' . Str::lower(Str::random(6));

            $restaurant = Restaurant::create([
                'name' => $validated['restaurant_name'],
                'slug' => $slug,
                'phone' => $validated['phone'] ?? null,
                'status' => true,
            ]);

            $user = $restaurant->users()->create([
                'name' => $validated['owner_name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'owner',
                'status' => true,
            ]);

            Subscription::create([
                'restaurant_id' => $restaurant->id,
                'plan_id' => $freePlan->id,
                'billing_cycle' => 'trial',
                'amount' => 0,
                'starts_at' => now(),
                'ends_at' => now()->addDays(14),
                'status' => 'trial',
            ]);

            return $user;
        });

        Auth::guard('web')->login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('restaurant.dashboard')
            ->with('success', 'Your restaurant account has been created successfully.');
    }
}

