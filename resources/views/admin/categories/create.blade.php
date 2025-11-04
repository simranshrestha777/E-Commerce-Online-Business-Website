@extends('admin.layouts.app')

@section('content')
<section class="content-header">					
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Create Category</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <form action="{{ route('admin.categories.store') }}" method="post" id="categoryForm" name="categoryForm">
            @csrf
            <div class="card">
                <div class="card-body">								
                    <!-- Category Name -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name">Name</label>
                                <input type="text" name="name" id="name" class="form-control" placeholder="Name">	
                                <span id="name-error" class="text-danger"></span>
                            </div>
                        </div>

                        <!-- Category Slug -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="slug">Slug</label>
                                <input type="text" name="slug" id="slug" class="form-control" placeholder="Slug">	
                                <span id="slug-error" class="text-danger"></span>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-control">	
                                    <option value="1">Active</option>
                                    <option value="0">Block</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Create</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>
    </div>
</section>
@endsection

@section('customJs')
<script>
$(document).ready(function() {

    // Optional: Auto-generate slug when typing name
    $("#name").on('keyup', function() {
        let slug = $(this).val().toLowerCase().replace(/\s+/g, '-');
        $("#slug").val(slug);
    });

    $("#categoryForm").on('submit', function(e) {
        e.preventDefault(); // Prevent page reload

        $.ajax({
            url: $(this).attr('action'), 
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                // Clear previous errors
                $("#name, #slug").removeClass('is-invalid');
                $("#name-error, #slug-error").html("");

                // Handle validation errors
                if (response.errors) {
                    if (response.errors.name) {
                        $("#name").addClass('is-invalid');
                        $("#name-error").html(response.errors.name[0]);
                    }
                    if (response.errors.slug) {
                        $("#slug").addClass('is-invalid');
                        $("#slug-error").html(response.errors.slug[0]);
                    }
                } else if(response.success) {
                    // Success → redirect after alert
                    Swal.fire({
                        icon: 'success',
                        title: 'Category Created',
                        text: '✅ Your category has been added!',
                        timer: 1200,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = '{{ route("admin.categories.index") }}';
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX error:", xhr.status, xhr.responseText);
                alert("❌ Check console for server error.");
            }
        });
    });
});
</script>
@endsection
