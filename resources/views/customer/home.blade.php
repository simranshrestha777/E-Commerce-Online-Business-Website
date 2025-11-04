@extends('customer.layouts.customer')

@section('content')
<div class="container mt-4">

    <!-- Categories Section -->
    <h2 class="mb-4">Categories</h2>
    <div class="row mb-5">
        @foreach($categories as $category)
            <div class="col-md-3 mb-3">
                <div class="card h-100 text-center">
                    <div class="card-body d-flex flex-column justify-content-center">
                        <h5 class="card-title">{{ $category->name }}</h5>
                        <a href="{{ route('customer.category.products', $category->id) }}" class="btn btn-primary mt-2">View Products</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Featured Products Section -->
    <h2 class="mb-4">Featured Products</h2>
    <div class="row">
        @foreach($featuredProducts as $product)
            <div class="col-md-3 mb-4">
                <div class="card shadow-sm h-100">

                    <!-- Fixed image frame -->
                    <div class="ratio ratio-1x1">
                        @if($product->image && file_exists(public_path('storage/' . $product->image)))
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 alt="{{ $product->name }}" 
                                 class="card-img-top product-image">
                        @else
                            <img src="{{ asset('images/default-product.jpg') }}" 
                                 alt="{{ $product->name }}" 
                                 class="card-img-top product-image">
                        @endif
                    </div>

                    <!-- Card body -->
                    <div class="card-body text-center d-flex flex-column">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text mb-2">Rs. {{ $product->price }}</p>
                        <a href="{{ route('customer.products.show', $product->id) }}" 
                           class="btn btn-primary mt-auto">View</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
