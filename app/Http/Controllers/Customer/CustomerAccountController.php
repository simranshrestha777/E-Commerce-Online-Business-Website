<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class CustomerAccountController extends Controller
{
    // Show account page
    public function index()
    {
        $user = Auth::user(); // Logged-in customer info
        return view('customer.account', compact('user'));
    }

    // Show edit form
    public function edit()
    {
        $customer = Auth::user(); // Logged-in user (role = 2)
        return view('customer.profile.edit', compact('customer'));
    }

    // Update profile
    public function update(Request $request)
{
    $customer = auth()->user(); // logged in user

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'nullable|string|max:20',
        'address' => 'nullable|string|max:255',
        'password' => 'nullable|confirmed|min:6',
        'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // ✅ Update basic info
    $customer->name = $request->name;
    $customer->email = $request->email;
    $customer->phone = $request->phone;
    $customer->address = $request->address;

    // ✅ Update password if provided
    if ($request->filled('password')) {
        $customer->password = bcrypt($request->password);
    }

    // ✅ Handle profile image upload
    if ($request->hasFile('profile_image')) {
        $file = $request->file('profile_image');

        $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $destination = storage_path('app/public/customer');

        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        // Delete old image if exists
        if ($customer->profile_image && file_exists($destination . '/' . $customer->profile_image)) {
            unlink($destination . '/' . $customer->profile_image);
        }

        // Move new file
        $file->move($destination, $filename);

        $customer->profile_image = $filename;
    }

    $customer->save();

    return redirect()->back()->with('success', 'Profile updated successfully!');
}



    // View specific order
    public function viewOrder($id)
    {
        $order = DB::table('orders')->where('id', $id)->first();

        // Ensure order belongs to user
        if (!$order || $order->user_id != auth()->id()) {
            return redirect()->route('customer.orders')->with('error', 'Order not found or access denied.');
        }

        // Get order items
        $orderItems = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select('products.name', 'products.image', 'order_items.quantity', 'order_items.price')
            ->where('order_items.order_id', $id)
            ->get();

        return view('customer.order_details', compact('order', 'orderItems'));
    }
}