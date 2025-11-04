@extends('customer.layouts.customer')

@section('title', 'Order Details') 

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4>Order Details</h4>
            <p class="mb-0">Order Number: <strong>{{ $order->order_number }}</strong></p>
        </div>
        <div class="card-body">
            <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
            <p><strong>Total:</strong> Rs. {{ number_format($order->total, 2) }}</p>

            <h5 class="mt-4">Ordered Items:</h5>
            <table class="table table-bordered mt-2">
                <thead class="thead-light">
                    <tr>
                        <th>Product</th>
                        <th>Image</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orderItems as $item)
                        <tr>
                            <td>{{ $item->name }}</td>
                            <td>
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" width="60" alt="{{ $item->name }}">
                                @else
                                    <img src="{{ asset('images/default-product.jpg') }}" width="60" alt="{{ $item->name }}">
                                @endif
                            </td>
                            <td>Rs. {{ $item->price }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rs. {{ $item->price * $item->quantity }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <a href="{{ route('customer.orders') }}" class="btn btn-secondary mt-3">← Back to Orders</a>
        </div>
    </div>
</div>
@endsection
