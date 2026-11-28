<?php

use App\Http\Controllers\SuperAdmin\Auth\SuperAdminLoginController;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\RestaurantController;
use App\Http\Controllers\SuperAdmin\PlanController;

use App\Http\Controllers\SuperAdmin\SubscriptionController;
use App\Http\Controllers\SuperAdmin\SubscriptionPaymentController;
use App\Http\Controllers\SuperAdmin\RevenueController;


// Super Admin Authentication
Route::prefix('super-admin')->name('super-admin.')->group(function () {

    Route::middleware('guest:super_admin')->group(function () {
        Route::get('/login', [SuperAdminLoginController::class, 'showLogin'])
            ->name('login');

        Route::post('/login', [SuperAdminLoginController::class, 'login'])
            ->name('login.submit');
    });

    Route::middleware('auth:super_admin')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        Route::get('/restaurants', [RestaurantController::class, 'index'])
            ->name('restaurants.index');

        Route::get('/restaurants/{id}', [RestaurantController::class, 'show'])
            ->name('restaurants.show');

        Route::patch('/restaurants/{id}/status', [RestaurantController::class, 'updateStatus'])
            ->name('restaurants.status');

        Route::post('/logout', [SuperAdminLoginController::class, 'logout'])
            ->name('logout');


            Route::resource('plans', PlanController::class)
    ->except(['show', 'destroy']);

        Route::patch('/plans/{plan}/status', [PlanController::class, 'updateStatus'])
            ->name('plans.status');

            Route::resource('subscriptions', SubscriptionController::class)
            ->only(['index', 'create', 'store', 'show']);

        Route::patch('/subscriptions/{subscription}/extend',
            [SubscriptionController::class, 'extend']
        )->name('subscriptions.extend');

        Route::patch('/subscriptions/{subscription}/cancel',
            [SubscriptionController::class, 'cancel']
        )->name('subscriptions.cancel');

        Route::resource('subscription-payments', SubscriptionPaymentController::class)
    ->only(['index', 'create', 'store', 'show']);

    Route::patch(
        '/subscription-payments/{subscriptionPayment}/mark-paid',
        [SubscriptionPaymentController::class, 'markPaid']
    )->name('subscription-payments.mark-paid');


    Route::get('/revenue', [RevenueController::class, 'index'])
        ->name('revenue.index');

    });
});