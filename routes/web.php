<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicMenuController;
use App\Http\Controllers\Admin\RestaurantTableController;
use App\Http\Controllers\Restaurant\Auth\RegistrationController;
use App\Http\Controllers\Restaurant\Auth\LoginController;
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

Route::post('/menu/{slug}/order/{order}/upi-reference', [
    CustomerOrderController::class,
    'submitUpiReference'
])->name('menu.order.upi-reference');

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
Route::middleware(['auth:web', 'restaurant.owner'])
    ->prefix('restaurant')
    ->name('restaurant.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return redirect()->route('admin.dashboard');
        })->name('dashboard');

        Route::post('/logout', [LoginController::class, 'destroy'])
            ->name('logout');
    });
