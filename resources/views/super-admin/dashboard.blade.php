
@extends('super-admin.app')
@section('content')
 <!-- Main content -->
    <main class="main-content">
        

       <h5>Restaurant Management</h5>

        <p>
            This is responsive main content area.
            Open and close the sidebar to test.
        </p>

   
<div class="container">

    <div class="row g-3">

        <div class="col-md-4 col-lg-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Total Restaurants</h6>
                    <h2>{{ $totalRestaurants }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-lg-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Active Restaurants</h6>
                    <h2>{{ $activeRestaurants }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-lg-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Active Subscriptions</h6>
                    <h2>{{ $activeSubscriptions }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-lg-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Expired Subscriptions</h6>
                    <h2>{{ $expiredSubscriptions }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-lg-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Available Plans</h6>
                    <h2>{{ $totalPlans }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-lg-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Restaurant Order Payments</h6>
                    <h2>₹{{ number_format($restaurantOrderPayments, 2) }}</h2>
                    <small class="text-muted">Not SaaS subscription revenue</small>
                </div>
            </div>
        </div>

    </div>

</div>


    </main>

   