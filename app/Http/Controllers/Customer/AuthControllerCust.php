<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthControllerCust extends Controller
{
    // Show login page
    public function showLoginForm()
    {
        return view('customer.auth.login');
    }

    // Handle login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            // Only allow customers (role = 1)
            if (Auth::user()->role != 1) {
                Auth::logout();
                return back()->withErrors(['email' => 'Invalid credentials.']);
            }
            return redirect()->route('customer.home');
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    // Show registration page
    public function showRegisterForm()
    {
        return view('customer.auth.register');
    }

    // Handle registration
   public function register(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6|confirmed',
    ]);

    try {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 1, // for customer
        ]);

        dd($user); // debug inserted user

        Auth::login($user);

        return redirect()->route('customer.home');
    } catch (\Exception $e) {
        dd($e->getMessage());
    }
}


    // Logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('customer.login');
    }
}
