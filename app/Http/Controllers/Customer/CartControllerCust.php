<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class CartControllerCust extends Controller
{
    // Show the cart
    public function index()
    {
        $cart = Session::get('cart', []);
        return view('customer.cart', compact('cart'));
    }

    // Add to cart
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        $cart = session()->get('cart', []);

        if(isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $request->quantity;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $request->quantity,
                'image' => $product->image ?? null,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Product added to cart!');
    }

    // Remove from cart
    public function remove($id)
    {
        $cart = Session::get('cart', []);
        unset($cart[$id]);
        Session::put('cart', $cart);
        return back()->with('success', 'Product removed from cart!');
    }

    // Update quantity
    public function update(Request $request)
    {
        $cart = Session::get('cart', []);
        foreach($request->quantity as $id => $qty){
            if(isset($cart[$id])){
                $cart[$id]['quantity'] = $qty;
            }
        }
        Session::put('cart', $cart);
        return back()->with('success', 'Cart updated successfully!');
    }

    // Checkout page
    public function checkout()
    {
        $cart = Session::get('cart', []);
        if(empty($cart)) {
            return redirect()->route('customer.cart.index')->with('error', 'Your cart is empty.');
        }

        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('customer.checkout', compact('cart', 'total'));
    }

    // Place order
    public function placeOrder(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
        ]);

        $cart = Session::get('cart', []);
        if(empty($cart)) {
            return redirect()->route('customer.cart.index')->with('error', 'Your cart is empty.');
        }

        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Generate unique order number
        $orderNumber = 'ORD-' . Str::upper(Str::random(8));

        // Insert order
        $orderId = DB::table('orders')->insertGetId([
            'order_number' => $orderNumber,
            'user_id' => auth()->id() ?? null,
            'total' => $total,
            'status' => 'pending',
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Insert order items
        foreach($cart as $id => $item) {
            DB::table('order_items')->insert([
                'order_id' => $orderId,
                'product_id' => $id,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Clear cart
        Session::forget('cart');

       return redirect()->route('customer.cart.index')
                 ->with('success', 'Order placed successfully! Your order number: ' . $orderNumber);

    }
}
