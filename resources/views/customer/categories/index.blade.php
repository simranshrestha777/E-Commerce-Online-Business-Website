@extends('customer.layouts.customer')

@section('title', 'Categories')

@section('content')
<div class="container mt-4">
    <h3>All Categories</h3>
    <div class="row">
        @foreach($categories as $category)
            <div class="col-md-3 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5>{{ $category->name }}</h5>
                        <a href="{{ route('customer.category.products', $category->id) }}" class="btn btn-primary mt-2">View Products</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
