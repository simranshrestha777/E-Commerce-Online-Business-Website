@extends('customer.layouts.customer')

@section('title', 'Edit Account')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4>Edit Profile</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('customer.account.update') }}" method="POST">
                @csrf

                {{-- Profile Picture --}}
                <div class="form-group mb-4 text-center">
                    <label>Profile Picture</label><br>
                    <img src="{{ Auth::user()->profile_image 
            ? asset('storage/' . Auth::user()->profile_image) 
            : asset('storage/customer/default.jpg') }}" 
             class="profile-img" 
             alt="Profile">

                    {{-- File input is disabled for now --}}
                </div>
                {{-- User Info --}}
                <div class="form-group mb-3">
                    <label>Name</label>
                    <input type="text" name="name" value="{{ old('name', $customer->name) }}" class="form-control" required>
                </div>

                <div class="form-group mb-3">
                    <label>New Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter new password">
                </div>

                <div class="form-group mb-3">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm new password">
                </div>

                <div class="form-group mb-3">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email', $customer->email) }}" class="form-control" required>
                </div>

                <div class="form-group mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" class="form-control">
                </div>

                <div class="form-group mb-3">
                    <label>Address</label>
                    <input type="text" name="address" value="{{ old('address', $customer->address) }}" class="form-control">
                </div>

                <button type="submit" class="btn btn-success">Update Profile</button>
                <a href="{{ route('customer.account') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
