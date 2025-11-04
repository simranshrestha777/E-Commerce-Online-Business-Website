<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\User;


class HomeController extends Controller
{
   public function index()
    {
        $totalOrders = Order::count();
        $totalCustomers = User::count();
        $totalSales = Order::sum('total');

        return view('admin.dashboard', compact('totalOrders', 'totalCustomers', 'totalSales'));
    }

    public function logout()
    {
        Auth::guard('admin')->logout();

        return redirect()->route('admin.login');
    }
}
