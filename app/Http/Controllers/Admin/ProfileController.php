<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ProfileController extends Controller
{
    public function edit()
    {
        $admin = Auth::user();

        if ($admin->role != 2) {
            abort(403, 'Unauthorized');
        }

        return view('admin.profile.edit', compact('admin'));
    }

    public function update(Request $request)
{
    $admin = Auth::user();

    if ($admin->role != 2) {
        abort(403, 'Unauthorized');
    }

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'password' => 'nullable|min:6|confirmed',
        'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $admin->name = $request->name;
    $admin->email = $request->email;

    if ($request->filled('password')) {
        $admin->password = Hash::make($request->password);
    }

    if ($request->hasFile('profile_image')) {
        $file = $request->file('profile_image');

        // Clean filename (remove spaces)
        $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());

        // Ensure folder exists
        $destination = storage_path('app/public/admins');
        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        // Move file
        $file->move($destination, $filename);

        // Delete old image
        if ($admin->profile_image && file_exists($destination . '/' . $admin->profile_image)) {
            unlink($destination . '/' . $admin->profile_image);
        }

        $admin->profile_image = $filename;
    }

        $admin->save();

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }
}
