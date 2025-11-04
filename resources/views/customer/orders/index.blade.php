@extends('customer.layouts.customer')

@section('title', 'Orders') 

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">My Orders</h4>
        </div>
        <div class="card-body">
            @if($orders->isEmpty())
                <p class="text-muted">You have not placed any orders yet.</p>
            @else
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Order Number</th>
                            <th>Total (Rs.)</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td><strong>{{ $order->order_number }}</strong></td>
                                <td>{{ $order->total }}</td>
                                <td>
                                    <span class="badge 
                                        @if($order->status == 'pending') bg-warning 
                                        @elseif($order->status == 'completed') bg-success 
                                        @else bg-secondary @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d M, Y') }}</td>
                                <td>
                                    <a href="{{ route('customer.orders.view', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                        View Details
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection
