<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {   
       
        $restaurant = \App\Models\Restaurant::with('currentSubscription.plan')
            ->firstOrFail();
 
        $subscription = $restaurant->currentSubscription;
        return view('admin.dashboard', compact('subscription','restaurant'));
        
    }

    public function charts()
    {
        return view('admin.charts');
    }
}
