<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLoginController extends Controller
{
    public function index()
    {
        return view('admin.login');
    }

   public function authenticate(Request $request)
 {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::guard('admin')->attempt(
        ['email' => $request->email, 'password' => $request->password],
        $request->filled('remember')
    )) {
        $admin = Auth::guard('admin')->user();

        if ($admin->role == 2) {
            return redirect()->route('admin.dashboard');
        }

        Auth::guard('admin')->logout();
        return redirect()->route('admin.login')->with('error', 'You are not authorized to access admin panel.');
    }

    return redirect()->route('admin.login')
        ->with('error', 'Either Email or Password is incorrect')
        ->withInput($request->only('email'));
 }
    
}
