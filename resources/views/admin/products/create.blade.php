@extends('admin.layouts.app')

@section('content')
<section class="content-header">					
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Add Product</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.products.index') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="row">

                        <!-- Name -->
                        <div class="col-md-6 mb-3">
                            <label for="name">Name</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Product Name" required>
                        </div>

                        <!-- Slug -->
                        <div class="col-md-6 mb-3">
                            <label for="slug">Slug</label>
                            <input type="text" name="slug" id="slug" class="form-control" placeholder="Slug">
                        </div>

                        <!-- Category -->
                        <div class="col-md-6 mb-3">
                            <label for="category_id">Category</label>
                            <select name="category_id" id="category_id" class="form-control" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Price -->
                        <div class="col-md-6 mb-3">
                            <label for="price">Price</label>
                            <input type="number" name="price" id="price" class="form-control" placeholder="Price" step="0.01" required>
                        </div>

                        <!-- Description -->
                        <div class="col-md-12 mb-3">
                            <label for="description">Description</label>
                            <textarea name="description" id="description" class="form-control" placeholder="Product Description"></textarea>
                        </div>

                        <!-- Image -->
                        <div class="col-md-6 mb-3">
                            <label for="image">Image</label>
                            <input type="file" name="image" id="image" class="form-control">
                        </div>

                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="1">Active</option>
                                <option value="0">Blocked</option>
                            </select>
                        </div>

                    </div>
                </div>
            </div>

            <div class="pt-3 pb-5">
                <button type="submit" class="btn btn-primary">Add Product</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>
    </div>
</section>
@endsection

@section('customJs')
<script>
$(document).ready(function() {
    // Optional: auto-generate slug from name
    $("#name").on('keyup', function() {
        let slug = $(this).val().toLowerCase().replace(/\s+/g, '-');
        $("#slug").val(slug);
    });
});
</script>
@endsection
