@extends('customer.layouts.customer')

@section('title', 'Checkout') 

@section('content')
<div class="container mt-5">
    <h2>Checkout</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row">
        <!-- Cart Summary -->
        <div class="col-md-6">
            <h4>Order Summary</h4>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach($cart as $item)
                        @php 
                            $subtotal = $item['price'] * $item['quantity']; 
                            $total += $subtotal; 
                        @endphp
                        <tr>
                            <td>{{ $item['name'] }}</td>
                            <td>{{ $item['quantity'] }}</td>
                            <td>Rs. {{ $item['price'] }}</td>
                            <td>Rs. {{ $subtotal }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="3" class="text-right"><strong>Total:</strong></td>
                        <td><strong>Rs. {{ $total }}</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Customer Details Form -->
        <div class="col-md-6">
            <h4>Shipping Details</h4>
            <form action="{{ route('customer.cart.placeOrder') }}" method="POST">
                @csrf
                <div class="form-group mb-2">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', auth()->user()->name ?? '') }}" required>
                </div>
                <div class="form-group mb-2">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email ?? '') }}" required>
                </div>
                <div class="form-group mb-2">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                </div>
                <div class="form-group mb-2">
                    <label>Address</label>
                    <textarea name="address" class="form-control" rows="3" required>{{ old('address') }}</textarea>
                </div>
                <button type="submit" class="btn btn-success btn-lg mt-3">Place Order</button>
            </form>
        </div>
    </div>
</div>
@endsection
