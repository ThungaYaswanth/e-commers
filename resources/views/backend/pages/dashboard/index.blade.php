@extends('layouts.backend.app')

@section('content')



<div class="row g-4 mb-4">

    <!-- Categories -->
    <div class="col-lg-4 col-md-6">
        <div class="card dashboard-card shadow-sm border-0">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <h6 class="text-muted">
                            Total Categories
                        </h6>

                        <h2 class="fw-bold">
                            {{ $totalCategories }}
                        </h2>
                    </div>

                    <div class="icon-box bg-primary">
                        <i class="fas fa-tags"></i>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- Products -->
    <div class="col-lg-4 col-md-6">
        <div class="card dashboard-card shadow-sm border-0">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <h6 class="text-muted">
                            Total Products
                        </h6>

                        <h2 class="fw-bold">
                            {{ $totalProducts }}
                        </h2>
                    </div>

                    <div class="icon-box bg-success">
                        <i class="fas fa-box"></i>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- Orders -->
    <div class="col-lg-4 col-md-6">
        <div class="card dashboard-card shadow-sm border-0">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <h6 class="text-muted">
                            Total Orders
                        </h6>

                        <h2 class="fw-bold">
                            {{ $totalOrders }}
                        </h2>
                    </div>

                    <div class="icon-box bg-warning">
                        <i class="fas fa-cart-shopping"></i>
                    </div>

                </div>

            </div>
        </div>
    </div>

</div>
@endsection
<!-- Main Content End -->