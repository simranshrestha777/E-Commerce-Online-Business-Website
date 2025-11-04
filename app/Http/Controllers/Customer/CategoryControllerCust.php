<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class CategoryControllerCust extends Controller
{
    // Show all categories
    public function index()
    {
        $categories = Category::all();
        return view('customer.categories.index', compact('categories'));
    }

    // Show all products of a specific category
    public function showProducts($id)
    {
        $category = Category::findOrFail($id);
        $products = Product::where('category_id', $id)->get();

        // ✅ use correct and simple view name
        return view('customer.categoryproducts', compact('category', 'products'));
    }
}
