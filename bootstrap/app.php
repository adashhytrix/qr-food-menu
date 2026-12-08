<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
// use Throwable;
use Illuminate\Http\Request;
use Illuminate\Auth\AuthenticationException;
use App\Http\Middleware\StaffRoleMiddleware;
// use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\EnsurePlanFeature;
use App\Http\Middleware\EnsureRestaurantOwner;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        // api: __DIR__.'/../routes/api.php',
        // admin: __DIR__.'/../routes/admin.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
        Route::middleware('web')
            ->group(base_path('routes/admin.php'));
             Route::middleware('web')
            ->group(base_path('routes/staff.php'));
              Route::middleware('web')
            ->group(base_path('routes/super_admin.php'));
    },
    )
    ->withMiddleware(function (Middleware $middleware): void {
          $middleware->alias([
            'permission.resource' => \App\Http\Middleware\CheckPermission::class,
             'role' => \App\Http\Middleware\RoleMiddleware::class,
             'staff.role' => StaffRoleMiddleware::class,
              'plan.feature' => EnsurePlanFeature::class,
              'restaurant.owner' => EnsureRestaurantOwner::class,
        ]);
       $middleware->redirectUsersTo(
         function (Request $request) {
          
            if ($request->is('staff') || $request->is('staff/*')) {
                return route('staff.dashboard');
            }

            if ($request->is('admin') || $request->is('admin/*')) {
                return route('admin.dashboard');
            }

            if ($request->is('super-admin') || $request->is('super-admin/*')) {
                return route('super-admin.dashboard');
            }
            if ($request->is('restaurant') || $request->is('restaurant/*')) {
                return route('admin.dashboard');
            }

            return route('admin.dashboard');
        }
      //  fn ($request) => route('admin.dashboard')
    );

    // Guest ko admin login page par redirect karein
    $middleware->redirectGuestsTo(
          function (Request $request) {
     if ($request->is('super-admin') || $request->is('super-admin/*')) {
            return route('super-admin.login');
        }

        if ($request->is('admin') || $request->is('admin/*')) {
            return route('admin.login.index');
        }

        if ($request->is('staff') || $request->is('staff/*')) {
            return route('staff.login');
        }

        return route('restaurant.login');
        // fn (Request $request) => route('admin.login.index')
          });
    
    
    })
    ->withExceptions(function (Exceptions $exceptions): void {
           $exceptions->shouldRenderJsonWhen(
        fn (Request $request, Throwable $e) =>
            $request->is('api/*') || $request->expectsJson()
    );

    $exceptions->render(function (
        AuthenticationException $e,
        Request $request
    ) {
        if ($request->is('api/*')) {
            return response()->json([
                'success' => false,
                'message' => 'Please login first to access this resource.',
                'error' => 'UNAUTHENTICATED',
            ], 401);
        }
    });
    })->create();
