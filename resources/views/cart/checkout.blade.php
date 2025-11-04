@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Checkout</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('cart.placeOrder') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name">Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', auth()->user()->name) }}">
        </div>
        <div class="mb-3">
            <label for="email">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email) }}">
        </div>
        <div class="mb-3">
            <label for="phone">Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
        </div>
        <div class="mb-3">
            <label for="address">Address</label>
            <textarea name="address" class="form-control">{{ old('address') }}</textarea>
        </div>

        <h4>Order Summary</h4>
        <ul>
            @php $total = 0; @endphp
            @foreach($cart as $item)
                @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; @endphp
                <li>{{ $item['name'] }} x {{ $item['quantity'] }} = ${{ number_format($subtotal, 2) }}</li>
            @endforeach
        </ul>
        <p><strong>Total: ${{ number_format($total, 2) }}</strong></p>

        <button type="submit" class="btn btn-success">Place Order</button>
    </form>
</div>
@endsection
