@extends('layouts.backend.app')

@section('content')

<div class="container-fluid mt-4">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow border-0">

                <div class="card-header bg-dark text-white d-flex align-items-center">

                    <i class="fa fa-edit me-2"></i>

                    <h4 class="mb-0">Edit Category</h4>

                </div>

                <div class="card-body p-4">

            

                    <form action="{{ route('categories.update', $category->id) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="mb-4">

                            <label class="form-label fw-bold">
                                Category Name
                            </label>

                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $category->name) }}"
                                   class="form-control form-control-lg"
                                   placeholder="Enter Category Name">

                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-4">

                                <label class="form-label fw-bold">
                                    Current Image
                                </label>

                                <div class="border rounded p-3 bg-light text-center">

                                    @if($category->image)

                                        <img src="{{ asset('storage/'.$category->image) }}"
                                             class="img-fluid rounded shadow"
                                             style="max-height:180px; object-fit:cover;">

                                    @else

                                        <div class="py-5">

                                            <i class="fa fa-image fa-3x text-secondary"></i>

                                            <p class="mt-2 text-muted">
                                                No Image Available
                                            </p>

                                        </div>

                                    @endif

                                </div>

                            </div>

                            <div class="col-md-6 mb-4">

                                <label class="form-label fw-bold">
                                    Upload New Image
                                </label>

                                <input type="file"
                                       name="image"
                                       class="form-control">

                                <small class="text-muted">
                                    Leave empty if you don't want to change the image.
                                </small>

                            </div>

                        </div>

                        <hr>

                        <div class="d-flex gap-2">

                            <button type="submit"
                                    class="btn btn-success">

                                <i class="fa fa-save me-1"></i>
                                Update Category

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

@endsection