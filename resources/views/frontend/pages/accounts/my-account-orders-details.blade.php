@extends('layouts.frontend.app')

@section('content')

<div class="tf-page-title">
    <div class="container-full">
        <div class="heading text-center">Order Tracking</div>
    </div>
</div>

<section class="flat-spacing-11">
    <div class="container">
        <div class="row">

            <div class="col-lg-3">
                <div class="wrap-sidebar-account">
                    <ul class="my-account-nav">
                        <li>
                            <a href="{{ route('my.account') }}" class="my-account-nav-item">
                                Dashboard
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('my.account.orders') }}" class="my-account-nav-item active">
                                Orders
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('my.account.wishlist') }}" class="my-account-nav-item">
                                Wishlist
                            </a>
                        </li>

                        <li>
                            <form action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="my-account-nav-item w-100 text-start bg-transparent">
                                    Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-9">

                <div class="wd-form-order">

                    <div class="order-head">

                        <figure class="img-product">

                            @php
                            $firstItem = $order->items->first();
                            @endphp

                            @if($firstItem && $firstItem->product && $firstItem->product->thumbnail)
                            <img src="{{ asset('storage/' . $firstItem->product->thumbnail) }}" alt="product">
                            @else
                            <img src="{{ asset('frontend/assets/images/products/brown.jpg') }}" alt="product">
                            @endif

                        </figure>

                        <div class="content">

                            <div class="badge">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </div>

                            <h6 class="mt-8 fw-5">
                                Order #{{ $order->order_number }}
                            </h6>

                        </div>

                    </div>

                    <div class="tf-grid-layout md-col-2 gap-15">

                        <div class="item">
                            <div class="text-2 text_black-2">Customer</div>
                            <div class="text-2 mt_4 fw-6">
                                {{ $order->first_name }} {{ $order->last_name }}
                            </div>
                        </div>

                        <div class="item">
                            <div class="text-2 text_black-2">Payment Method</div>
                            <div class="text-2 mt_4 fw-6">
                                @if($order->payment_method == 'cod')
                                Cash on Delivery
                                @elseif($order->payment_method == 'razorpay')
                                Razorpay
                                @else
                                {{ ucfirst($order->payment_method ?? 'N/A') }}
                                @endif
                            </div>
                        </div>

                        <div class="item">
                            <div class="text-2 text_black-2">Payment Status</div>
                            <div class="text-2 mt_4 fw-6">
                                @if($order->payment_status == 'paid')
                                <span class="badge bg-success">Paid</span>
                                @elseif($order->payment_status == 'unpaid')
                                <span class="badge bg-danger">Unpaid</span>
                                @elseif($order->payment_status == 'failed')
                                <span class="badge bg-danger">Failed</span>
                                @else
                                <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </div>
                        </div>

                        <div class="item">
                            <div class="text-2 text_black-2">Order Date</div>
                            <div class="text-2 mt_4 fw-6">
                                {{ $order->created_at->format('d F Y, h:i A') }}
                            </div>
                        </div>

                        <div class="item">
                            <div class="text-2 text_black-2">Address</div>
                            <div class="text-2 mt_4 fw-6">
                                {{ $order->address }},
                                {{ $order->city }},
                                {{ $order->pincode }}
                            </div>
                        </div>

                    </div>

                    <div class="widget-tabs style-has-border widget-order-tab">

                        <ul class="widget-menu-tab">
                            <li class="item-title active">
                                <span class="inner">Order History</span>
                            </li>

                            <li class="item-title">
                                <span class="inner">Item Details</span>
                            </li>

                            <li class="item-title">
                                <span class="inner">Receiver</span>
                            </li>
                        </ul>

                        <div class="widget-content-tab">

                            {{-- ================= ORDER HISTORY ================= --}}
                            <div class="widget-content-inner active">

                                @php
                                $steps = [
                                'pending' => 'Order Placed',
                                'processing' => 'Order Processing',
                                'shipped' => 'Order Shipped',
                                'out_for_delivery' => 'Out For Delivery',
                                'delivered' => 'Order Delivered',
                                ];

                                $statusKeys = array_keys($steps);
                                $currentIndex = array_search($order->status, $statusKeys);
                                @endphp

                                <div class="widget-timeline">

                                    <ul class="timeline">

                                        @foreach($steps as $key => $label)

                                        @php
                                        $stepIndex = array_search($key, $statusKeys);
                                        $completed = $currentIndex !== false && $stepIndex <= $currentIndex;
                                            @endphp

                                            <li>
                                            <div class="timeline-badge {{ $completed ? 'success' : '' }}"></div>

                                            <div class="timeline-box">

                                                <a class="timeline-panel" href="javascript:void(0);">
                                                    <div class="text-2 fw-6">
                                                        {{ $label }}
                                                    </div>

                                                    <span>
                                                        @if($completed)
                                                        {{ $stepIndex == 0 ? $order->created_at->format('d/m/Y h:i A') : $order->updated_at->format('d/m/Y h:i A') }}
                                                        @else
                                                        Waiting
                                                        @endif
                                                    </span>
                                                </a>

                                                @if($key == 'pending')
                                                <p>
                                                    <strong>Payment Method : </strong>
                                                    {{ $order->payment_method == 'cod' ? 'Cash on Delivery' : ucfirst($order->payment_method) }}
                                                </p>

                                                <p>
                                                    <strong>Payment Status : </strong>
                                                    {{ ucfirst($order->payment_status ?? 'pending') }}
                                                </p>
                                                @endif

                                            </div>
                                            </li>

                                            @endforeach

                                            @if($order->status == 'cancelled')

                                            <li>
                                                <div class="timeline-badge"></div>

                                                <div class="timeline-box">
                                                    <a class="timeline-panel" href="javascript:void(0);">
                                                        <div class="text-2 fw-6 text-danger">
                                                            Order Cancelled
                                                        </div>

                                                        <span>
                                                            {{ $order->updated_at->format('d/m/Y h:i A') }}
                                                        </span>
                                                    </a>
                                                </div>
                                            </li>

                                            @endif

                                    </ul>

                                </div>

                            </div>

                            {{-- ================= ITEM DETAILS ================= --}}
                            <div class="widget-content-inner">

                                @foreach($order->items as $item)

                                <div class="order-head mb-3">

                                    <figure class="img-product">
                                        @if($item->product && $item->product->thumbnail)
                                        <img src="{{ asset('storage/' . $item->product->thumbnail) }}" alt="product">
                                        @else
                                        <img src="{{ asset('frontend/assets/images/products/brown.jpg') }}" alt="product">
                                        @endif
                                    </figure>

                                    <div class="content">

                                        <div class="text-2 fw-6">
                                            {{ $item->product->name ?? 'Product Deleted' }}
                                        </div>

                                        <div class="mt_4">
                                            <span class="fw-6">Price :</span>
                                            ₹{{ number_format($item->price, 2) }}
                                        </div>

                                        <div class="mt_4">
                                            <span class="fw-6">Quantity :</span>
                                            {{ $item->quantity }}
                                        </div>

                                        <div class="mt_4">
                                            <span class="fw-6">Subtotal :</span>
                                            ₹{{ number_format($item->subtotal, 2) }}
                                        </div>

                                    </div>

                                </div>

                                @endforeach

                                <ul>
                                    <li class="d-flex justify-content-between text-2 mt_8">
                                        <span>Order Total</span>

                                        <span class="fw-6">
                                            ₹{{ number_format($order->total_amount, 2) }}
                                        </span>
                                    </li>
                                </ul>

                            </div>
                            {{-- ================= REVIEW SECTION ================= --}}

                            @if($order->status == 'delivered')

                            <div class="mt-4 p-4 border rounded bg-light">

                                <h5 class="mb-3">Give Your Review ⭐</h5>

                                <form action="{{ route('review.store') }}" method="POST">
                                    @csrf

                                    <input type="hidden" name="order_id" value="{{ $order->id }}">

                                    <div class="mb-3">
                                        <label>Rating</label>
                                        <select name="rating" class="form-control" required>
                                            <option value="">Select Rating</option>
                                            <option value="5">5 ⭐</option>
                                            <option value="4">4 ⭐</option>
                                            <option value="3">3 ⭐</option>
                                            <option value="2">2 ⭐</option>
                                            <option value="1">1 ⭐</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label>Comment</label>
                                        <textarea name="comment" class="form-control" placeholder="Write your experience..."></textarea>
                                    </div>

                                    <button type="submit" class="btn btn-primary">
                                        Submit Review
                                    </button>

                                </form>

                            </div>

                            @endif
                            {{-- ================= RECEIVER ================= --}}
                            <div class="widget-content-inner">

                                <p class="text-2 text_success">
                                    Thank you. Your order has been received.
                                </p>

                                <ul class="mt_20">

                                    <li>
                                        Order Number :
                                        <span class="fw-7">
                                            #{{ $order->order_number }}
                                        </span>
                                    </li>

                                    <li>
                                        Date :
                                        <span class="fw-7">
                                            {{ $order->created_at->format('d/m/Y, h:i A') }}
                                        </span>
                                    </li>

                                    <li>
                                        Total :
                                        <span class="fw-7">
                                            ₹{{ number_format($order->total_amount, 2) }}
                                        </span>
                                    </li>

                                    <li>
                                        Order Status :
                                        <span class="fw-7">
                                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                        </span>
                                    </li>

                                    <li>
                                        Payment Method :
                                        <span class="fw-7">
                                            @if($order->payment_method == 'cod')
                                            Cash on Delivery
                                            @elseif($order->payment_method == 'razorpay')
                                            Razorpay
                                            @else
                                            {{ ucfirst($order->payment_method ?? 'N/A') }}
                                            @endif
                                        </span>
                                    </li>

                                    <li>
                                        Payment Status :
                                        <span class="fw-7">
                                            {{ ucfirst($order->payment_status ?? 'pending') }}
                                        </span>
                                    </li>

                                    @if($order->razorpay_payment_id)
                                    <li>
                                        Razorpay Payment ID :
                                        <span class="fw-7">
                                            {{ $order->razorpay_payment_id }}
                                        </span>
                                    </li>
                                    @endif

                                    <li>
                                        Email :
                                        <span class="fw-7">
                                            {{ $order->email }}
                                        </span>
                                    </li>

                                    <li>
                                        Phone :
                                        <span class="fw-7">
                                            {{ $order->phone }}
                                        </span>
                                    </li>

                                    <li>
                                        Address :
                                        <span class="fw-7">
                                            {{ $order->address }},
                                            {{ $order->city }},
                                            {{ $order->pincode }}
                                        </span>
                                    </li>

                                </ul>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
</section>

<div class="btn-sidebar-account">
    <button data-bs-toggle="offcanvas" data-bs-target="#mbAccount" aria-controls="offcanvas">
        <i class="icon icon-sidebar-2"></i>
    </button>
</div>

@endsection