<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicMenuController;
use App\Http\Controllers\Admin\RestaurantTableController;
use App\Http\Controllers\Restaurant\Auth\RegistrationController;
use App\Http\Controllers\Restaurant\Auth\LoginController;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\CustomerOrderController;


Route::get('/', function () {
    return view('welcome');
});
Route::prefix('menu/{slug}/table/{token}')
    ->name('menu.order.')
    ->group(function () {

        Route::post('/cart/add', [CustomerOrderController::class, 'add'])
            ->name('add');

        Route::get('/cart', [CustomerOrderController::class, 'cart'])
            ->name('cart');

        Route::post('/cart/update', [CustomerOrderController::class, 'update'])
            ->name('update');

        Route::delete('/cart/remove/{productId}', [CustomerOrderController::class, 'remove'])
            ->name('remove');

        Route::post('/checkout', [CustomerOrderController::class, 'checkout'])
            ->name('checkout');
    });

Route::get('/menu/{slug}/order-success/{order}', [
    CustomerOrderController::class,
    'success'
])->name('menu.order.success');

Route::get('/menu/{slug}', [PublicMenuController::class, 'index'])
    ->name('menu.index');

    Route::get('/menu/{slug}/table/{token}', [PublicMenuController::class, 'index'])
    ->name('menu.table');

// Route::get('/menu/{slug}', [PublicMenuController::class, 'index'])
//     ->name('menu.index');



// Restaurant owner guest routes
Route::middleware('guest:web')->group(function () {

    Route::get('/restaurant/register', [RegistrationController::class, 'create'])
        ->name('restaurant.register');

    Route::post('/restaurant/register', [RegistrationController::class, 'store'])
        ->name('restaurant.register.store');

    Route::get('/restaurant/login', [LoginController::class, 'create'])
        ->name('restaurant.login');

    Route::post('/restaurant/login', [LoginController::class, 'store'])
        ->name('restaurant.login.store');
});

// Restaurant owner authenticated routes
Route::middleware('auth:web')
    ->prefix('restaurant')
    ->name('restaurant.')
    ->group(function () {

        Route::get('/dashboard', function () {
            $user = Auth::guard('web')->user();

            abort_unless(
                $user->role === 'owner' &&
                $user->status &&
                $user->restaurant &&
                $user->restaurant->status,
                403
            );

            $restaurant = $user->restaurant;

            return view('restaurant.dashboard', compact(
                'user',
                'restaurant'
            ));
        })->name('dashboard');

        Route::post('/logout', [LoginController::class, 'destroy'])
            ->name('logout');
    });
