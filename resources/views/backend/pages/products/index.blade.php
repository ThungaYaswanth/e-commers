@extends('layouts.backend.app')

@section('content')

<style>
    .product-table th,
    .product-table td {
        vertical-align: middle;
    }

    .product-table tbody tr:hover {
        background: #f8f9fa;
        transition: 0.3s;
    }

    .card {
        border-radius: 15px;
        overflow: hidden;
    }

    .card-header {
        padding: 18px 25px;
    }

    .badge {
        padding: 8px 12px;
        font-size: 13px;
    }

    .gallery-img {
        width: 45px;
        height: 75px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #ddd;
    }

    .thumb-img {
        width: 70px;
        height: 100px;
        object-fit: cover;
        border-radius: 10px;
    }

    .description-cell {
        min-width: 250px;
        max-width: 300px;
    }

    .action-btns {
        display: flex;
        gap: 5px;
    }

    .table-responsive {
        overflow-x: auto;
    }
</style>

<div class="container-fluid py-4">

    <div class="card shadow border-0">

        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">

            <h3 class="mb-0">
                <i class="fa fa-box me-2"></i>
                Products Management
            </h3>

            <a href="{{ route('products.create') }}"
               class="btn btn-success">

                <i class="fa fa-plus me-1"></i>
                Add Product

            </a>

        </div>

        <div class="card-body">


            <div class="table-responsive">

                <table class="table table-hover product-table align-middle">

                    <thead class="table-dark text-center">

                        <tr>

                            <th>ID</th>
                            <th>Category</th>
                            <th>Product Name</th>
                            <th>Slug</th>
                            <th>Thumbnail</th>
                            <th>Gallery Images</th>
                            <th>Sale Price</th>
                            <th>Original Price</th>
                            <th>Color</th>
                            <th>Weight</th>
                            <th>Stock</th>
                            <th>Description</th>
                            <th>Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($products as $product)

                        <tr>

                            <td>
                                <strong>#{{ $product->id }}</strong>
                            </td>

                            <td>

                                <span class="badge bg-info">

                                    {{ $product->category->name ?? 'No Category' }}

                                </span>

                            </td>

                            <td>

                                <strong>{{ $product->name }}</strong>

                            </td>

                            <td>

                                <small class="text-muted">

                                    {{ $product->slug }}

                                </small>

                            </td>

                            <td>

                                @if($product->thumbnail)

                                    <img src="{{ asset('storage/'.$product->thumbnail) }}"
                                         class="thumb-img shadow-sm">

                                @else

                                    <span class="text-danger">
                                        No Image
                                    </span>

                                @endif

                            </td>

                            <td>

                                @if($product->gallery)

                                    <div class="d-flex flex-wrap gap-1">

                                        @foreach(json_decode($product->gallery) as $image)

                                            <img src="{{ asset('storage/'.$image) }}"
                                                 class="gallery-img">

                                        @endforeach

                                    </div>

                                @else

                                    <span class="text-danger">
                                        No Gallery
                                    </span>

                                @endif

                            </td>

                            <td>

                                <strong class="text-success">

                                    ₹{{ number_format($product->sale_price,2) }}

                                </strong>

                            </td>

                            <td>

                                <del class="text-danger">

                                    ₹{{ number_format($product->original_price,2) }}

                                </del>

                            </td>

                            <td>

                                {{ $product->color }}

                            </td>

                            <td>

                                {{ $product->weight }}

                            </td>

                            <td>

                                @if($product->stock > 10)

                                    <span class="badge bg-success">

                                        {{ $product->stock }} Available

                                    </span>

                                @elseif($product->stock > 0)

                                    <span class="badge bg-warning text-dark">

                                        {{ $product->stock }} Left

                                    </span>

                                @else

                                    <span class="badge bg-danger">

                                        Out Of Stock

                                    </span>

                                @endif

                            </td>

                            <td class="description-cell">

                                {{ \Illuminate\Support\Str::limit($product->description, 100) }}

                            </td>

                            <td>

                                <div class="action-btns">

                                    <a href="{{ route('products.edit',$product->id) }}"
                                       class="btn btn-primary btn-sm">

                                        <i class="fa fa-edit"></i>

                                    </a>

                                    <form action="{{ route('products.destroy',$product->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this product?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">

                                            <i class="fa fa-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="13"
                                class="text-center py-5">

                                <i class="fa fa-box-open fa-3x text-muted mb-3"></i>

                                <h5 class="text-muted">

                                    No Products Found

                                </h5>

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection