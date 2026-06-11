 @extends('layouts.frontend.app')
 @section('content')

 <!-- breadcrumb -->
 <div class="tf-breadcrumb mt-5">
     <div class="container">
         <div class="tf-breadcrumb-wrap d-flex justify-content-between flex-wrap align-items-center">
             <div class="tf-breadcrumb-list">
                 <a href="{{ route('index') }}" class="text">Home</a>
                 <i class="icon icon-arrow-right"></i>
                 <a href="{{ route('shop.default') }}" class="text">Shop</a>
                 <i class="icon icon-arrow-right"></i>
                 <span class="text">{{ $product->name }}</span>
             </div>

         </div>
     </div>
 </div>
 <!-- /breadcrumb -->
 <!-- default -->
 <section class="flat-spacing-4 pt_0">
     <div class="tf-main-product section-image-zoom">
         <div class="container">
             <div class="row">

                 <div class="col-md-6">
                     <div class="tf-product-media-wrap sticky-top">
                         @php
                         $gallery = $product->gallery ? json_decode($product->gallery, true) : [];

                         if (!is_array($gallery)) {
                         $gallery = [];
                         }

                         $images = array_filter(array_unique(array_merge([$product->thumbnail], $gallery)), function ($image) {
                         return !empty($image);
                         });

                         $imageUrls = array_map(function ($image) {
                         return asset('storage/' . ltrim($image, '/'));
                         }, $images);

                         $primaryImageUrl = $imageUrls[0] ?? asset('storage/' . ltrim($product->thumbnail, '/'));

                         $colors = $product->color ? explode(',', $product->color) : [];
                         @endphp

                         <div class="d-flex flex-column flex-md-row gap-3">
                             @if(count($imageUrls) > 1)
                             <div class="tf-product-gallery-side d-none d-md-flex flex-column gap-2">
                                 @foreach($imageUrls as $imageUrl)
                                 <a href="{{ $imageUrl }}" target="_blank" class="gallery-thumb"
                                     style="width:80px;height:80px;overflow:hidden;border:1px solid #ddd;border-radius:12px;display:block;">
                                     <img src="{{ $imageUrl }}"
                                         alt="{{ $product->name }}"
                                         style="width:100%;height:135%;object-fit:cover;">
                                 </a>
                                 @endforeach
                             </div>
                             @endif

                             <div class="flex-grow-1">
                                 <div class="thumbs-slider">
                                     <div dir="ltr" class="swiper tf-product-media-main" id="gallery-swiper-started">
                                         <div class="swiper-wrapper">
                                             @foreach($imageUrls as $imageUrl)
                                             <div class="swiper-slide" data-color="default">
                                                 <a href="{{ $imageUrl }}" target="_blank" class="item"
                                                     data-pswp-width="770px" data-pswp-height="1075px">
                                                     <img class="tf-image-zoom lazyload"
                                                         data-zoom="{{ $imageUrl }}"
                                                         data-src="{{ $imageUrl }}"
                                                         src="{{ $imageUrl }}"
                                                         alt="{{ $product->name }}">
                                                 </a>
                                             </div>
                                             @endforeach
                                         </div>

                                         <div class="swiper-button-next button-style-arrow thumbs-next"></div>
                                         <div class="swiper-button-prev button-style-arrow thumbs-prev"></div>
                                     </div>
                                 </div>
                             </div>
                         </div>

                     </div>
                 </div>

                 <div class="col-md-6">
                     <div class="tf-product-info-wrap position-relative">
                         <div class="tf-zoom-main"></div>

                         <div class="tf-product-info-list other-image-zoom">

                             <div class="tf-product-info-title">
                                 <h5>{{ $product->name }}</h5>
                             </div>

                             <div class="tf-product-info-price">
                                 <div class="price-on-sale">
                                     ₹{{ number_format($product->sale_price, 2) }}
                                 </div>

                                 @if($product->original_price)
                                 <div class="compare-at-price">
                                     ₹{{ number_format($product->original_price, 2) }}
                                 </div>

                                 <div class="badges-on-sale">
                                     <span>
                                         {{ max(0, round(100 - ($product->sale_price / $product->original_price * 100))) }}
                                     </span>% OFF
                                 </div>
                                 @endif
                             </div>

                             <div class="mb-3">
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

                             <div class="tf-product-info-variant-picker">

                                 {{-- Colors --}}
                                 <div class="variant-picker-item">
                                     <div class="variant-picker-label">
                                         Color:
                                         <span class="fw-6 variant-picker-label-value value-currentColor">
                                             {{ trim($colors[0] ?? 'Select') }}
                                         </span>
                                     </div>

                                     <div class="variant-picker-values">
                                         @if(count($colors))
                                         @foreach($colors as $color)
                                         @php
                                         $colorName = trim($color);
                                         $colorId = strtolower(str_replace(' ', '-', $colorName));
                                         @endphp

                                         <input id="values-{{ $colorId }}"
                                             type="radio"
                                             name="color1"
                                             {{ $loop->first ? 'checked' : '' }}>

                                         <label class="hover-tooltip radius-60 color-btn"
                                             for="values-{{ $colorId }}"
                                             data-color="{{ strtolower($colorName) }}"
                                             data-value="{{ $colorName }}">
                                             <span class="btn-checkbox" style="border:1px solid #ddd;"></span>
                                             <span class="tooltip">{{ $colorName }}</span>
                                         </label>
                                         @endforeach
                                         @else
                                         <div class="text-muted">No color options</div>
                                         @endif
                                     </div>
                                 </div>

                                 {{-- Fixed Sizes --}}
                                 {{-- Fixed Sizes --}}
                                 <div class="variant-picker-item mt-3">
                                     <div class="variant-picker-label">
                                         Size:
                                         <span class="fw-6 variant-picker-label-value">S</span>
                                     </div>

                                     <div class="variant-picker-values">

                                         <input type="radio" name="size" id="size-s" value="S" checked>
                                         <label class="style-text size-btn" for="size-s" data-value="S" data-price="0">
                                             <p>S</p>
                                         </label>

                                         <input type="radio" name="size" id="size-m" value="M">
                                         <label class="style-text size-btn" for="size-m" data-value="M" data-price="9">
                                             <p>M</p>
                                         </label>

                                         <input type="radio" name="size" id="size-l" value="L">
                                         <label class="style-text size-btn" for="size-l" data-value="L" data-price="10">
                                             <p>L</p>
                                         </label>

                                         <input type="radio" name="size" id="size-xl" value="XL">
                                         <label class="style-text size-btn" for="size-xl" data-value="XL" data-price="12">
                                             <p>XL</p>
                                         </label>

                                     </div>
                                 </div>

                                 <form method="POST" action="{{ route('cart.add') }}">
                                     @csrf

                                     <input type="hidden" name="product_id" value="{{ $product->id }}">

                                     @if($product->stock > 0)

                                     <div class="tf-product-info-quantity">
                                         <div class="quantity-title fw-6">Quantity</div>

                                         <div class="wg-quantity">
                                             <span class="btn-quantity btn-decrease">-</span>

                                             <input type="number"
                                                 class="quantity-product"
                                                 name="quantity"
                                                 value="1"
                                                 min="1"
                                                 max="{{ $product->stock }}">

                                             <span class="btn-quantity btn-increase">+</span>
                                         </div>
                                     </div>

                                     <div class="tf-product-info-buy-button">

                                         <button type="submit"
                                             class="tf-btn btn-fill justify-content-center fw-6 fs-16 flex-grow-1 animate-hover-btn btn-add-to-cart mt-2">
                                             <span>Add to cart -&nbsp;</span>
                                             <span class="tf-qty-price total-price">
                                                 ₹{{ number_format($product->sale_price, 2) }}
                                             </span>
                                         </button>

                                         <button type="button"
                                             class="tf-product-btn-wishlist hover-tooltip box-icon bg_white wishlist btn-icon-action mt-2 add-to-wishlist"
                                             data-url="{{ route('wishlist.store', $product->id) }}">
                                             <span class="icon icon-heart"></span>
                                             <span class="tooltip">Add to Wishlist</span>
                                         </button>

                                     </div>

                                     @else

                                     <div class="tf-product-info-buy-button">
                                         <button type="button"
                                             class="tf-btn btn-fill justify-content-center fw-6 fs-16 flex-grow-1 mt-2"
                                             disabled>
                                             Out of Stock
                                         </button>

                                         <button type="button"
                                             class="tf-product-btn-wishlist hover-tooltip box-icon bg_white wishlist btn-icon-action mt-2 add-to-wishlist"
                                             data-url="{{ route('wishlist.store', $product->id) }}">
                                             <span class="icon icon-heart"></span>
                                             <span class="tooltip">Add to Wishlist</span>
                                         </button>
                                     </div>

                                     @endif
                                 </form>

                             </div>
                         </div>
                     </div>

                 </div>
             </div>
         </div>

         <div class="tf-sticky-btn-atc">
             <div class="container">
                 <div class="tf-height-observer w-100 d-flex align-items-center">

                     <div class="tf-sticky-atc-product d-flex align-items-center">
                         <div class="tf-sticky-atc-img">
                             <img class="lazyloaded"
                                 data-src="{{ $primaryImageUrl }}"
                                 alt="{{ $product->name }}"
                                 src="{{ $primaryImageUrl }}">
                         </div>

                         <div class="tf-sticky-atc-title fw-5 d-xl-block d-none">
                             {{ $product->name }}
                         </div>
                     </div>

                     <div class="tf-sticky-atc-infos">

                         @if($product->stock > 0)

                         <form method="POST" action="{{ route('cart.add') }}">
                             @csrf

                             <input type="hidden" name="product_id" value="{{ $product->id }}">

                             <div class="tf-sticky-atc-variant-price text-center">
                                 <select class="tf-select">
                                     <option selected>
                                         {{ trim($colors[0] ?? 'Default') }} / S -
                                         ₹{{ number_format($product->sale_price, 2) }}
                                     </option>
                                 </select>
                             </div>

                             <div class="tf-sticky-atc-btns">
                                 <div class="tf-product-info-quantity">
                                     <div class="wg-quantity">
                                         <span class="btn-quantity minus-btn">-</span>

                                         <input type="number"
                                             name="quantity"
                                             value="1"
                                             min="1"
                                             max="{{ $product->stock }}">

                                         <span class="btn-quantity plus-btn">+</span>
                                     </div>
                                 </div>

                                 <button type="submit"
                                     class="tf-btn btn-fill radius-3 justify-content-center fw-6 fs-14 flex-grow-1 animate-hover-btn btn-add-to-cart">
                                     Add to cart
                                 </button>
                             </div>
                         </form>

                         @else

                         <button type="button"
                             class="tf-btn btn-fill radius-3 justify-content-center fw-6 fs-14 flex-grow-1"
                             disabled>
                             Out of Stock
                         </button>

                         @endif

                     </div>
                 </div>
             </div>
         </div>
 </section>
 <!-- /default -->

 @endsection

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