@extends('layouts.backend.app')

@section('content')

<div class="container-fluid py-4 yy">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Edit Product</h2>
            <p class="text-muted mb-0">Update product details</p>
        </div>

        <a href="{{ route('sliders.index') }}" class="btn btn-outline-secondary">
            <i class="fa fa-arrow-left me-2"></i>
            Back
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('sliders.update', $Slider->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="row g-4">

                            @foreach ($categories as $category)
                                
                           
                        

                    <div class="col-md-6">
                        <label class="form-label fw-semibold"> Name</label>

                        <input type="text"
                               name="name"
                               value="{{ $slider->name }}"
                               class="form-control"
                               placeholder="Enter name">
                    </div>

                    @endforeach
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-success px-4">
                        <i class="fa fa-save me-2"></i>
                        Update Product
                    </button>

                    <a href="{{ route('sliders.index') }}" class="btn btn-secondary px-4">
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection