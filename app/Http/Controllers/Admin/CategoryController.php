<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str; 
use Illuminate\Support\Facades\Validator;


class CategoryController extends Controller
{
    // Show all categories
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    // Show create form
    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|unique:categories,name',
        'slug' => 'required|unique:categories,slug',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()]);
    }

    Category::create([
        'name' => $request->name,
        'slug' => $request->slug,
        'status' => $request->status ?? 1, // default to active
    ]);

    return response()->json(['success' => true]);
}




    // Show edit form
public function edit($id)
{
    $category = Category::findOrFail($id);
    return view('admin.categories.edit', compact('category'));
}

// Update category
public function update(Request $request, $id)
{
    $category = Category::findOrFail($id);

    // Validate (returns validation exception if not valid)
    $validator = Validator::make($request->all(), [
        'name'   => 'required|string|max:255|unique:categories,name,' . $category->id,
        'slug'   => 'required|string|unique:categories,slug,' . $category->id,
        'status' => 'required|in:0,1',
    ]);

    if ($validator->fails()) {
        // Return JSON errors for AJAX
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $data = $validator->validated();

    $category->update($data);

    // If request is AJAX, return JSON
    if ($request->ajax() || $request->wantsJson()) {
        return response()->json(['success' => true]);
    }

    // Otherwise normal redirect for non-AJAX requests
    return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully');
}

public function destroy($id)
{
    $category = Category::findOrFail($id);

    // Check if category has any products
    if ($category->products()->count() > 0) {
        return redirect()->back()->with('error', 'Cannot delete category because it has products.');
    }

    $category->delete();

    return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully!');
}


}



    