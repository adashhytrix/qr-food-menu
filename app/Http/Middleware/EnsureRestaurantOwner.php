<?php

namespace App\Http\Middleware;

use App\Services\CurrentRestaurant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRestaurantOwner
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        app(CurrentRestaurant::class)->get();

        return $next($request);
    }
}
