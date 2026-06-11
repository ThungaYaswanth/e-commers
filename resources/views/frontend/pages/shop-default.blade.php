@extends('layouts.frontend.app')

@section('content')

<div class="tf-page-title">
    <div class="container-full">
        <div class="heading text-center">New Arrival</div>
        <p class="text-center text-2 text_black-2 mt_5">
            Shop through our latest selection of Fashion
        </p>
    </div>
</div>

<section class="flat-spacing-2">
    <div class="container">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="wrapper-control-shop">
            <div class="tf-grid-layout wrapper-shop tf-col-4" id="gridLayout">

                @foreach($products as $product)

                    @php
                        $gallery = $product->gallery ? json_decode($product->gallery, true) : [];

                        $hoverImage = !empty($gallery)
                            ? asset('storage/' . $gallery[0])
                            : asset('storage/' . $product->thumbnail);

                        $colors = $product->color ? explode(',', $product->color) : [];
                    @endphp

                    <div class="card-product grid">

                        <div class="card-product-wrapper">

                            <a href="{{ route('product.details', $product->slug) }}" class="product-img">

                                <img class="lazyload img-product"
                                     src="{{ asset('storage/' . $product->thumbnail) }}"
                                     alt="{{ $product->name }}">

                                <img class="lazyload img-hover"
                                     src="{{ $hoverImage }}"
                                     alt="{{ $product->name }}">

                            </a>

                            <div class="list-product-btn absolute-2">

                                {{-- Add To Cart --}}
                                @if($product->stock > 0)

                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf

                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">

                                        <button type="submit" class="box-icon bg_white border-0">
                                            <span class="icon icon-bag"></span>
                                        </button>
                                    </form>

                                @else

                                    <button type="button" class="box-icon bg_white border-0" disabled>
                                        <span class="icon icon-bag"></span>
                                    </button>

                                @endif

                                {{-- Add To Wishlist --}}
                                <button type="button"
                                        class="box-icon bg_white border-0 add-to-wishlist"
                                        data-url="{{ route('wishlist.store', $product->id) }}">
                                    <span class="icon icon-heart"></span>
                                </button>

                                {{-- Product View --}}
                                <a href="{{ route('product.details', $product->slug) }}"
                                   class="box-icon bg_white">
                                    <span class="icon icon-view"></span>
                                </a>

                            </div>

                        </div>

                        <div class="card-product-info">

                            <a href="{{ route('product.details', $product->slug) }}" class="title link">
                                {{ $product->name }}
                            </a>

                            <span class="price current-price">
                                ₹{{ number_format($product->sale_price, 2) }}
                            </span>

                            @if($product->original_price)
                                <span class="old-price text-decoration-line-through ms-2">
                                    ₹{{ number_format($product->original_price, 2) }}
                                </span>
                            @endif

                            <div class="mt-2">
                                @if($product->stock > 0)
                                    <span class="badge bg-success">
                                        In Stock: {{ $product->stock }}
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Out of Stock
                                    </span>
                                @endif
                            </div>

                            @if(!empty($colors))
                                <ul class="list-color-product mt-2">

                                    @foreach($colors as $color)

                                        <li class="list-color-item color-swatch">

                                            <span class="tooltip">
                                                {{ trim($color) }}
                                            </span>

                                            <span class="swatch-value"
                                                  style="
                                                    background-color: {{ strtolower(trim($color)) }};
                                                    width:18px;
                                                    height:18px;
                                                    border-radius:50%;
                                                    display:block;
                                                    border:1px solid #ddd;">
                                            </span>

                                        </li>

                                    @endforeach

                                </ul>
                            @endif

                        </div>

                    </div>

                @endforeach

            </div>
        </div>

    </div>
</section>

<script>
document.addEventListener('click', function(e) {

    const btn = e.target.closest('.add-to-wishlist');

    if (!btn) return;

    e.preventDefault();

    const url = btn.getAttribute('data-url');

    if (!url) return;

    btn.disabled = true;

    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({})
    })
    .then(function(response) {

        if (response.status === 401) {
            window.location.href = "{{ url('/login') }}";
            throw new Error('Unauthenticated');
        }

        if (!response.ok) {
            throw new Error('Request Failed');
        }

        return response.json();
    })
    .then(function(data) {

        if (data.message) {
            alert(data.message);
            btn.classList.add('added');
        }

    })
    .catch(function(error) {

        console.log(error);

        if (error.message !== 'Unauthenticated') {
            alert('Failed to add product to wishlist');
        }

    })
    .finally(function() {
        btn.disabled = false;
    });

});
</script>

@endsection