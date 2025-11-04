@extends('customer.layouts.customer')

@section('content')
<div class="container mt-5">

    {{-- Success message after adding to cart --}}
    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        {{-- Product Image --}}
        <div class="col-md-6">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}"   alt="{{ $product->name }}"  class="img-fluid rounded shadow-sm" alt="{{ $product->name }}">
            @else
                <img src="{{ asset('images/default-product.jpg') }}" class="img-fluid rounded shadow-sm" alt="{{ $product->name }}">
            @endif
        </div>

        {{-- Product Details --}}
        <div class="col-md-6">
            <h2 class="mb-3">{{ $product->name }}</h2>
            <p><strong>Price:</strong> Rs. {{ $product->price }}</p>
            <p><strong>Description:</strong></p>
            <p>{{ $product->description ?? 'No description available.' }}</p>

            {{-- Add to Cart Form --}}
            <form action="{{ route('customer.cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                
                <div class="form-group mb-3">
                    <label for="quantity">Quantity:</label>
                    <input type="number" name="quantity" id="quantity" value="1" min="1" class="form-control" style="width:100px;">
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="fas fa-cart-plus"></i> Add to Cart
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
