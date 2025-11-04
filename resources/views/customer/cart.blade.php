@extends('customer.layouts.customer')

@section('title', 'My Cart') 

@section('content')
<div class="container mt-5">
    <h2>Your Cart</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(empty($cart) || count($cart) == 0)
        <p>Your cart is empty.</p>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Image</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach($cart as $id => $item)
                    @php 
                        $subtotal = $item['price'] * $item['quantity']; 
                        $total += $subtotal; 
                        $image = $item['image'] ?? null; // handle missing image
                    @endphp
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>
                            @if($image)
                                <img src="{{ asset('storage/' . $image) }}" width="50" alt="{{ $item['name'] }}">
                            @else
                                <img src="{{ asset('images/default-product.jpg') }}" width="50" alt="{{ $item['name'] }}">
                            @endif
                        </td>
                        <td>Rs. {{ $item['price'] }}</td>
                        <td>
                            <form action="{{ route('customer.cart.update') }}" method="POST" class="d-flex align-items-center">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $id }}">
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" style="width:70px;" class="form-control mr-2">
                                <button type="submit" class="btn btn-sm btn-primary">Update</button>
                            </form>
                        </td>
                        <td>Rs. {{ $subtotal }}</td>
                        <td>
                            <form action="{{ route('customer.cart.remove', $id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="4" class="text-right"><strong>Total:</strong></td>
                    <td colspan="2"><strong>Rs. {{ $total }}</strong></td>
                </tr>
            </tbody>
        </table>

        {{-- Checkout button outside the table --}}
        <div class="text-right mt-3">
            <a href="{{ route('customer.cart.checkout') }}" class="btn btn-success btn-lg">
                Proceed to Checkout
            </a>
        </div>

    @endif
</div>
@endsection
