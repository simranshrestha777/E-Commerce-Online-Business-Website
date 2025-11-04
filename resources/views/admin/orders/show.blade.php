@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2>Order Details: #{{ $order->order_number }}</h2>

    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary mb-3">Back to Orders</a>

    <div class="card mb-3">
        <div class="card-header">Customer Info</div>
        <div class="card-body">
            <p><strong>Name:</strong> {{ $order->name }}</p>
            <p><strong>Email:</strong> {{ $order->email }}</p>
            <p><strong>Phone:</strong> {{ $order->phone }}</p>
            <p><strong>Address:</strong> {{ $order->address }}</p>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Order Items</div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->orderItems as $item)
                    <tr>
                        <td>{{ $item->product->name ?? 'N/A' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rs.{{ number_format($item->price, 2) }}</td>
                        <td>Rs.{{ number_format($item->quantity * $item->price, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <h4>Total: Rs.{{ number_format($order->orderItems->sum(function($item) {
             return $item->quantity * $item->price;}), 2) }}</h4>

        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Update Order Status: </div>
        <div class="card-body">
            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="status">Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-success mt-2">Update Status</button>
            </form>
        </div>
    </div>
</div>
@endsection
