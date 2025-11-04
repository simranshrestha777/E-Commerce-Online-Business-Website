<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductControllerCust extends Controller
{
    // Show all products
    public function index()
    {
        $products = Product::all();
        return view('customer.products.index', compact('products'));
    }

    // (Optional) If you want to show a single product later:
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('customer.products.show', compact('product'));
    }

     public function search(Request $request)
    {
    $query = $request->input('query');

    $products = \App\Models\Product::where('name', 'like', "%{$query}%")
        ->orWhere('description', 'like', "%{$query}%")
        ->get();

    $categories = \App\Models\Category::all();

    return view('customer.search-results', compact('products', 'query', 'categories'));
    }

}
