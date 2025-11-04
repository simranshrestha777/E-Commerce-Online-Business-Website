@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow p-4">
        <h3 class="mb-3">Admin Profile Settings</h3>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group mb-3">
               <label for="profile_image">Profile Picture</label><br>
               @if($admin->profile_image)
               <img src="{{ asset('storage/admins/' . $admin->profile_image) }}" alt="Profile" width="100" class="mb-2">
               @endif
              <input type="file" name="profile_image" class="form-control">
              @error('profile_image') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group mb-3">
                <label for="name">Name</label>
                <input type="text" name="name" value="{{ old('name', $admin->name) }}" class="form-control">
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group mb-3">
                <label for="email">Email</label>
                <input type="email" name="email" value="{{ old('email', $admin->email) }}" class="form-control">
                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <hr>

            <div class="form-group mb-3">
                <label for="password">New Password (optional)</label>
                <input type="password" name="password" class="form-control">
                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group mb-3">
                <label for="password_confirmation">Confirm New Password</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Update Profile</button>
        </form>
    </div>
</div>
@endsection
