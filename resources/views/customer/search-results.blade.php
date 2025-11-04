@extends('customer.layouts.customer')

@section('title', 'Search Results')

@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-4">Search Results for "{{ $query }}"</h2>

    @if($products->isEmpty())
        <p class="text-center text-muted">No products found.</p>
    @else
        <div class="row">
            @foreach($products as $product)
                <div class="col-md-3 mb-4">
                    <div class="card h-100 text-center shadow-sm border-0 rounded-3">
                        
                        {{-- ✅ Uniform image box for all products --}}
                        <div class="d-flex align-items-center justify-content-center"
                             style="height: 200px; overflow: hidden; background: #f8f9fa;">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" 
                                     alt="{{ $product->name }}" 
                                     style="max-width: 100%; max-height: 100%; object-fit: contain;">
                            @else
                                <img src="{{ asset('images/default-product.jpg') }}" 
                                     alt="Default Image" 
                                     style="max-width: 100%; max-height: 100%; object-fit: contain;">
                            @endif
                        </div>

                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-muted mb-2">Rs. {{ $product->price }}</p>
                            <a href="{{ route('customer.products.show', $product->id) }}" class="btn btn-success btn-sm">View</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
