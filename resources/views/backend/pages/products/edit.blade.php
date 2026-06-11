@extends('layouts.backend.app')

@section('content')

<style>
    .admin-content {
        padding: 30px;
    }

    .card {
        border-radius: 15px;
        overflow: hidden;
    }

    .card-header {
        padding: 18px 25px;
    }

    .preview-image {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #ddd;
    }

    .gallery-image {
        width: 90px;
        height: 90px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #ddd;
        margin: 5px;
    }

    .form-control,
    .form-select {
        border-radius: 10px;
    }

    .btn {
        border-radius: 8px;
    }

    .section-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 15px;
    }
</style>

<div class="admin-content">

    <div class="container-fluid">

        <div class="card shadow border-0">

            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">

                <h3 class="mb-0">
                    <i class="fa fa-edit me-2"></i>
                    Edit Product
                </h3>

                <a href="{{ route('products.index') }}"
                    class="btn btn-light btn-sm">

                    <i class="fa fa-arrow-left me-1"></i>
                    Back

                </a>

            </div>

            <div class="card-body">

                @if ($errors->any())

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

                @endif

                <form action="{{ route('products.update',$product->id) }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-bold">
                                Category
                            </label>

                            <select name="category_id"
                                class="form-select">

                                @foreach($categories as $category)

                                <option value="{{ $category->id }}"
                                    {{ $product->category_id == $category->id ? 'selected' : '' }}>

                                    {{ $category->name }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-bold">
                                Product Name
                            </label>

                            <input type="text"
                                name="name"
                                class="form-control"
                                value="{{ old('name',$product->name) }}">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-bold">
                                Sale Price
                            </label>

                            <input type="text"
                                name="sale_price"
                                class="form-control"
                                value="{{ old('sale_price',$product->sale_price) }}">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-bold">
                                Original Price
                            </label>

                            <input type="text"
                                name="original_price"
                                class="form-control"
                                value="{{ old('original_price',$product->original_price) }}">

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label fw-bold">
                                Color
                            </label>

                            <input type="text"
                                name="color"
                                class="form-control"
                                value="{{ old('color',$product->color) }}">

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label fw-bold">
                                Weight
                            </label>

                            <input type="text"
                                name="weight"
                                class="form-control"
                                value="{{ old('weight',$product->weight) }}">

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label fw-bold">
                                Stock
                            </label>

                            <input type="number"
                                name="stock"
                                class="form-control"
                                min="0"
                                value="{{ old('stock',$product->stock) }}"
                                required>

                        </div>

                        <div class="col-md-12 mb-3">

                            <label class="form-label fw-bold">
                                Description
                            </label>

                            <textarea name="description"
                                rows="5"
                                class="form-control">{{ old('description',$product->description) }}</textarea>

                        </div>

                    </div>

                    <hr>

                    <div class="section-title">
                        Thumbnail Image
                    </div>

                    <div class="row mb-4">

                        <div class="col-md-6">

                            <label class="form-label fw-bold">
                                Current Thumbnail
                            </label>

                            <div class="border rounded p-3 bg-light text-center">

                                @if($product->thumbnail)

                                <img src="{{ asset('storage/'.$product->thumbnail) }}"
                                    class="preview-image">

                                @else

                                <p class="text-muted mb-0">
                                    No Thumbnail Available
                                </p>

                                @endif

                            </div>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-bold">
                                Upload New Thumbnail
                            </label>

                            <input type="file"
                                name="thumbnail"
                                class="form-control">

                            <small class="text-muted">
                                Leave empty if you don't want to change the thumbnail.
                            </small>

                        </div>

                    </div>

                    <hr>

                    <div class="section-title">
                        Gallery Images
                    </div>

                    <div class="mb-4">

                        <label class="form-label fw-bold">
                            Current Gallery Images
                        </label>

                        <div class="border rounded p-3 bg-light">

                            @if($product->gallery)

                            @foreach(json_decode($product->gallery) as $image)

                            <img src="{{ asset('storage/'.$image) }}"
                                class="gallery-image">

                            @endforeach

                            @else

                            <p class="text-muted mb-0">
                                No Gallery Images Found
                            </p>

                            @endif

                        </div>

                    </div>

                    <div class="mb-4">

                        <label class="form-label fw-bold">
                            Upload New Gallery Images
                        </label>

                        <input type="file"
                            name="gallery[]"
                            class="form-control"
                            multiple>

                        <small class="text-muted">
                            Select multiple images for gallery.
                        </small>

                    </div>

                    <hr>

                    <div class="d-flex gap-2">

                        <button type="submit"
                            class="btn btn-success">

                            <i class="fa fa-save me-1"></i>
                            Update Product

                        </button>

                        <a href="{{ route('products.index') }}"
                            class="btn btn-secondary">

                            <i class="fa fa-times me-1"></i>
                            Cancel

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection