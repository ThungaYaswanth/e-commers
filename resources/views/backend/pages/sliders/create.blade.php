@extends('layouts.backend.app')

@section('content')
<div class="container-fluid py-4 yy">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">
                Add sliders
            </h2>

            <p class="text-muted">
                Create a new slider for your store
            </p>

        </div>

        <a href="{{ route('sliders.index') }}" class="btn btn-outline-secondary">

            <i class="fa fa-arrow-left me-2"></i>

            Back

        </a>

    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <form action="{{ route('sliders.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="row g-4">

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                             Name

                        </label>

                        <input type="text" name="name" class="form-control" placeholder="Enter name">

                    </div>

                <div class="mt-4">

                    <button class="btn btn-primary px-4">

                        <i class="fa fa-save me-2"></i>

                        Save Slider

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