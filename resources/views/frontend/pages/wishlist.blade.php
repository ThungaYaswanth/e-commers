@extends('layouts.frontend.app')
@section('content')

<!-- page-title -->
<div class="tf-page-title">
    <div class="container-full">
        <div class="heading text-center">Your wishlist</div>
    </div>
</div>
<!-- /page-title -->

<!-- Section Product -->
<section class="flat-spacing-2">
    <div class="container">
        <div class="grid-layout wrapper-shop" data-grid="grid-4">
            @forelse($wishlists as $wish)
                @php $p = $wish->product; @endphp
                @if(!$p) @continue @endif
                <div class="card-product">
                    <div class="card-product-wrapper">
                        <a href="{{ route('product.details', $p->slug) }}" class="product-img">
                            <img class="lazyload img-product" data-src="{{ asset('storage/' . ltrim($p->thumbnail ?? '', '/')) }}"
                                src="{{ asset('storage/' . ltrim($p->thumbnail ?? '', '/')) }}" alt="{{ $p->name }}">
                            <img class="lazyload img-hover" data-src="{{ asset('storage/' . ltrim($p->thumbnail ?? '', '/')) }}"
                                src="{{ asset('storage/' . ltrim($p->thumbnail ?? '', '/')) }}" alt="{{ $p->name }}">
                        </a>
                        <div class="list-product-btn type-wishlist">
                            <form action="{{ route('wishlist.destroy', $p->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="box-icon bg_white wishlist">
                                    <span class="tooltip">Remove Wishlist</span>
                                    <span class="icon icon-delete"></span>
                                </button>
                            </form>
                        </div>
                        <div class="list-product-btn">
                            <a href="#quick_add" data-bs-toggle="modal" class="box-icon bg_white quick-add tf-btn-loading">
                                <span class="icon icon-bag"></span>
                                <span class="tooltip">Quick Add</span>
                            </a>
                            <a href="#compare" data-bs-toggle="offcanvas" aria-controls="offcanvasLeft" class="box-icon bg_white compare btn-icon-action">
                                <span class="icon icon-compare"></span>
                                <span class="tooltip">Add to Compare</span>
                                <span class="icon icon-check"></span>
                            </a>
                            <a href="#quick_view" data-bs-toggle="modal" class="box-icon bg_white quickview tf-btn-loading">
                                <span class="icon icon-view"></span>
                                <span class="tooltip">Quick View</span>
                            </a>
                        </div>
                    </div>
                    <div class="card-product-info">
                        <a href="{{ route('product.details', $p->slug) }}" class="title link">{{ $p->name }}</a>
                        <span class="price">₹{{ number_format($p->sale_price ?? 0, 2) }}</span>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="h5">Your wishlist is empty.</p>
                    <a href="{{ route('shop.default') }}" class="tf-btn btn-fill mt-3">Continue Shopping</a>
                </div>
            @endforelse
        </div>
    </div>
</section>
<!-- /Section Product -->

@endsection
                