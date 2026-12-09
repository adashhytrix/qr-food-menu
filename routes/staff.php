
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Staff\Auth\StaffLoginController;
use App\Http\Controllers\Staff\KitchenController;
use App\Http\Controllers\Staff\StaffDashboardController;
use App\Http\Controllers\Staff\WaiterController;

// Staff Authentication
Route::get('/staff/login', [StaffLoginController::class, 'showLogin'])
    ->name('staff.login');

Route::post('/staff/login', [StaffLoginController::class, 'login'])
    ->name('staff.login.submit');

// Protected Staff Routes
Route::prefix('staff')
    ->name('staff.')
    ->middleware('auth:staff')
    ->group(function () {

        Route::get('/dashboard', StaffDashboardController::class)
            ->middleware('staff.role:manager,kitchen,waiter')
            ->name('dashboard');

        Route::post('/logout', [StaffLoginController::class, 'logout'])
            ->name('logout');

        // Manager and Kitchen
        Route::middleware('staff.role:manager,kitchen')->group(function () {

            Route::get('/kitchen', [KitchenController::class, 'index'])
                ->middleware('plan.feature:Kitchen Display')
                ->name('kitchen');

            Route::patch('/kitchen/{id}/status', [
                KitchenController::class,
                'updateStatus'
            ])->middleware('plan.feature:Kitchen Display')
                ->name('kitchen.status');

        });

        // Manager Only
        Route::middleware('staff.role:manager')->group(function () {

            // Manager routes later

        });

        // Waiter and manager service tools
        Route::middleware('staff.role:manager,waiter')->group(function () {

            Route::get('/waiter', [WaiterController::class, 'index'])
                ->name('waiter.index');

            Route::get('/waiter/table/{tableId}/create-order', [
                WaiterController::class,
                'createOrder'
            ])->name('waiter.create-order');

            Route::post('/waiter/table/{tableId}/create-order', [
                WaiterController::class,
                'storeOrder'
            ])->name('waiter.store-order');

            Route::get('/waiter/table/{tableId}/orders', [
                WaiterController::class,
                'tableOrders'
            ])->name('waiter.table-orders');

            // Serve Ready Order
            Route::post('/waiter/orders/{id}/serve', [
                WaiterController::class,
                'serveOrder'
            ])->name('waiter.serve');

        });

    });
