@extends('customer.layouts.customer')

@section('title', 'All Products')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4 text-center">All Products</h3>
    
    <div class="row g-4">
        @foreach($products as $product)
            <div class="col-6 col-md-3">
                <div class="card h-100 shadow-sm border-0 product-card">    
                    {{-- Image frame: fixed height for uniform display --}}
                    <div class="product-image-wrapper bg-light d-flex align-items-center justify-content-center">
                        @if($product->image && file_exists(public_path('storage/' . $product->image)))
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 alt="{{ $product->name }}" 
                                 class="card-img-top product-image">
                        @else
                            <span class="text-muted">No Image</span>
                        @endif
                    </div>

                    {{-- Card body --}}
                    <div class="card-body d-flex flex-column text-center">
                        <h6 class="card-title mb-1">{{ $product->name }}</h6>
                        <p class="text-success fw-semibold mb-3">Rs. {{ number_format($product->price, 2) }}</p>
                        <a href="{{ route('customer.products.show', $product->id) }}" 
                           class="btn btn-outline-primary mt-auto">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

{{-- Custom CSS --}}
<style>
    /* Uniform image box */
    .product-image-wrapper {
        width: 100%;
        height: 250px; /* Fixed height for uniformity */
        overflow: hidden;
        border-radius: 8px 8px 0 0;
    }

    .product-image {
    width: 100%;
    height: 100%;
    object-fit: contain;
    background-color: #fff;
    padding: 5px;
}


    /* Hover zoom effect */
    .product-card:hover .product-image {
        transform: scale(1.05);
    }

    .product-card {
        transition: box-shadow 0.3s ease, transform 0.2s ease;
        border-radius: 10px;
    }

    .product-card:hover {
        box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        transform: translateY(-3px);
    }
</style>
@endsection
