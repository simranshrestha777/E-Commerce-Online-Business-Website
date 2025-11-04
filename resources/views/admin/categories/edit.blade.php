@extends('admin.layouts.app')

@section('content')
<section class="content-header">					
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Edit Category</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" id="categoryForm" name="categoryForm">
            @csrf
            @method('PUT') <!-- important for Laravel -->
            <div class="card">
                <div class="card-body">								
                    <!-- Category Name -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name">Name</label>
                                <input type="text" name="name" id="name" class="form-control" placeholder="Name" value="{{ old('name', $category->name) }}">	
                                <span id="name-error" class="text-danger"></span>
                            </div>
                        </div>

                        <!-- Category Slug -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="slug">Slug</label>
                                <input type="text" name="slug" id="slug" class="form-control" placeholder="Slug" value="{{ old('slug', $category->slug) }}">	
                                <span id="slug-error" class="text-danger"></span>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-control">	
                                    <option value="1" {{ $category->status == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ $category->status == 0 ? 'selected' : '' }}>Block</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>
    </div>
</section>
@endsection

@section('customJs')
<script>
$(function() {
    // Auto slug
    $("#name").on('keyup', function() {
        let slug = $(this).val().toLowerCase().replace(/\s+/g, '-');
        $("#slug").val(slug);
    });

    $("#categoryForm").on('submit', function(e) {
        e.preventDefault();

        // Clear old errors
        $("#name, #slug").removeClass('is-invalid');
        $("#name-error, #slug-error").html('');

        let $form = $(this);
        let url = $form.attr('action');
        let data = $form.serialize(); // includes _token and _method

        $.ajax({
            url: url,
            type: 'POST',
            data: data,
            dataType: 'json',
            headers: {
                'X-HTTP-Method-Override': 'PUT' // ensure Laravel treats it as PUT
            },
            success: function(response) {
                if (response.errors) {
                    // validation errors
                    if (response.errors.name) {
                        $("#name").addClass('is-invalid');
                        $("#name-error").text(response.errors.name[0]);
                    }
                    if (response.errors.slug) {
                        $("#slug").addClass('is-invalid');
                        $("#slug-error").text(response.errors.slug[0]);
                    }
                    return;
                }

                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Category Updated',
                        timer: 1200,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = '{{ route("admin.categories.index") }}';
                    });
                }
            },
            error: function(xhr, status, error) {
                // Helpful debug info
                console.error("AJAX status:", status);
                console.error("AJAX error:", error);
                console.log("Response text:", xhr.responseText);

                // If server returned HTML (login page or layout), redirect to login
                let resp = xhr.responseText || '';
                if (resp.trim().startsWith('<!DOCTYPE') || resp.trim().startsWith('<html')) {
                    // likely session expired or server redirected to login
                    Swal.fire({
                        icon: 'warning',
                        title: 'Session Expired',
                        text: 'Please login again.',
                    }).then(() => {
                        window.location.href = '{{ route("admin.login") }}';
                    });
                    return;
                }

                // Fallback: show message
                Swal.fire({
                    icon: 'error',
                    title: 'Server error',
                    text: 'Check browser console and laravel.log for details.'
                });
            }
        });
    });
});
</script>
@endsection

