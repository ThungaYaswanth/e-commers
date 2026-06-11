@extends('layouts.frontend.app')

@section('content')

<div class="tf-page-title">
    <div class="container-full">
        <div class="heading text-center">Wishlist</div>
    </div>
</div>

<section class="flat-spacing-11">
    <div class="container">
        <div class="row">

            <div class="col-lg-3">
                <div class="wrap-sidebar-account">
                    <ul class="my-account-nav">
                        <li><a href="{{ route('my.account') }}" class="my-account-nav-item">Dashboard</a></li>
                        <li><a href="{{ route('my.account.orders') }}" class="my-account-nav-item">Orders</a></li>
                        <!-- <li><a href="{{ route('my.account.address') }}" class="my-account-nav-item">Address</a></li>
                        <li><a href="{{ route('my.account.edit') }}" class="my-account-nav-item">Account Details</a></li> -->
                        <li><span class="my-account-nav-item active">Wishlist</span></li>

                        <li>
                            <form action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="my-account-nav-item w-100 text-start  bg-transparent">
                                    Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="my-account-content account-wishlist">
                    <div class="grid-layout wrapper-shop" data-grid="grid-3">

                        @forelse($wishlists as $wishlist)

                        @php
                            $product = $wishlist->product;
                        @endphp

                        @if($product)
                        <div class="card-product">
                            <div class="card-product-wrapper">

                                <a href="{{ route('product.details', $product->slug) }}" class="product-img">
                                    <img class="lazyload img-product"
                                         data-src="{{ asset('storage/' . $product->thumbnail) }}"
                                         src="{{ asset('storage/' . $product->thumbnail) }}"
                                         alt="{{ $product->name }}">

                                    <img class="lazyload img-hover"
                                         data-src="{{ asset('storage/' . $product->thumbnail) }}"
                                         src="{{ asset('storage/' . $product->thumbnail) }}"
                                         alt="{{ $product->name }}">
                                </a>

                                <div class="list-product-btn absolute-2">

                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <button type="submit" class="box-icon bg_white quick-add tf-btn-loading border-0">
                                            <span class="icon icon-bag"></span>
                                            <span class="tooltip">Add to Cart</span>
                                        </button>
                                    </form>

                                    <form action="{{ route('wishlist.destroy', $product->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="box-icon bg_white wishlist btn-icon-action border-0">
                                            <span class="icon icon-delete"></span>
                                            <span class="tooltip">Remove</span>
                                        </button>
                                    </form>

                                    <a href="{{ route('product.details', $product->slug) }}"
                                       class="box-icon bg_white quickview tf-btn-loading">
                                        <span class="icon icon-view"></span>
                                        <span class="tooltip">View</span>
                                    </a>

                                </div>
                            </div>

                            <div class="card-product-info">
                                <a href="{{ route('product.details', $product->slug) }}" class="title link">
                                    {{ $product->name }}
                                </a>

                                <span class="price">
                                    ₹{{ number_format($product->sale_price, 2) }}
                                </span>
                            </div>
                        </div>
                        @endif

                        @empty

                        <div class="col-12">
                            <h5>No Wishlist Products Found</h5>
                            <a href="{{ route('shop.default') }}" class="tf-btn btn-fill mt-3">
                                <span>Shop Now</span>
                            </a>
                        </div>

                        @endforelse

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection