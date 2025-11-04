@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Products</h2>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Add Product</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Product Cards --}}
    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-6 col-md-3">
                <div class="card h-100 shadow-sm border-0 product-card">
                    {{-- Image frame: fixed height for uniform display --}}
                    <div class="product-image-wrapper bg-light d-flex align-items-center justify-content-center" style="height: 220px; border-radius: 8px; overflow: hidden;">
                        @if($product->image && file_exists(public_path('storage/' . $product->image)))
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 alt="{{ $product->name }}" 
                                 class="card-img-top product-image"
                                 style="object-fit: contain; width: 100%; height: 100%;">
                        @else
                            <span class="text-muted">No Image</span>
                        @endif
                    </div>

                    {{-- Card body --}}
                    <div class="card-body d-flex flex-column text-center">
                        <h6 class="card-title mb-1">{{ $product->name }}</h6>
                        <p class="text-muted mb-1">{{ $product->category->name ?? 'N/A' }}</p>
                        <p class="text-success fw-semibold mb-3">Rs. {{ number_format($product->price, 2) }}</p>
                        <div class="d-flex justify-content-between mt-auto">
                        <span class="badge {{ $product->status ? 'bg-success' : 'bg-danger' }}"> {{ $product->status ? 'Active' : 'Blocked' }} </span>
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <button class="btn btn-sm btn-danger delete-btn" data-id="{{ $product->id }}">Delete</button>
                           
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center mt-4">
                <p class="text-muted">No products found.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection

@section('customJs')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).on('click', '.delete-btn', function () {
    var id = $(this).data('id');
    var url = "{{ route('admin.products.destroy', ':id') }}";
    url = url.replace(':id', id);

    Swal.fire({
        title: 'Are you sure?',
        text: "This will permanently delete the product!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: url,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function (response) {
                    if (response.success) {
                        Swal.fire('Deleted!', response.message, 'success');
                        setTimeout(() => location.reload(), 800);
                    } else {
                        Swal.fire('Error!', response.message || 'Something went wrong!', 'error');
                    }
                },
                error: function (xhr) {
                    console.error(xhr.responseText);
                    Swal.fire('Error!', 'Could not delete product.', 'error');
                }
            });
        }
    });
});
</script>
@endsection
