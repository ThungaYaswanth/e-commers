@extends('layouts.backend.app')

@section('content')

<div class="container-fluid mt-4">

    <div class="card shadow border-0">

        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">

            <h3 class="mb-0">
                <i class="fa fa-list me-2"></i> Categories Management
            </h3>

            <a href="{{ route('categories.create') }}" class="btn btn-success">
                <i class="fa fa-plus me-1"></i> Add Category
            </a>

        </div>

        <div class="card-body">


            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">

                        <tr>
                            <th width="80">ID</th>
                            <th>Name</th>
                            <th>Slug</th>
                            <th width="120">Image</th>
                            <th width="120">Status</th>
                            <th width="180">Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($categories as $category)

                        <tr>

                            <td>
                                <strong>#{{ $category->id }}</strong>
                            </td>

                            <td>
                                {{ $category->name }}
                            </td>

                            <td>
                                <span class="text-muted">
                                    {{ $category->slug }}
                                </span>
                            </td>

                            <td>

                                @if($category->image)

                                    <img src="{{ asset('storage/'.$category->image) }}"
                                         width="70"
                                         height="100"
                                         class="rounded shadow-sm"
                                         style="object-fit:cover;">

                                @else

                                    <div class="bg-light border rounded d-flex align-items-center justify-content-center"
                                         style="width:70px;height:100px;">

                                        <i class="fa fa-image text-secondary fs-4"></i>

                                    </div>

                                @endif

                            </td>

                            <td>

                                <span class="badge bg-success px-3 py-2">
                                    Active
                                </span>

                            </td>

                            <td>

                                <div class="d-flex gap-2">

                                    <a href="{{ route('categories.edit',$category->id) }}"
                                       class="btn btn-primary btn-sm">

                                        <i class="fa fa-edit"></i>
                                    </a>

                                    <form action="{{ route('categories.destroy',$category->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this category?')">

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

                            <td colspan="6" class="text-center py-4">

                                <h5 class="text-muted">
                                    No Categories Found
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