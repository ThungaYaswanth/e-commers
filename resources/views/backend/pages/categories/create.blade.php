@extends('layouts.backend.app')

@section('content')

<div class="container-fluid mt-4">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow border-0">

                <div class="card-header bg-dark text-white d-flex align-items-center">

                    <i class="fa fa-folder-plus me-2"></i>

                    <h4 class="mb-0">Create New Category</h4>

                </div>

                <div class="card-body p-4">

                    @if ($errors->any())

                        <div class="alert alert-danger">

                            <ul class="mb-0">

                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach

                            </ul>

                        </div>

                    @endif

                    <form action="{{ route('categories.store') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="mb-4">

                            <label class="form-label fw-bold">
                                Category Name
                            </label>

                            <input type="text"
                                   name="name"
                                   class="form-control form-control-lg"
                                   placeholder="Enter Category Name"
                                   value="{{ old('name') }}"
                                   required>

                        </div>

                        <div class="mb-4">

                            <label class="form-label fw-bold">
                                Category Image
                            </label>

                            <input type="file"
                                   name="image"
                                   id="image"
                                   class="form-control">

                            <small class="text-muted">
                                Upload category image (JPG, PNG, WEBP)
                            </small>

                        </div>

                        <div class="mb-4">

                            <label class="form-label fw-bold">
                                Image Preview
                            </label>

                            <div class="border rounded bg-light text-center p-3">

                                <img id="preview"
                                     src="https://via.placeholder.com/200x200?text=No+Image"
                                     class="img-fluid rounded shadow"
                                     style="max-height:200px;">

                            </div>

                        </div>

                        <hr>

                        <div class="d-flex gap-2">

                            <button type="submit"
                                    class="btn btn-success">

                                <i class="fa fa-save me-1"></i>
                                Save Category

                            </button>

                            <a href="{{ route('categories.index') }}"
                               class="btn btn-secondary">

                                <i class="fa fa-arrow-left me-1"></i>
                                Back

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

document.getElementById('image').addEventListener('change', function(e){

    const file = e.target.files[0];

    if(file){

        const reader = new FileReader();

        reader.onload = function(event){

            document.getElementById('preview').src = event.target.result;

        }

        reader.readAsDataURL(file);

    }

});

</script>

@endsection