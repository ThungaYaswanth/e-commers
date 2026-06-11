@extends('layouts.backend.app')
@section('content')
    <div class="container-fluid py-4 yy">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold">
                    Products Management
                </h2>
                <p class="text-muted">
                    Manage your store products
                </p>
            </div>
            <a href="{{ route('sliders.create') }}" class="btn btn-primary">
                <i class="fa fa-plus me-2"></i>
                Add sliders
            </a>
        </div>
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                          
                                <tr>
                                    <td>
                                        <span class="badge bg-dark">
                                            #
                                        </span>
                                    </td>
                                    
                                    <td>
                                        <span class="badge bg-primary">
                                            #
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="#"
                                                class="btn btn-warning btn-sm">

                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <form action="#" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
