<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Services\CurrentRestaurant;

class ProfileController extends Controller
{
    public function index()
    {
        $restaurant = app(CurrentRestaurant::class)
            ->get()
            ->load('currentSubscription.plan');
        $subscription = $restaurant->currentSubscription;
        $admin = Auth::guard('web')->user();

        return view('admin.profile.index', compact(
            'admin',
            'subscription',
            'restaurant'
        ));
    }

    public function update(Request $request)
    {
        $restaurant = app(CurrentRestaurant::class)->get();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
        ]);

        $oldLogo = $restaurant->logo;
        $removeLogo = $request->boolean('remove_logo');
        unset($validated['remove_logo']);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')
                ->store('restaurants/logos', 'public');
        } elseif ($removeLogo) {
            $validated['logo'] = null;
        }

        $restaurant->update($validated);

        if ($oldLogo && array_key_exists('logo', $validated) && $oldLogo !== $validated['logo']) {
            Storage::disk('public')->delete($oldLogo);
        }

        return redirect()
            ->route('admin.profile.index')
            ->with('success', 'Restaurant profile updated successfully.');
    }
}