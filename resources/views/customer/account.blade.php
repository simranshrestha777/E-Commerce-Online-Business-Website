@extends('customer.layouts.customer')

@section('title', 'My Account')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white text-center">
                <h4>Account Details</h4>
            </div>
            <div class="card-body text-center">
                <form action="{{ route('customer.account.update') }}" method="POST" enctype="multipart/form-data">
                  @csrf

                <div class="form-group mb-3">
    <label for="profile_image">Profile Picture</label><br>

    {{-- Display current or default image --}}
    <img src="{{ Auth::user()->profile_image 
            ? asset('storage/' . Auth::user()->profile_image) 
            : asset('storage/customer/default.jpg') }}" 
     class="profile-img" 
     alt="Profile">



                {{-- User Info --}}
                <p><strong>Name:</strong> {{ $user->name }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p><strong>Phone:</strong> {{ $user->phone ?? 'N/A' }}</p>
                <p><strong>Address:</strong> {{ $user->address ?? 'N/A' }}</p>

                <a href="{{ route('customer.account.edit') }}" class="btn btn-primary btn-sm mt-2">Edit Profile</a>
            </div>
        </div>
    </div>
</div>
@endsection
