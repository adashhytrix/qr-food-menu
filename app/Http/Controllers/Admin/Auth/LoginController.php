<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class LoginController extends Controller
{
    public function index()
    {
   
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
       
        $credentials = $request->validate([
             'email' => ['required', 'email'],
             'password' => ['required', 'string'],
        ]);
        $credentials['role'] = 'owner';
        $credentials['status'] = true;

        if (Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {
             $request->session()->regenerate();

             $owner = Auth::guard('web')->user();
             if (!$owner->restaurant || !$owner->restaurant->status) {
                 Auth::guard('web')->logout();
                 $request->session()->invalidate();
                 $request->session()->regenerateToken();

                 return back()->withErrors([
                     'email' => 'Your restaurant account is inactive.',
                 ]);
             }

            return redirect()->route('admin.dashboard');
        }

        return back()
             ->withErrors(['email' => 'Invalid email or password'])
             ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login.index');
    }
}
