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

    .form-control,
    .form-select {
        border-radius: 10px;
    }

    .btn {
        border-radius: 8px;
    }

    .preview-box {
        width: 150px;
        height: 150px;
        border: 2px dashed #ddd;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: #f8f9fa;
    }

    .preview-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .gallery-preview img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #ddd;
        margin: 5px;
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
                    <i class="fa fa-plus-circle me-2"></i>
                    Create Product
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

                <form action="{{ route('products.store') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-bold">
                                Category
                            </label>

                            <select name="category_id"
                                class="form-select"
                                required>

                                <option value="">
                                    Select Category
                                </option>

                                @foreach($categories as $category)

                                    <option value="{{ $category->id }}">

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
                                class="form-control"
                                name="name"
                                placeholder="Enter Product Name"
                                required>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-bold">
                                Sale Price
                            </label>

                            <input type="number"
                                step="0.01"
                                class="form-control"
                                name="sale_price"
                                placeholder="Enter Sale Price"
                                required>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-bold">
                                Original Price
                            </label>

                            <input type="number"
                                step="0.01"
                                class="form-control"
                                name="original_price"
                                placeholder="Enter Original Price"
                                required>

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label fw-bold">
                                Color
                            </label>

                            <input type="text"
                                class="form-control"
                                name="color"
                                placeholder="Enter Color">

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label fw-bold">
                                Weight
                            </label>

                            <input type="text"
                                class="form-control"
                                name="weight"
                                placeholder="Enter Weight">

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label fw-bold">
                                Stock Quantity
                            </label>

                            <input type="number"
                                class="form-control"
                                name="stock"
                                id="stock"
                                value="0"
                                min="0"
                                required>

                            <small id="stockStatus"
                                class="text-danger fw-bold">

                                Out Of Stock

                            </small>

                        </div>

                        <div class="col-md-12 mb-3">

                            <label class="form-label fw-bold">
                                Description
                            </label>

                            <textarea class="form-control"
                                rows="5"
                                name="description"
                                placeholder="Enter Product Description"></textarea>

                        </div>

                    </div>

                    <hr>

                    <div class="section-title">
                        Thumbnail Image
                    </div>

                    <div class="row mb-4">

                        <div class="col-md-6">

                            <label class="form-label fw-bold">
                                Upload Thumbnail
                            </label>

                            <input type="file"
                                class="form-control"
                                name="thumbnail"
                                id="thumbnailInput">

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-bold">
                                Preview
                            </label>

                            <div class="preview-box">

                                <img id="thumbnailPreview"
                                    src="https://via.placeholder.com/150?text=Preview">

                            </div>

                        </div>

                    </div>

                    <hr>

                    <div class="section-title">
                        Gallery Images
                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-bold">
                            Upload Gallery Images
                        </label>

                        <input type="file"
                            class="form-control"
                            name="gallery[]"
                            id="galleryInput"
                            multiple>

                        <small class="text-muted">
                            You can upload multiple images.
                        </small>

                    </div>

                    <div class="gallery-preview mb-4"
                        id="galleryPreview"></div>

                    <hr>

                    <div class="d-flex gap-2">

                        <button type="submit"
                            class="btn btn-success">

                            <i class="fa fa-save me-1"></i>
                            Save Product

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

<script>

document.addEventListener('DOMContentLoaded', function() {

    let stockInput = document.getElementById('stock');
    let stockStatus = document.getElementById('stockStatus');

    function updateStockStatus() {

        let stock = parseInt(stockInput.value) || 0;

        if (stock > 0) {

            stockStatus.innerHTML = 'In Stock';
            stockStatus.className = 'text-success fw-bold';

        } else {

            stockStatus.innerHTML = 'Out Of Stock';
            stockStatus.className = 'text-danger fw-bold';

        }
    }

    updateStockStatus();

    stockInput.addEventListener('keyup', updateStockStatus);
    stockInput.addEventListener('change', updateStockStatus);

});

document.getElementById('thumbnailInput').addEventListener('change', function(e) {

    const file = e.target.files[0];

    if (file) {

        document.getElementById('thumbnailPreview').src =
            URL.createObjectURL(file);

    }

});

document.getElementById('galleryInput').addEventListener('change', function(e) {

    let preview = document.getElementById('galleryPreview');

    preview.innerHTML = '';

    Array.from(e.target.files).forEach(file => {

        let img = document.createElement('img');

        img.src = URL.createObjectURL(file);

        preview.appendChild(img);

    });

});

</script>

@endsection