<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class HomeControllerCust extends Controller
{
    /**
     * Show the customer homepage
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Fetch all categories
        $categories = Category::all();

        // Fetch featured products (limit 8)
        $featuredProducts = Product::take(8)->get();

        // Pass data to customer.home view
        return view('customer.home', compact('categories', 'featuredProducts'));
    }
}
