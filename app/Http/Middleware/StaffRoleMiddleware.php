<?php

namespace App\Http\Middleware;


use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class StaffRoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        $staff = Auth::guard('staff')->user();

        if (!$staff || !$staff->status || !$staff->restaurant?->status) {
            Auth::guard('staff')->logout();

            return redirect()->route('staff.login');
        }

        if (!in_array($staff->role, $roles, true)) {
            abort(403, 'You are not authorized to access this page.');
        }

        return $next($request);
    }
}
