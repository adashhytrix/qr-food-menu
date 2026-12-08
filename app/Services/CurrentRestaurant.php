<?php

namespace App\Services;

use App\Models\Restaurant;
use Illuminate\Support\Facades\Auth;

class CurrentRestaurant
{
    public function get(): Restaurant
    {
        $user = Auth::guard('web')->user();

        abort_unless(
            $user && $user->role === 'owner' && $user->status,
            403
        );

        return $user->restaurant()
            ->where('status', true)
            ->firstOrFail();
    }
}
